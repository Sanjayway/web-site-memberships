<?php
/**
 * Template Name: Drive Assure - API reference
 *
 * One API in the developer portal (WB-1413, as on wayadvantage.com). The page body holds the guides (access,
 * authentication, lifecycle); the reference - endpoints, data models, errors - is
 * rendered from the OpenAPI spec in the page's "OpenAPI spec" field (inc/openapi.php).
 * An API can also be its guide alone, with no spec (the car wash APIs, WB-1458).
 * The sidebar is the portal's page tree, so a new API page appears in it on publish.
 * Light and dark themes: the visitor's OS setting, or their choice in the sidebar.
 *
 * @package drive-assure
 */

get_header();
$id      = get_the_ID();
$status  = drive_assure_dev_status( $id );
// A "Coming soon" API shows no reference, even with a spec saved: it isn't released yet,
// and the portal doesn't link to it. Set it to Beta or Live to show the reference.
$spec    = 'soon' === $status ? null : drive_assure_api_spec( $id );
$servers = $spec ? drive_assure_api_servers( $spec ) : array();
$groups  = $spec ? drive_assure_api_groups( $spec ) : array();
$schemas = $spec ? (array) ( $spec['components']['schemas'] ?? array() ) : array();
$errors  = $spec ? drive_assure_api_render_errors( $spec ) : '';
list( $guide, $headings ) = drive_assure_dev_headings( apply_filters( 'the_content', (string) get_post_field( 'post_content', $id ) ) );
$has_guide = '' !== trim( wp_strip_all_tags( $guide ) );

