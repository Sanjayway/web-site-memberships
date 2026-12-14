<?php
/**
 * Template Name: API reference
 *
 * One API in the developer portal (WB-1412). The page body holds the guides (access,
 * authentication, lifecycle); the reference - endpoints, data models, errors - is
 * rendered from the OpenAPI spec in the page's "OpenAPI spec" field (inc/openapi.php).
 * An API can also be its guide alone, with no spec (the car wash APIs, WB-1458).
 * The sidebar is the portal's page tree, so a new API page appears in it on publish.
 * Light and dark themes: the visitor's OS setting, or their choice in the sidebar.
 */
get_header();
$id      = get_the_ID();
$status  = wa_dev_status( $id );
// A "Coming soon" API shows no reference, even with a spec saved: it isn't released yet,
// and the portal doesn't link to it. Set it to Beta or Live to show the reference.
$spec    = 'soon' === $status ? null : wa_api_spec( $id );
$servers = $spec ? wa_api_servers( $spec ) : array();
$groups  = $spec ? wa_api_groups( $spec ) : array();
$schemas = $spec ? (array) ( $spec['components']['schemas'] ?? array() ) : array();
$errors  = $spec ? wa_api_render_errors( $spec ) : '';
list( $guide, $headings ) = wa_dev_headings( apply_filters( 'the_content', (string) get_post_field( 'post_content', $id ) ) );
$has_guide = '' !== trim( wp_strip_all_tags( $guide ) );

