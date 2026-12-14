<?php
/**
 * Template Name: Auto Benefits - API reference
 *
 * One API in the developer portal (WB-1413, as on wayadvantage.com). The page body holds the guides (access,
 * authentication, lifecycle); the reference - endpoints, data models, errors - is
 * rendered from the OpenAPI spec in the page's "OpenAPI spec" field (inc/openapi.php).
 * An API can also be its guide alone, with no spec (the car wash APIs, WB-1458).
 * The sidebar is the portal's page tree, so a new API page appears in it on publish.
 * Light and dark themes: the visitor's OS setting, or their choice in the sidebar.
 *
 * @package autobenefits
 */

get_header();
$id      = get_the_ID();
$status  = autobenefits_dev_status( $id );
// A "Coming soon" API shows no reference, even with a spec saved: it isn't released yet,
// and the portal doesn't link to it. Set it to Beta or Live to show the reference.
$spec    = 'soon' === $status ? null : autobenefits_api_spec( $id );
$servers = $spec ? autobenefits_api_servers( $spec ) : array();
$groups  = $spec ? autobenefits_api_groups( $spec ) : array();
$schemas = $spec ? (array) ( $spec['components']['schemas'] ?? array() ) : array();
$errors  = $spec ? autobenefits_api_render_errors( $spec ) : '';
list( $guide, $headings ) = autobenefits_dev_headings( apply_filters( 'the_content', (string) get_post_field( 'post_content', $id ) ) );
$has_guide = '' !== trim( wp_strip_all_tags( $guide ) );