// The sidebar's "on this page" list for the current API.
$toc = $headings;
if ( $groups ) {
	$toc[] = array( 'id' => 'endpoints', 'text' => __( 'Endpoints', 'drive-assure' ), 'ops' => array_merge( ...array_values( wp_list_pluck( $groups, 'ops' ) ) ) );
}
if ( $schemas ) {
	$toc[] = array( 'id' => 'models', 'text' => __( 'Data models', 'drive-assure' ) );
}
if ( $errors ) {
	$toc[] = array( 'id' => 'errors', 'text' => __( 'Errors', 'drive-assure' ) );
}
?>
<div class="da-dev-page">
<?php get_template_part( 'template-parts/developer-header' ); ?>
<div class="da-dev" data-da-dev>
	<script>
		// A saved light/dark choice applies before first paint; without one, the OS setting does (css/developer.css).
		try { var daTheme = localStorage.getItem( 'da-dev-theme' ); if ( daTheme ) { document.currentScript.parentNode.setAttribute( 'data-theme', daTheme ); } } catch ( e ) {}
	</script>
	<?php get_template_part( 'template-parts/developer-nav', null, array( 'current' => $id, 'toc' => $toc ) ); ?>

	<div class="da-dev__main">
		<section class="da-op da-dev__intro<?php echo $spec ? '' : ' da-op--single'; ?>">
			<div class="da-op__docs">
				<?php
				echo drive_assure_dev_breadcrumb( $id );
				$section = drive_assure_dev_section( $id );
				if ( '' !== $section ) {
					printf( '<p class="da-dev__section">%s</p>', esc_html( $section ) );
				}
				?>
				<div class="da-dev__title-row">
					<h1 class="da-dev__title"><?php the_title(); ?></h1>
					<span class="da-dev__pills">
						<?php
						echo drive_assure_dev_pills( get_post( $id ) );
						if ( $spec && ! empty( $spec['info']['version'] ) ) {
							printf( '<span class="da-dev-pill da-dev-pill--version">v%s</span>', esc_html( $spec['info']['version'] ) );
						}
						?>
					</span>
				</div>
				<?php
				$summary = drive_assure_dev_field( 'drive_assure_api_summary', $id );
				if ( $summary ) {
					printf( '<p class="da-dev__lede">%s</p>', esc_html( $summary ) );
				}
				?>
				<div class="da-dev__actions">
					<button type="button" class="da-dev__action" data-da-copy-link data-label="<?php esc_attr_e( 'Copy link', 'drive-assure' ); ?>" data-done="<?php esc_attr_e( 'Link copied', 'drive-assure' ); ?>">
						<?php echo drive_assure_dev_icon( 'link', 14 ); ?><span><?php esc_html_e( 'Copy link', 'drive-assure' ); ?></span>
					</button>
					<?php if ( $spec ) : ?>
						<button type="button" class="da-dev__action" data-da-download-spec data-filename="<?php echo esc_attr( get_post_field( 'post_name', $id ) ); ?>-openapi.json">
							<?php echo drive_assure_dev_icon( 'download', 14 ); ?><span><?php esc_html_e( 'OpenAPI spec', 'drive-assure' ); ?></span>
						</button>
					<?php endif; ?>
				</div>

				<?php if ( $has_guide ) : ?>
					<div class="da-dev__guide da-prose"><?php echo $guide; ?></div>
				<?php endif; ?>

				<?php
				// "Coming soon" while the API isn't released, or while a released one has neither
				// a reference nor a guide. A guide with no spec is the whole page (WB-1458).
				if ( 'soon' === $status || ( ! $spec && ! $has_guide ) ) :
					$root = drive_assure_dev_root( $id );
					?>
					<div class="da-dev__soon">
						<?php echo drive_assure_dev_icon( 'clock', 20 ); ?>
						<p><?php esc_html_e( 'The reference for this API is coming soon.', 'drive-assure' ); ?></p>
						<?php
						if ( $root ) {
							echo drive_assure_dev_cta( drive_assure_dev_field( 'drive_assure_dev_cta_label', $root ), drive_assure_dev_field( 'drive_assure_dev_cta_url', $root ), 'da-btn da-btn--accent da-btn--sm' );
						}
						?>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( $spec ) : ?>
				<div class="da-op__code">
					<?php
					if ( $servers ) {
						echo drive_assure_api_servers_panel( $servers );
					}
					if ( $groups ) {
						echo drive_assure_api_endpoints_panel( $groups );
					}
					?>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $groups ) : ?>
			<h2 class="da-dev__h2" id="endpoints"><?php esc_html_e( 'Endpoints', 'drive-assure' ); ?></h2>
			<?php foreach ( $groups as $group ) : ?>
				<?php if ( count( $groups ) > 1 || ! empty( $group['tag']['description'] ) ) : ?>
					<div class="da-dev__tag">
						<?php if ( count( $groups ) > 1 ) : ?>
							<h3 class="da-dev__h3"><?php echo esc_html( $group['tag']['name'] ); ?></h3>
						<?php endif; ?>
						<?php echo ! empty( $group['tag']['description'] ) ? drive_assure_api_md( $group['tag']['description'] ) : ''; ?>
					</div>
				<?php endif; ?>
				<?php
				foreach ( $group['ops'] as $op ) {
					echo drive_assure_api_render_operation( $spec, $op, $servers );
				}
				?>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php if ( $schemas ) : ?>
			<section class="da-dev__section" id="models">
				<h2 class="da-dev__h2"><?php esc_html_e( 'Data models', 'drive-assure' ); ?></h2>
				<?php
				foreach ( $schemas as $name => $schema ) {
					echo drive_assure_api_render_model( $spec, (string) $name, (array) $schema );
				}
				?>
			</section>
		<?php endif; ?>

		<?php if ( $errors ) : ?>
			<section class="da-dev__section" id="errors">
				<h2 class="da-dev__h2"><?php esc_html_e( 'Errors', 'drive-assure' ); ?></h2>
				<?php echo $errors; ?>
			</section>
		<?php endif; ?>

		<?php if ( $spec ) : ?>
			<script type="application/json" id="da-openapi-spec"><?php echo drive_assure_api_spec_json( get_post_meta( $id, 'drive_assure_api_spec', true ), JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
		<?php endif; ?>
	</div>
</div>
<?php get_template_part( 'template-parts/developer-footer' ); ?>
</div>
<?php
get_footer();