// The sidebar's "on this page" list for the current API.
$toc = $headings;
if ( $groups ) {
	$toc[] = array( 'id' => 'endpoints', 'text' => __( 'Endpoints', 'wayadvantage' ), 'ops' => array_merge( ...array_values( wp_list_pluck( $groups, 'ops' ) ) ) );
}
if ( $schemas ) {
	$toc[] = array( 'id' => 'models', 'text' => __( 'Data models', 'wayadvantage' ) );
}
if ( $errors ) {
	$toc[] = array( 'id' => 'errors', 'text' => __( 'Errors', 'wayadvantage' ) );
}
?>
<div class="wa-dev" data-wa-dev>
	<script>
		// A saved light/dark choice applies before first paint; without one, the OS setting does (theme.css).
		try { var waTheme = localStorage.getItem( 'wa-dev-theme' ); if ( waTheme ) { document.currentScript.parentNode.setAttribute( 'data-theme', waTheme ); } } catch ( e ) {}
	</script>
	<?php get_template_part( 'template-parts/developer-nav', null, array( 'current' => $id, 'toc' => $toc ) ); ?>

	<div class="wa-dev__main">
		<section class="wa-op wa-dev__intro<?php echo $spec ? '' : ' wa-op--single'; ?>">
			<div class="wa-op__docs">
				<?php
				echo wa_dev_breadcrumb( $id );
				$section = wa_dev_section( $id );
				if ( '' !== $section ) {
					printf( '<p class="wa-dev__section">%s</p>', esc_html( $section ) );
				}
				?>
				<div class="wa-dev__title-row">
					<h1 class="wa-dev__title"><?php the_title(); ?></h1>
					<span class="wa-dev__pills">
						<?php
						echo wa_dev_pills( get_post( $id ) );
						if ( $spec && ! empty( $spec['info']['version'] ) ) {
							printf( '<span class="wa-dev-pill wa-dev-pill--version">v%s</span>', esc_html( $spec['info']['version'] ) );
						}
						?>
					</span>
				</div>
				<?php
				$summary = wa_field( 'wa_api_summary', $id );
				if ( $summary ) {
					printf( '<p class="wa-dev__lede">%s</p>', esc_html( $summary ) );
				}
				?>
				<div class="wa-dev__actions">
					<button type="button" class="wa-dev__action" data-wa-copy-link data-label="<?php esc_attr_e( 'Copy link', 'wayadvantage' ); ?>" data-done="<?php esc_attr_e( 'Link copied', 'wayadvantage' ); ?>">
						<?php echo wa_icon( 'link', 14 ); ?><span><?php esc_html_e( 'Copy link', 'wayadvantage' ); ?></span>
					</button>
					<?php if ( $spec ) : ?>
						<button type="button" class="wa-dev__action" data-wa-download-spec data-filename="<?php echo esc_attr( get_post_field( 'post_name', $id ) ); ?>-openapi.json">
							<?php echo wa_icon( 'download', 14 ); ?><span><?php esc_html_e( 'OpenAPI spec', 'wayadvantage' ); ?></span>
						</button>
					<?php endif; ?>
				</div>

				<?php if ( $has_guide ) : ?>
					<div class="wa-dev__guide wa-prose"><?php echo $guide; ?></div>
				<?php endif; ?>

				<?php // Any API without a usable spec - not only a "Coming soon" one - says so, rather than show an empty page. ?>
				<?php
				// "Coming soon" while the API isn't released, or while a released one has neither
				// a reference nor a guide. A guide with no spec is the whole page (WB-1458).
				if ( 'soon' === $status || ( ! $spec && ! $has_guide ) ) :
					$root = wa_dev_root( $id );
					?>
					<div class="wa-dev__soon">
						<?php echo wa_icon( 'clock', 20 ); ?>
						<p><?php esc_html_e( 'The reference for this API is coming soon.', 'wayadvantage' ); ?></p>
						<?php
						if ( $root ) {
							echo wa_cta( wa_field( 'wa_dev_cta_label', $root ), wa_field( 'wa_dev_cta_url', $root ), 'wa-btn wa-btn--aqua wa-btn--sm' );
						}
						?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $spec ) : ?>
				<div class="wa-op__code">
					<?php
					if ( $servers ) {
						echo wa_api_servers_panel( $servers );
					}
					if ( $groups ) {
						echo wa_api_endpoints_panel( $groups );
					}
					?>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $groups ) : ?>
			<h2 class="wa-dev__h2" id="endpoints"><?php esc_html_e( 'Endpoints', 'wayadvantage' ); ?></h2>
			<?php foreach ( $groups as $group ) : ?>
				<?php if ( count( $groups ) > 1 || ! empty( $group['tag']['description'] ) ) : ?>
					<div class="wa-dev__tag">
						<?php if ( count( $groups ) > 1 ) : ?>
							<h3 class="wa-dev__h3"><?php echo esc_html( $group['tag']['name'] ); ?></h3>
						<?php endif; ?>
						<?php echo ! empty( $group['tag']['description'] ) ? wa_api_md( $group['tag']['description'] ) : ''; ?>
					</div>
				<?php endif; ?>
				<?php
				foreach ( $group['ops'] as $op ) {
					echo wa_api_render_operation( $spec, $op, $servers );
				}
				?>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ( $schemas ) : ?>
			<section class="wa-dev__section" id="models">
				<h2 class="wa-dev__h2"><?php esc_html_e( 'Data models', 'wayadvantage' ); ?></h2>
				<?php
				foreach ( $schemas as $name => $schema ) {
					echo wa_api_render_model( $spec, (string) $name, (array) $schema );
				}
				?>
			</section>
		<?php endif; ?>

		<?php if ( $errors ) : ?>
			<section class="wa-dev__section" id="errors">
				<h2 class="wa-dev__h2"><?php esc_html_e( 'Errors', 'wayadvantage' ); ?></h2>
				<?php echo $errors; ?>
			</section>
		<?php endif; ?>

		<?php if ( $spec ) : ?>
			<?php // Re-encoded from the stored text, not from $spec (PHP arrays), so an empty {} stays {} in the download. ?>
			<script type="application/json" id="wa-openapi-spec"><?php echo wa_api_spec_json( get_post_meta( $id, 'wa_api_spec', true ), JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
