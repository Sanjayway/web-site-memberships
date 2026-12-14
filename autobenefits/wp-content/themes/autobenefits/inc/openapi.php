<?php
/**
 * OpenAPI renderer for the developer portal (WB-1413, from wayadvantage WB-1412).
 *
 * An API reference page keeps its OpenAPI 3 spec (JSON, from engineering) in the
 * "OpenAPI spec" field. These helpers turn it into the reference: endpoints with field
 * lists and code samples (cURL, Node.js, Python), data models and error codes. The spec
 * is data - everything printed from it is escaped, and only local $refs (#/components/...)
 * are followed.
 *
 * Vendor extensions the renderer understands:
 *   x-error-codes        (root)      [ { title, description, codes: [ { code, message } ] } ]
 *   x-enum-descriptions  (enum)      { "value": "what it means" }
 *   x-conditional        (property)  true - required in some cases ("Conditional")
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Stands in for the base URL inside generated samples until it becomes the switchable span. */
const AUTOBENEFITS_API_BASE = '__AB_BASE_URL__';

/**
 * Why a decoded spec can't be rendered, or '' when it can. It needs an OpenAPI version, at
 * least one path, and a server with a full http(s) URL - the base of every request sample.
 * The spec field's save handler (developer.php) uses the same rules.
 */
function autobenefits_api_spec_problem( $spec ) {
	if ( ! is_array( $spec ) || empty( $spec['openapi'] ) ) {
		return 'this is not an OpenAPI document (no "openapi" version)';
	}
	if ( empty( $spec['paths'] ) || ! is_array( $spec['paths'] ) ) {
		return 'the spec has no "paths"';
	}
	if ( ! autobenefits_api_servers( $spec ) ) {
		return 'the spec needs a "servers" entry with a full https:// URL, the base of the request samples';
	}
	return '';
}

/**
 * JSON text re-encoded (pretty, slashes and Unicode as typed), or '' when it isn't valid JSON.
 * Decoded to objects on the way, so an empty object stays {} instead of becoming [] - how
 * the spec is stored and how visitors download it.
 */
function autobenefits_api_spec_json( $json, $flags = 0 ) {
	$value = json_decode( (string) $json );
	return JSON_ERROR_NONE === json_last_error() ? (string) wp_json_encode( $value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | $flags ) : '';
}

/** The page's decoded spec, or null when the field is empty or the spec can't be rendered. */
function autobenefits_api_spec( $post_id ) {
	static $cache = array();
	$post_id = (int) $post_id;
	if ( ! array_key_exists( $post_id, $cache ) ) {
		$raw  = trim( (string) get_post_meta( $post_id, 'autobenefits_api_spec', true ) );
		$spec = '' !== $raw ? json_decode( $raw, true ) : null;
		$cache[ $post_id ] = '' === autobenefits_api_spec_problem( $spec ) ? $spec : null;
	}
	return $cache[ $post_id ];
}

/** Follow a local JSON pointer ("#/components/schemas/Name"). */
function autobenefits_api_pointer( $spec, $ref ) {
	if ( 0 !== strpos( (string) $ref, '#/' ) ) {
		return array();
	}
	$node = $spec;
	foreach ( explode( '/', substr( $ref, 2 ) ) as $part ) {
		$part = str_replace( array( '~1', '~0' ), array( '/', '~' ), $part );
		if ( ! is_array( $node ) || ! array_key_exists( $part, $node ) ) {
			return array();
		}
		$node = $node[ $part ];
	}
	return is_array( $node ) ? $node : array();
}

/** A node with its $ref (and any $ref that one points at) resolved. */
function autobenefits_api_resolve( $spec, $node ) {
	$hops = 0;
	while ( is_array( $node ) && isset( $node['$ref'] ) && $hops < 10 ) {
		$node = autobenefits_api_pointer( $spec, $node['$ref'] );
		$hops++;
	}
	return is_array( $node ) ? $node : array();
}

/** "SubscriptionRequest" for a $ref to a named schema, else ''. */
function autobenefits_api_ref_name( $node ) {
	if ( is_array( $node ) && isset( $node['$ref'] ) && preg_match( '~^#/components/schemas/(.+)$~', (string) $node['$ref'], $m ) ) {
		return $m[1];
	}
	return '';
}

/** An HTML id from an operationId or schema name. */
function autobenefits_api_anchor( $text ) {
	return trim( preg_replace( '/[^A-Za-z0-9_-]+/', '-', (string) $text ), '-' );
}

/** A "#" link beside a heading, for copying a link to that section. */
function autobenefits_api_heading_link( $id ) {
	return sprintf(
		'<a class="ab-anchor" href="#%1$s" aria-label="%2$s">#</a>',
		esc_attr( $id ),
		esc_attr__( 'Link to this section', 'autobenefits' )
	);
}

/**
 * A description's small Markdown subset, escaped: paragraphs (blank line), "- " lists,
 * `code` and **bold**. Enough for spec descriptions; nothing else is interpreted.
 */