// The sidebar's "on this page" list for the current API.
$toc = $headings;
if ( $groups ) {
	$toc[] = array( 'id' => 'endpoints', 'text' => __( 'Endpoints', 'autobenefits' ), 'ops' => array_merge( ...array_values( wp_list_pluck( $groups, 'ops' ) ) ) );
}
if ( $schemas ) {
	$toc[] = array( 'id' => 'models', 'text' => __( 'Data models', 'autobenefits' ) );
}
if ( $errors ) {
	$toc[] = array( 'id' => 'errors', 'text' => __( 'Errors', 'autobenefits' ) );
}
?>
<div class="ab-dev-page">
<?php get_template_part( 'template-parts/developer-header' ); ?>
<div class="ab-dev" data-ab-dev>
	<script>
		// A saved light/dark choice applies before first paint; without one, the OS setting does (css/developer.css).
		try { var abTheme = localStorage.getItem( 'ab-dev-theme' ); if ( abTheme ) { document.currentScript.parentNode.setAttribute( 'data-theme', abTheme ); } } catch ( e ) {}
	</script>
	<?php get_template_part( 'template-parts/developer-nav', null, array( 'current' => $id, 'toc' => $toc ) ); ?>

	<div class="ab-dev__main">
		<section class="ab-op ab-dev__intro<?php echo $spec ? '' : ' ab-op--single'; ?>">
			<div class="ab-op__docs">
				<?php
				echo autobenefits_dev_breadcrumb( $id );
				$section = autobenefits_dev_section( $id );
				if ( '' !== $section ) {
					printf( '<p class="ab-dev__section">%s</p>', esc_html( $section ) );
				}
				?>
				<div class="ab-dev__title-row">
					<h1 class="ab-dev__title"><?php the_title(); ?></h1>
					<span class="ab-dev__pills">
						<?php
						echo autobenefits_dev_pills( get_post( $id ) );
						if ( $spec && ! empty( $spec['info']['version'] ) ) {
							printf( '<span class="ab-dev-pill ab-dev-pill--version">v%s</span>', esc_html( $spec['info']['version'] ) );
						}
						?>
					</span>
				</div>
				<?php
				$summary = autobenefits_dev_field( 'autobenefits_api_summary', $id );
				if ( $summary ) {
					printf( '<p class="ab-dev__lede">%s</p>', esc_html( $summary ) );
				}
				?>
				<div class="ab-dev__actions">
					<button type="button" class="ab-dev__action" data-ab-copy-link data-label="<?php esc_attr_e( 'Copy link', 'autobenefits' ); ?>" data-done="<?php esc_attr_e( 'Link copied', 'autobenefits' ); ?>">
						<?php echo autobenefits_dev_icon( 'link', 14 ); ?><span><?php esc_html_e( 'Copy link', 'autobenefits' ); ?></span>
					</button>
					<?php if ( $spec ) : ?>
						<button type="button" class="ab-dev__action" data-ab-download-spec data-filename="<?php echo esc_attr( get_post_field( 'post_name', $id ) ); ?>-openapi.json">
							<?php echo autobenefits_dev_icon( 'download', 14 ); ?><span><?php esc_html_e( 'OpenAPI spec', 'autobenefits' ); ?></span>
						</button>
					<?php endif; ?>
				</div>

				<?php if ( $has_guide ) : ?>
					<div class="ab-dev__guide ab-prose"><?php echo $guide; ?></div>
				<?php endif; ?>

				<?php
				// "Coming soon" while the API isn't released, or while a released one has neither
				// a reference nor a guide. A guide with no spec is the whole page (WB-1458).
				if ( 'soon' === $status || ( ! $spec && ! $has_guide ) ) :
					$root = autobenefits_dev_root( $id );
					?>
					<div class="ab-dev__soon">
						<?php echo autobenefits_dev_icon( 'clock', 20 ); ?>
						<p><?php esc_html_e( 'The reference for this API is coming soon.', 'autobenefits' ); ?></p>
						<?php
						if ( $root ) {
							echo autobenefits_dev_cta( autobenefits_dev_field( 'autobenefits_dev_cta_label', $root ), autobenefits_dev_field( 'autobenefits_dev_cta_url', $root ), 'ab-btn ab-btn--aqua ab-btn--sm' );
						}
						?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $spec ) : ?>
				<div class="ab-op__code">
					<?php
					if ( $servers ) {
						echo autobenefits_api_servers_panel( $servers );
					}
					if ( $groups ) {
						echo autobenefits_api_endpoints_panel( $groups );
					}
					?>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $groups ) : ?>
			<h2 class="ab-dev__h2" id="endpoints"><?php esc_html_e( 'Endpoints', 'autobenefits' ); ?></h2>
			<?php foreach ( $groups as $group ) : ?>
				<?php if ( count( $groups ) > 1 || ! empty( $group['tag']['description'] ) ) : ?>
					<div class="ab-dev__tag">
						<?php if ( count( $groups ) > 1 ) : ?>
							<h3 class="ab-dev__h3"><?php echo esc_html( $group['tag']['name'] ); ?></h3>
						<?php endif; ?>
						<?php echo ! empty( $group['tag']['description'] ) ? autobenefits_api_md( $group['tag']['description'] ) : ''; ?>
					</div>
				<?php endif; ?>
				<?php
				foreach ( $group['ops'] as $op ) {
					echo autobenefits_api_render_operation( $spec, $op, $servers );
				}
				?>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ( $schemas ) : ?>
			<section class="ab-dev__section" id="models">
				<h2 class="ab-dev__h2"><?php esc_html_e( 'Data models', 'autobenefits' ); ?></h2>
				<?php
				foreach ( $schemas as $name => $schema ) {
					echo autobenefits_api_render_model( $spec, (string) $name, (array) $schema );
				}
				?>
			</section>
		<?php endif; ?>

		<?php if ( $errors ) : ?>
			<section class="ab-dev__section" id="errors">
				<h2 class="ab-dev__h2"><?php esc_html_e( 'Errors', 'autobenefits' ); ?></h2>
				<?php echo $errors; ?>
			</section>
		<?php endif; ?>

		<?php if ( $spec ) : ?>
			<script type="application/json" id="ab-openapi-spec"><?php echo autobenefits_api_spec_json( get_post_meta( $id, 'autobenefits_api_spec', true ), JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
		<?php endif; ?>
	</div>
</div>
<?php get_template_part( 'template-parts/developer-footer' ); ?>
</div>
<?php
get_footer();