function autobenefits_api_md( $text ) {
	$inline = function ( $line ) {
		$html = esc_html( $line );
		$html = preg_replace( '/`([^`]+)`/', '<code>$1</code>', $html );
		return preg_replace( '/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $html );
	};
	$html = '';
	foreach ( preg_split( "/\n\s*\n/", trim( (string) $text ) ) as $block ) {
		$para = array();
		$list = array();
		foreach ( explode( "\n", $block ) as $line ) {
			if ( preg_match( '/^\s*[-*]\s+(.*)$/', $line, $m ) ) {
				if ( $para ) {
					$html .= '<p>' . implode( ' ', array_map( $inline, $para ) ) . '</p>';
					$para  = array();
				}
				$list[] = '<li>' . $inline( $m[1] ) . '</li>';
			} elseif ( '' !== trim( $line ) ) {
				$para[] = trim( $line );
			}
		}
		if ( $para ) {
			$html .= '<p>' . implode( ' ', array_map( $inline, $para ) ) . '</p>';
		}
		if ( $list ) {
			$html .= '<ul>' . implode( '', $list ) . '</ul>';
		}
	}
	return $html;
}

/**
 * Servers as [ [ 'url' => ..., 'label' => ... ], ... ], trailing slash trimmed. Only full
 * http(s) URLs: a relative one would leave the samples without a host.
 */
function autobenefits_api_servers( $spec ) {
	$servers = array();
	foreach ( (array) ( $spec['servers'] ?? array() ) as $server ) {
		if ( is_array( $server ) && preg_match( '~^https?://[^/\s]~i', (string) ( $server['url'] ?? '' ) ) ) {
			$servers[] = array(
				'url'   => rtrim( (string) $server['url'], '/' ),
				'label' => (string) ( $server['description'] ?? $server['url'] ),
			);
		}
	}
	return $servers;
}

/**
 * A path's parameters merged with an operation's, resolved. As in OpenAPI, an operation
 * parameter with the same name and location replaces the path-level one.
 */
function autobenefits_api_merge_params( $spec, $path_params, $op_params ) {
	$merged = array();
	foreach ( array_merge( (array) $path_params, (array) $op_params ) as $param ) {
		$param = autobenefits_api_resolve( $spec, $param );
		if ( isset( $param['name'] ) ) {
			$merged[ ( $param['in'] ?? '' ) . ':' . $param['name'] ] = $param;
		}
	}
	return array_values( $merged );
}

/** Every operation, in spec order, with its anchor, method, path and merged parameters. */
function autobenefits_api_operations( $spec ) {
	$ops = array();
	foreach ( (array) ( $spec['paths'] ?? array() ) as $path => $item ) {
		if ( ! is_array( $item ) ) {
			continue;
		}
		foreach ( array( 'get', 'post', 'put', 'patch', 'delete', 'head', 'options', 'trace' ) as $method ) {
			if ( empty( $item[ $method ] ) || ! is_array( $item[ $method ] ) ) {
				continue;
			}
			$op    = $item[ $method ];
			$ops[] = array(
				'id'     => autobenefits_api_anchor( $op['operationId'] ?? ( $method . '-' . $path ) ),
				'method' => $method,
				'path'   => (string) $path,
				'op'     => $op,
				'params' => autobenefits_api_merge_params( $spec, $item['parameters'] ?? array(), $op['parameters'] ?? array() ),
				'tag'    => (string) ( $op['tags'][0] ?? '' ),
			);
		}
	}
	return $ops;
}

/** Operations grouped by tag, in the spec's tag order. */
function autobenefits_api_groups( $spec ) {
	$groups = array();
	foreach ( (array) ( $spec['tags'] ?? array() ) as $tag ) {
		if ( isset( $tag['name'] ) ) {
			$groups[ $tag['name'] ] = array( 'tag' => $tag, 'ops' => array() );
		}
	}
	foreach ( autobenefits_api_operations( $spec ) as $op ) {
		if ( ! isset( $groups[ $op['tag'] ] ) ) {
			$groups[ $op['tag'] ] = array( 'tag' => array( 'name' => $op['tag'] ), 'ops' => array() );
		}
		$groups[ $op['tag'] ]['ops'][] = $op;
	}
	return array_filter( $groups, function ( $group ) {
		return ! empty( $group['ops'] );
	} );
}

/** An escaped path that wraps only after a "/" on narrow screens. */
function autobenefits_api_path( $path ) {
	return str_replace( '/', '/<wbr>', esc_html( (string) $path ) );
}

/** A method label, coloured by method (GET blue, POST green, PUT/PATCH orange, DELETE red). */
function autobenefits_api_method( $method ) {
	return sprintf( '<span class="ab-method ab-method--%1$s">%2$s</span>', esc_attr( $method ), esc_html( strtoupper( $method ) ) );
}

/** A status-code label (2xx green, 4xx orange, 5xx red). */
function autobenefits_api_status_code( $code ) {
	return sprintf( '<span class="ab-status ab-status--%1$sxx">%2$s</span>', esc_attr( substr( (string) $code, 0, 1 ) ), esc_html( (string) $code ) );
}

/** A schema's type, linked to its model when it is a named schema. */
function autobenefits_api_type( $spec, $schema ) {
	$name = autobenefits_api_ref_name( $schema );
	if ( $name ) {
		return sprintf( '<a class="ab-attr__ref" href="#model-%s">%s</a>', esc_attr( autobenefits_api_anchor( $name ) ), esc_html( $name ) );
	}
	$schema = autobenefits_api_resolve( $spec, $schema );
	$type   = (string) ( $schema['type'] ?? ( isset( $schema['properties'] ) ? 'object' : '' ) );
	if ( 'array' === $type ) {
		/* translators: %s: the type of the array's items */
		return sprintf( esc_html__( 'array of %s', 'autobenefits' ), autobenefits_api_type( $spec, $schema['items'] ?? array() ) );
	}
	if ( ! empty( $schema['enum'] ) ) {
		$type = 'enum';
	} elseif ( ! empty( $schema['format'] ) ) {
		$type .= ' (' . $schema['format'] . ')';
	}
	return esc_html( $type );
}

/** The field list for an object schema (or the items of an array of objects). */
function autobenefits_api_fields( $spec, $schema, $depth = 0 ) {
	$schema = autobenefits_api_resolve( $spec, $schema );
	if ( 'array' === ( $schema['type'] ?? '' ) ) {
		$schema = autobenefits_api_resolve( $spec, $schema['items'] ?? array() );
	}
	$props = (array) ( $schema['properties'] ?? array() );
	if ( ! $props ) {
		return '';
	}
	$required = (array) ( $schema['required'] ?? array() );
	$html     = '<ul class="ab-attrs">';
	foreach ( $props as $name => $prop ) {
		$html .= autobenefits_api_field( $spec, (string) $name, (array) $prop, in_array( $name, $required, true ), $depth );
	}
	return $html . '</ul>';
}

/** One field: name, type, required flag, description, enum values, child fields. */
function autobenefits_api_field( $spec, $name, $prop, $required, $depth = 0, $location = '' ) {
	$resolved = autobenefits_api_resolve( $spec, $prop );

	$html  = '<li class="ab-attr"><div class="ab-attr__head">';
	$html .= sprintf( '<code class="ab-attr__name">%s</code>', esc_html( $name ) );
	$html .= sprintf( '<span class="ab-attr__type">%s</span>', autobenefits_api_type( $spec, $prop['schema'] ?? $prop ) );
	if ( $location ) {
		$html .= sprintf( '<span class="ab-attr__in">%s</span>', esc_html( $location ) );
	}
	if ( $required ) {
		$html .= sprintf( '<span class="ab-attr__req">%s</span>', esc_html__( 'Required', 'autobenefits' ) );
	} elseif ( ! empty( $resolved['x-conditional'] ) ) {
		$html .= sprintf( '<span class="ab-attr__cond">%s</span>', esc_html__( 'Conditional', 'autobenefits' ) );
	}
	$html .= '</div>';

	$description = $prop['description'] ?? ( $resolved['description'] ?? '' );
	if ( '' !== $description ) {
		$html .= '<div class="ab-attr__desc">' . autobenefits_api_md( $description ) . '</div>';
	}

	if ( ! empty( $resolved['enum'] ) ) {
		$notes = (array) ( $resolved['x-enum-descriptions'] ?? array() );
		$html .= '<ul class="ab-attr__enum">';
		foreach ( (array) $resolved['enum'] as $value ) {
			$value = (string) $value;
			$html .= sprintf(
				'<li><code>%s</code>%s</li>',
				esc_html( $value ),
				isset( $notes[ $value ] ) ? '<span>' . esc_html( $notes[ $value ] ) . '</span>' : ''
			);
		}
		$html .= '</ul>';
	}

	if ( $depth < 4 ) {
		$children = autobenefits_api_fields( $spec, $prop, $depth + 1 );
		if ( $children ) {
			$html .= sprintf(
				'<details class="ab-attr__children"><summary><span class="ab-attr__show">%1$s</span><span class="ab-attr__hide">%2$s</span></summary>%3$s</details>',
				esc_html__( 'Show child attributes', 'autobenefits' ),
				esc_html__( 'Hide child attributes', 'autobenefits' ),
				$children
			);
		}
	}
	return $html . '</li>';
}

/** A sample value for a schema: its example, else one built from its properties. */
function autobenefits_api_example( $spec, $schema, $depth = 0 ) {
	$schema = autobenefits_api_resolve( $spec, $schema );
	if ( array_key_exists( 'example', $schema ) ) {
		return $schema['example'];
	}
	if ( ! empty( $schema['enum'] ) ) {
		return reset( $schema['enum'] );
	}
	$type = $schema['type'] ?? ( isset( $schema['properties'] ) ? 'object' : 'string' );
	if ( $depth > 5 ) {
		return null;
	}
	switch ( $type ) {
		case 'object':
			$out = array();
			foreach ( (array) ( $schema['properties'] ?? array() ) as $key => $prop ) {
				$out[ $key ] = autobenefits_api_example( $spec, $prop, $depth + 1 );
			}
			if ( ! $out && is_array( $schema['additionalProperties'] ?? null ) ) {
				$out['key'] = autobenefits_api_example( $spec, $schema['additionalProperties'], $depth + 1 );
			}
			return (object) $out;
		case 'array':
			return array( autobenefits_api_example( $spec, $schema['items'] ?? array(), $depth + 1 ) );
		case 'integer':
		case 'number':
			return 0;
		case 'boolean':
			return true;
		default:
			return 'string';
	}
}

/** The example of a request body or response: its media example, else one built from its schema. */
function autobenefits_api_media_example( $spec, $body ) {
	$media = (array) ( $body['content']['application/json'] ?? array() );
	if ( array_key_exists( 'example', $media ) ) {
		return $media['example'];
	}
	if ( ! empty( $media['examples'] ) && is_array( $media['examples'] ) ) {
		$first = autobenefits_api_resolve( $spec, reset( $media['examples'] ) );
		if ( array_key_exists( 'value', $first ) ) {
			return $first['value'];
		}
	}
	return isset( $media['schema'] ) ? autobenefits_api_example( $spec, $media['schema'] ) : null;
}

/** Pretty JSON with two-space indents. */
function autobenefits_api_json( $value ) {
	$json = (string) wp_json_encode( $value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	return preg_replace_callback( '/^( +)/m', function ( $m ) {
		return str_repeat( ' ', (int) ( strlen( $m[1] ) / 2 ) );
	}, $json );
}

/** A value as a Python literal (dicts, lists, True/False/None), four-space indents. */
function autobenefits_api_python( $value, $level = 0 ) {
	if ( is_object( $value ) || ( is_array( $value ) && $value ) ) {
		$items   = (array) $value;
		$is_list = ! is_object( $value ) && array_keys( $items ) === range( 0, count( $items ) - 1 );
		$pad     = str_repeat( '    ', $level );
		$lines   = array();
		foreach ( $items as $key => $item ) {
			$lines[] = $pad . '    ' . ( $is_list ? '' : autobenefits_api_python( (string) $key ) . ': ' ) . autobenefits_api_python( $item, $level + 1 ) . ',';
		}
		if ( ! $lines ) {
			return '{}';
		}
		return ( $is_list ? '[' : '{' ) . "\n" . implode( "\n", $lines ) . "\n" . $pad . ( $is_list ? ']' : '}' );
	}
	if ( is_array( $value ) ) {
		return '[]';
	}
	if ( is_bool( $value ) ) {
		return $value ? 'True' : 'False';
	}
	if ( null === $value ) {
		return 'None';
	}
	if ( is_int( $value ) || is_float( $value ) ) {
		return (string) $value;
	}
	return (string) wp_json_encode( (string) $value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
}

/**
 * Code as escaped HTML with token classes: object keys, strings, numbers, keywords and
 * command-line flags. $lang picks the keyword list (json, shell, node, python).
 */
function autobenefits_api_highlight( $code, $lang = 'json' ) {
	$keywords = array(
		'json'   => 'true|false|null',
		'shell'  => 'curl',
		'node'   => 'const|await|new|true|false|null',
		'python' => 'import|True|False|None',
	);
	$pattern = '/(?<key>"(?:[^"\\\\]|\\\\.)*")(?=\s*:)'
		. '|(?<str>"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'|`[^`]*`)'
		. '|(?<flag>(?<=\s)--?[A-Za-z][\w-]*)'
		. '|(?<num>(?<![\w.])-?\d+(?:\.\d+)?(?![\w.]))'
		. '|(?<kw>\b(?:' . ( $keywords[ $lang ] ?? $keywords['json'] ) . ')\b)/';
	preg_match_all( $pattern, (string) $code, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );
	$html = '';
	$pos  = 0;
	foreach ( $matches as $match ) {
		list( $text, $offset ) = $match[0];
		$html .= esc_html( substr( $code, $pos, $offset - $pos ) );
		$class = 'p';
		foreach ( array( 'key' => 'k', 'str' => 's', 'flag' => 'f', 'num' => 'n', 'kw' => 'b' ) as $group => $short ) {
			if ( isset( $match[ $group ] ) && -1 !== $match[ $group ][1] && '' !== $match[ $group ][0] ) {
				$class = $short;
				break;
			}
		}
		$html .= sprintf( '<span class="t-%s">%s</span>', $class, esc_html( $text ) );
		$pos   = $offset + strlen( $text );
	}
	return $html . esc_html( substr( $code, $pos ) );
}

/** Highlighted code split into numbered lines (the numbers are CSS, so copy skips them). */
function autobenefits_api_lines( $html ) {
	$lines = explode( "\n", $html );
	return '<span class="ab-ln">' . implode( "</span>\n<span class=\"ab-ln\">", $lines ) . '</span>';
}

/**
 * How a request authenticates: the operation's own `security` when it has one (an empty
 * list means none), else the spec's. The first alternative's schemes, as
 * [ [ 'type' => basic|bearer|header|query, 'name' => header or parameter name ], ... ].
 * Schemes a sample can't express (e.g. cookie keys) are left out.
 */
function autobenefits_api_auth( $spec, $op ) {
	$requirements = array_key_exists( 'security', $op['op'] ) ? (array) $op['op']['security'] : (array) ( $spec['security'] ?? array() );
	$first        = $requirements ? (array) reset( $requirements ) : array();
	$auth         = array();
	foreach ( array_keys( $first ) as $name ) {
		$scheme = autobenefits_api_resolve( $spec, $spec['components']['securitySchemes'][ $name ] ?? array() );
		$type   = strtolower( (string) ( $scheme['type'] ?? '' ) );
		$http   = strtolower( (string) ( $scheme['scheme'] ?? '' ) );
		if ( 'http' === $type && 'basic' === $http ) {
			$auth[] = array( 'type' => 'basic', 'name' => '' );
		} elseif ( ( 'http' === $type && 'bearer' === $http ) || in_array( $type, array( 'oauth2', 'openidconnect' ), true ) ) {
			$auth[] = array( 'type' => 'bearer', 'name' => '' );
		} elseif ( 'apikey' === $type && ! empty( $scheme['name'] ) && in_array( $scheme['in'] ?? '', array( 'header', 'query' ), true ) ) {
			$auth[] = array( 'type' => $scheme['in'], 'name' => (string) $scheme['name'] );
		}
	}
	return $auth;
}

/**
 * The parts of a sample request: the path with path parameters filled in from their
 * examples, and the required query parameters and headers as [ name, value ] pairs.
 */
function autobenefits_api_request_parts( $spec, $op ) {
	$parts = array( 'path' => $op['path'], 'query' => array(), 'headers' => array() );
	foreach ( $op['params'] as $param ) {
		$param = autobenefits_api_resolve( $spec, $param );
		if ( ! isset( $param['name'], $param['in'] ) ) {
			continue;
		}
		$sample = $param['example'] ?? autobenefits_api_example( $spec, $param['schema'] ?? array() );
		if ( is_bool( $sample ) ) {
			$sample = $sample ? 'true' : 'false';
		} elseif ( ! is_scalar( $sample ) ) {
			$sample = (string) wp_json_encode( $sample );
		}
		if ( 'path' === $param['in'] ) {
			$parts['path'] = str_replace( '{' . $param['name'] . '}', rawurlencode( (string) $sample ), $parts['path'] );
		} elseif ( 'query' === $param['in'] && ! empty( $param['required'] ) ) {
			$parts['query'][] = array( (string) $param['name'], (string) $sample );
		} elseif ( 'header' === $param['in'] && ! empty( $param['required'] ) ) {
			$parts['headers'][] = array( (string) $param['name'], (string) $sample );
		}
	}
	return $parts;
}

/** Text for inside a shell double-quoted string, with nothing in it expanded. */
function autobenefits_api_shell_safe( $text ) {
	return str_replace( array( '\\', '"', '$', '`' ), array( '\\\\', '\\"', '\\$', '\\`' ), (string) $text );
}

/** A single-quoted JavaScript string. */
function autobenefits_api_js_string( $text ) {
	return "'" . str_replace( array( '\\', "'", "\n" ), array( '\\\\', "\\'", '\\n' ), (string) $text ) . "'";
}

/**
 * Request samples for an operation, as highlighted HTML keyed by language. Auth follows
 * the operation's security; credentials are environment variables in every language, never
 * values. Required query parameters and headers are included. The base URL is a span the
 * Sandbox / Production switch rewrites.
 */
function autobenefits_api_request_samples( $spec, $op, $base_url ) {
	$parts  = autobenefits_api_request_parts( $spec, $op );
	$auth   = autobenefits_api_auth( $spec, $op );
	$types  = array_column( $auth, 'type' );
	$method = strtoupper( $op['method'] );
	$body   = isset( $op['op']['requestBody'] ) ? autobenefits_api_media_example( $spec, autobenefits_api_resolve( $spec, $op['op']['requestBody'] ) ) : null;
	$json   = null !== $body ? autobenefits_api_json( $body ) : '';
	$query  = implode( '&', array_map( function ( $q ) {
		return rawurlencode( $q[0] ) . '=' . rawurlencode( $q[1] );
	}, $parts['query'] ) );
	$keys_in_query = array();
	foreach ( $auth as $scheme ) {
		if ( 'query' === $scheme['type'] ) {
			$keys_in_query[] = rawurlencode( $scheme['name'] );
		}
	}
	$add = function ( $string, $more ) {
		return '' === $string ? $more : $string . '&' . $more;
	};

	// Each sample is [ code, language ] segments, so a JSON body keeps its own colours.
	$samples = array();

	// cURL. A URL with a query string is quoted, so the shell leaves "&" alone and expands "$".
	$curl_query = $query;
	foreach ( $keys_in_query as $name ) {
		$curl_query = $add( $curl_query, $name . '=$WAY_API_KEY' );
	}
	$url  = AUTOBENEFITS_API_BASE . $parts['path'] . ( '' !== $curl_query ? '?' . $curl_query : '' );
	$curl = array( 'curl ' . ( 'HEAD' === $method ? '--head' : '-X ' . $method ) . ' ' . ( '' !== $curl_query ? '"' . $url . '"' : $url ) );
	foreach ( $auth as $scheme ) {
		if ( 'basic' === $scheme['type'] ) {
			$curl[] = '  -u "$WAY_API_USERNAME:$WAY_API_PASSWORD"';
		} elseif ( 'bearer' === $scheme['type'] ) {
			$curl[] = '  -H "Authorization: Bearer $WAY_API_TOKEN"';
		} elseif ( 'header' === $scheme['type'] ) {
			$curl[] = '  -H "' . autobenefits_api_shell_safe( $scheme['name'] ) . ': $WAY_API_KEY"';
		}
	}
	foreach ( $parts['headers'] as $header ) {
		$curl[] = '  -H "' . autobenefits_api_shell_safe( $header[0] . ': ' . $header[1] ) . '"';
	}
	if ( null !== $body ) {
		$curl[] = '  -H "Content-Type: application/json"';
		$curl[] = '  -d \'';
	}
	$samples['curl'] = array( array( implode( " \\\n", $curl ), 'shell' ) );
	if ( null !== $body ) {
		$samples['curl'][] = array( str_replace( "'", "'\\''", $json ), 'json' );
		$samples['curl'][] = array( "'", 'shell' );
	}

	// Node.js (fetch, Node 18+). A promise chain, not top-level await, so it also runs pasted
	// into a CommonJS .js file. An API key in the query makes the URL a template literal.
	$path_query = AUTOBENEFITS_API_BASE . $parts['path'] . ( '' !== $query ? '?' . $query : '' );
	if ( $keys_in_query ) {
		$node_query = $query;
		foreach ( $keys_in_query as $name ) {
			$node_query = $add( $node_query, $name . '=${process.env.WAY_API_KEY}' );
		}
		$node_url = '`' . AUTOBENEFITS_API_BASE . $parts['path'] . '?' . $node_query . '`';
	} else {
		$node_url = autobenefits_api_js_string( $path_query );
	}
	$headers = array();
	foreach ( $auth as $scheme ) {
		if ( 'basic' === $scheme['type'] ) {
			$headers[] = 'Authorization: `Basic ${auth}`';
		} elseif ( 'bearer' === $scheme['type'] ) {
			$headers[] = 'Authorization: `Bearer ${process.env.WAY_API_TOKEN}`';
		} elseif ( 'header' === $scheme['type'] ) {
			$headers[] = autobenefits_api_js_string( $scheme['name'] ) . ': process.env.WAY_API_KEY';
		}
	}
	foreach ( $parts['headers'] as $header ) {
		$headers[] = autobenefits_api_js_string( $header[0] ) . ': ' . autobenefits_api_js_string( $header[1] );
	}
	if ( null !== $body ) {
		$headers[] = "'Content-Type': 'application/json'";
	}
	$node = '';
	if ( in_array( 'basic', $types, true ) ) {
		$node .= "const auth = Buffer.from(`\${process.env.WAY_API_USERNAME}:\${process.env.WAY_API_PASSWORD}`).toString('base64');\n\n";
	}
	$node .= 'fetch(' . $node_url . ", {\n  method: '" . $method . "',";
	if ( $headers ) {
		$node .= "\n  headers: {\n    " . implode( ",\n    ", $headers ) . ",\n  },";
	}
	$samples['node'] = array( array( $node, 'node' ) );
	if ( null !== $body ) {
		$samples['node'][] = array( "\n  body: JSON.stringify(", 'node' );
		$samples['node'][] = array( str_replace( "\n", "\n  ", $json ), 'json' );
		$samples['node'][] = array( '),', 'node' );
	}
	$samples['node'][] = array( "\n})\n" . ( 'HEAD' === $method ? '  .then((response) => console.log(response.status));' : "  .then((response) => response.json())\n  .then((data) => console.log(data));" ), 'node' );

	// Python (requests). Query parameters go in params=, headers in headers=.
	$params = array();
	foreach ( $parts['query'] as $q ) {
		$params[] = autobenefits_api_python( $q[0] ) . ': ' . autobenefits_api_python( $q[1] );
	}
	foreach ( $auth as $scheme ) {
		if ( 'query' === $scheme['type'] ) {
			$params[] = autobenefits_api_python( $scheme['name'] ) . ': os.environ["WAY_API_KEY"]';
		}
	}
	$py_headers = array();
	foreach ( $auth as $scheme ) {
		if ( 'bearer' === $scheme['type'] ) {
			$py_headers[] = '"Authorization": "Bearer " + os.environ["WAY_API_TOKEN"]';
		} elseif ( 'header' === $scheme['type'] ) {
			$py_headers[] = autobenefits_api_python( $scheme['name'] ) . ': os.environ["WAY_API_KEY"]';
		}
	}
	foreach ( $parts['headers'] as $header ) {
		$py_headers[] = autobenefits_api_python( $header[0] ) . ': ' . autobenefits_api_python( $header[1] );
	}
	$call    = 'TRACE' === $method ? "requests.request(\n    \"TRACE\",\n    " : 'requests.' . strtolower( $method ) . "(\n    ";
	$python  = "import os\nimport requests\n\nresponse = " . $call . '"' . AUTOBENEFITS_API_BASE . $parts['path'] . '",';
	$python .= $params ? "\n    params={\n        " . implode( ",\n        ", $params ) . ",\n    }," : '';
	$python .= $py_headers ? "\n    headers={\n        " . implode( ",\n        ", $py_headers ) . ",\n    }," : '';
	$python .= in_array( 'basic', $types, true ) ? "\n    auth=(os.environ[\"WAY_API_USERNAME\"], os.environ[\"WAY_API_PASSWORD\"])," : '';
	$python .= null !== $body ? "\n    json=" . autobenefits_api_python( $body, 1 ) . ',' : '';
	$samples['python'] = array( array( $python . "\n)\n" . ( 'HEAD' === $method ? 'print(response.status_code)' : 'data = response.json()' ), 'python' ) );

	$server = '<span data-ab-server-url>' . esc_html( $base_url ) . '</span>';
	$out    = array();
	foreach ( $samples as $lang => $segments ) {
		$html = '';
		foreach ( $segments as $segment ) {
			$html .= autobenefits_api_highlight( $segment[0], $segment[1] );
		}
		$out[ $lang ] = autobenefits_api_lines( str_replace( AUTOBENEFITS_API_BASE, $server, $html ) );
	}
	return $out;
}

/** The languages request samples come in: key => label. */
function autobenefits_api_languages() {
	return array(
		'curl'   => 'cURL',
		'node'   => 'Node.js',
		'python' => 'Python',
	);
}

/** A copy button for the panel it sits in. */
function autobenefits_api_copy_button() {
	return sprintf(
		'<button type="button" class="ab-code__icon" data-ab-copy aria-label="%1$s" title="%1$s" data-label="%1$s" data-done="%2$s"><span class="ab-ic-copy">%3$s</span><span class="ab-ic-done">%4$s</span></button>',
		esc_attr__( 'Copy', 'autobenefits' ),
		esc_attr__( 'Copied', 'autobenefits' ),
		autobenefits_dev_icon( 'copy', 15 ),
		autobenefits_dev_icon( 'check', 15 )
	);
}

/** The dark request panel: language tabs, Sandbox / Production, copy. */
function autobenefits_api_request_panel( $spec, $op, $servers ) {
	$samples = autobenefits_api_request_samples( $spec, $op, $servers ? $servers[0]['url'] : '' );

	$html  = '<div class="ab-code ab-code--request" data-ab-code data-lang="curl"><div class="ab-code__bar">';
	$html .= sprintf( '<select class="ab-code__select" data-ab-lang aria-label="%s">', esc_attr__( 'Language', 'autobenefits' ) );
	foreach ( autobenefits_api_languages() as $key => $label ) {
		$html .= sprintf( '<option value="%s">%s</option>', esc_attr( $key ), esc_html( $label ) );
	}
	$html .= '</select>';
	if ( count( $servers ) > 1 ) {
		$html .= sprintf( '<select class="ab-code__select" data-ab-server aria-label="%s">', esc_attr__( 'Environment', 'autobenefits' ) );
		foreach ( $servers as $server ) {
			$html .= sprintf( '<option value="%s">%s</option>', esc_attr( $server['url'] ), esc_html( $server['label'] ) );
		}
		$html .= '</select>';
	}
	$html .= autobenefits_api_copy_button() . '</div>';
	foreach ( $samples as $lang => $code ) {
		$html .= sprintf( '<pre class="ab-code__pre ab-code__pre--lines" data-lang="%s"><code>%s</code></pre>', esc_attr( $lang ), $code );
	}
	return $html . '</div>';
}

/** A light panel of JSON samples, with tabs when there is more than one (e.g. 200 / 400). */
function autobenefits_api_json_panel( $title, $samples ) {
	$html  = '<div class="ab-code ab-code--light" data-ab-code><div class="ab-code__bar">';
	$html .= '<span class="ab-code__title">' . esc_html( $title ) . '</span>';
	if ( count( $samples ) > 1 ) {
		$html .= sprintf( '<span class="ab-code__tabs" role="tablist" aria-label="%s">', esc_attr__( 'Response status', 'autobenefits' ) );
		$first = true;
		foreach ( array_keys( $samples ) as $key ) {
			$html .= sprintf(
				'<button type="button" role="tab" class="ab-code__tab%1$s" aria-selected="%2$s" data-ab-tab="%3$s">%4$s</button>',
				$first ? ' is-active' : '',
				$first ? 'true' : 'false',
				esc_attr( (string) $key ),
				esc_html( (string) $key )
			);
			$first = false;
		}
		$html .= '</span>';
	} elseif ( $samples && is_int( key( $samples ) ) ) {
		$html .= autobenefits_api_status_code( key( $samples ) );
	}
	$html .= autobenefits_api_copy_button() . '</div>';
	foreach ( $samples as $key => $sample ) {
		$html .= sprintf( '<pre class="ab-code__pre" data-ab-pane="%s"><code>%s</code></pre>', esc_attr( (string) $key ), autobenefits_api_highlight( autobenefits_api_json( $sample ) ) );
	}
	return $html . '</div>';
}

/** One endpoint: docs on the left, request and response samples on the right. */
function autobenefits_api_render_operation( $spec, $op, $servers ) {
	$o     = $op['op'];
	$html  = sprintf( '<section class="ab-op" id="%s"><div class="ab-op__docs">', esc_attr( $op['id'] ) );
	$html .= sprintf( '<h3 class="ab-op__title">%s%s</h3>', esc_html( $o['summary'] ?? $op['id'] ), autobenefits_api_heading_link( $op['id'] ) );
	$html .= sprintf( '<p class="ab-op__endpoint">%s <code>%s</code></p>', autobenefits_api_method( $op['method'] ), autobenefits_api_path( $op['path'] ) );
	if ( ! empty( $o['description'] ) ) {
		$html .= '<div class="ab-op__desc">' . autobenefits_api_md( $o['description'] ) . '</div>';
	}

	$params = array();
	foreach ( $op['params'] as $param ) {
		$param = autobenefits_api_resolve( $spec, $param );
		if ( isset( $param['name'] ) ) {
			$params[] = autobenefits_api_field( $spec, $param['name'], $param, ! empty( $param['required'] ), 0, (string) ( $param['in'] ?? '' ) );
		}
	}
	if ( $params ) {
		$html .= sprintf( '<h4 class="ab-op__label">%s</h4><ul class="ab-attrs">%s</ul>', esc_html__( 'Path parameters', 'autobenefits' ), implode( '', $params ) );
	}

	$body = isset( $o['requestBody'] ) ? autobenefits_api_resolve( $spec, $o['requestBody'] ) : array();
	if ( $body ) {
		$schema = $body['content']['application/json']['schema'] ?? array();
		$html  .= sprintf( '<h4 class="ab-op__label">%s', esc_html__( 'Body parameters', 'autobenefits' ) );
		if ( autobenefits_api_ref_name( $schema ) ) {
			$html .= ' <span class="ab-op__schema">' . autobenefits_api_type( $spec, $schema ) . '</span>';
		}
		$html .= '</h4>' . autobenefits_api_fields( $spec, $schema );
	}

	$responses = (array) ( $o['responses'] ?? array() );
	$samples   = array();
	if ( $responses ) {
		$html .= sprintf( '<h4 class="ab-op__label">%s</h4><ul class="ab-responses">', esc_html__( 'Responses', 'autobenefits' ) );
		foreach ( $responses as $code => $response ) {
			$response = autobenefits_api_resolve( $spec, $response );
			$schema   = $response['content']['application/json']['schema'] ?? null;
			$html    .= '<li>' . autobenefits_api_status_code( $code ) . '<span>' . esc_html( $response['description'] ?? '' ) . '</span>';
			if ( $schema ) {
				$html .= ' <span class="ab-responses__schema">' . autobenefits_api_type( $spec, $schema ) . '</span>';
			}
			$html .= '</li>';
			// A sample from the response's example, or built from its schema when it has none.
			$media = (array) ( $response['content']['application/json'] ?? array() );
			if ( array_key_exists( 'example', $media ) || ! empty( $media['examples'] ) || isset( $media['schema'] ) ) {
				$samples[ $code ] = autobenefits_api_media_example( $spec, $response );
			}
		}
		$html .= '</ul>';
	}

	$html .= '</div><div class="ab-op__code">' . autobenefits_api_request_panel( $spec, $op, $servers );
	if ( $samples ) {
		$html .= autobenefits_api_json_panel( __( 'Response', 'autobenefits' ), $samples );
	}
	return $html . '</div></section>';
}

/** One data model: its fields on the left, a sample object on the right. */
function autobenefits_api_render_model( $spec, $name, $schema ) {
	$resolved = autobenefits_api_resolve( $spec, $schema );
	$id       = 'model-' . autobenefits_api_anchor( $name );
	$html     = sprintf( '<section class="ab-op ab-op--model" id="%s"><div class="ab-op__docs">', esc_attr( $id ) );
	$html    .= sprintf( '<h3 class="ab-op__title">%s%s</h3>', esc_html( $name ), autobenefits_api_heading_link( $id ) );
	if ( ! empty( $resolved['description'] ) ) {
		$html .= '<div class="ab-op__desc">' . autobenefits_api_md( $resolved['description'] ) . '</div>';
	}
	$html .= autobenefits_api_fields( $spec, $resolved ) . '</div><div class="ab-op__code">';
	/* translators: %s: a data model's name, e.g. SubscriptionRequest */
	$html .= autobenefits_api_json_panel( sprintf( __( 'The %s object', 'autobenefits' ), $name ), array( 'sample' => autobenefits_api_example( $spec, $resolved ) ) );
	return $html . '</div></section>';
}

/** The intro's "Base URLs" panel. */
function autobenefits_api_servers_panel( $servers ) {
	$html = sprintf( '<div class="ab-code ab-code--light"><div class="ab-code__bar"><span class="ab-code__title">%s</span></div><dl class="ab-code__list">', esc_html__( 'Base URLs', 'autobenefits' ) );
	foreach ( $servers as $server ) {
		$html .= sprintf( '<div><dt>%s</dt><dd><code>%s</code></dd></div>', esc_html( $server['label'] ), esc_html( $server['url'] ) );
	}
	return $html . '</dl></div>';
}

/** The intro's "Endpoints" panel: every operation, linked to its section. */
function autobenefits_api_endpoints_panel( $groups ) {
	$html = sprintf( '<div class="ab-code ab-code--light"><div class="ab-code__bar"><span class="ab-code__title">%s</span></div><ul class="ab-code__list ab-code__endpoints">', esc_html__( 'Endpoints', 'autobenefits' ) );
	foreach ( $groups as $group ) {
		foreach ( $group['ops'] as $op ) {
			$html .= sprintf(
				'<li><a href="#%1$s" title="%2$s">%3$s<code>%4$s</code></a></li>',
				esc_attr( $op['id'] ),
				esc_attr( $op['op']['summary'] ?? '' ),
				autobenefits_api_method( $op['method'] ),
				autobenefits_api_path( $op['path'] )
			);
		}
	}
	return $html . '</ul></div>';
}

/** The x-error-codes groups as tables. */
function autobenefits_api_render_errors( $spec ) {
	$html = '';
	foreach ( (array) ( $spec['x-error-codes'] ?? array() ) as $group ) {
		if ( empty( $group['codes'] ) ) {
			continue;
		}
		$html .= '<div class="ab-errors">';
		if ( ! empty( $group['title'] ) ) {
			$html .= sprintf( '<h3 class="ab-op__title">%s</h3>', esc_html( $group['title'] ) );
		}
		if ( ! empty( $group['description'] ) ) {
			$html .= '<div class="ab-op__desc">' . autobenefits_api_md( $group['description'] ) . '</div>';
		}
		$html .= sprintf(
			'<div class="ab-table"><table><thead><tr><th>%s</th><th>%s</th></tr></thead><tbody>',
			esc_html__( 'Code', 'autobenefits' ),
			esc_html__( 'Message', 'autobenefits' )
		);
		foreach ( (array) $group['codes'] as $row ) {
			$code  = (string) ( $row['code'] ?? '' );
			$html .= sprintf(
				'<tr><td>%s</td><td>%s</td></tr>',
				'' !== $code ? '<code>' . esc_html( $code ) . '</code>' : '<span class="ab-muted">' . esc_html__( '(no code)', 'autobenefits' ) . '</span>',
				esc_html( (string) ( $row['message'] ?? '' ) )
			);
		}
		$html .= '</tbody></table></div></div>';
	}
	return $html;
}
