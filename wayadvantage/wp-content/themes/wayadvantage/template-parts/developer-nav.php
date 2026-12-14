<?php
/**
 * Developer portal sidebar (WB-1412): a search box and the light/dark switch, then every
 * product line and API in the portal's page tree, with the current API expanded into its
 * sections and endpoints. On phones it folds behind a button (theme.js); without
 * JavaScript it simply stays open and the search box is hidden.
 *
 * Args: current (page ID), toc ([ [ id, text, ops? ], ... ] for the current API).
 */
$current = (int) ( $args['current'] ?? 0 );
$toc     = (array) ( $args['toc'] ?? array() );
$root    = wa_dev_root( $current );
?>
<aside class="wa-dev__nav">
	<button type="button" class="wa-dev-nav__toggle" aria-expanded="false" aria-controls="wa-dev-nav" data-wa-dev-nav-toggle>
		<?php echo wa_icon( 'menu', 18 ); ?>
		<span><?php echo esc_html( get_the_title( $current ) ); ?></span>
	</button>
	<nav class="wa-dev-nav" id="wa-dev-nav" aria-label="<?php esc_attr_e( 'Developer documentation', 'wayadvantage' ); ?>" data-wa-dev-nav>
		<div class="wa-dev-nav__tools">
			<label class="wa-dev-nav__search">
				<?php echo wa_icon( 'search', 15 ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search the docs', 'wayadvantage' ); ?></span>
				<input type="search" placeholder="<?php esc_attr_e( 'Find anything', 'wayadvantage' ); ?>" autocomplete="off" data-wa-dev-search>
				<kbd aria-hidden="true">/</kbd>
			</label>
			<button type="button" class="wa-dev-nav__theme" aria-label="<?php esc_attr_e( 'Dark mode', 'wayadvantage' ); ?>" title="<?php esc_attr_e( 'Dark mode', 'wayadvantage' ); ?>" aria-pressed="false" data-wa-dev-theme>
				<span class="wa-dev-nav__moon"><?php echo wa_icon( 'moon', 16 ); ?></span><span class="wa-dev-nav__sun"><?php echo wa_icon( 'sun', 16 ); ?></span>
			</button>
		</div>
		<?php if ( $root ) : ?>
			<a class="wa-dev-nav__home" href="<?php echo esc_url( get_permalink( $root ) ); ?>">
				<?php echo wa_icon( 'layout-grid', 16 ) . esc_html( get_the_title( $root ) ); ?>
			</a>
			<?php foreach ( wa_dev_tree( $root ) as $group ) : ?>
				<div class="wa-dev-nav__group">
					<?php if ( $group['page'] ) : ?>
						<a class="wa-dev-nav__label" href="<?php echo esc_url( get_permalink( $group['page'] ) ); ?>"><?php echo esc_html( get_the_title( $group['page'] ) ); ?></a>
					<?php endif; ?>
					<?php foreach ( $group['sections'] as $section ) : ?>
					<div class="wa-dev-nav__sec">
					<?php if ( '' !== $section['title'] ) : ?>
						<p class="wa-dev-nav__section"><?php echo esc_html( $section['title'] ); ?></p>
					<?php endif; ?>
					<ul>
						<?php foreach ( $section['apis'] as $api ) :
							$is_current = $api->ID === $current;
							?>
							<li class="<?php echo $is_current ? 'is-open' : ''; ?>">
								<?php if ( wa_dev_linkable( $api ) ) : ?>
									<a class="wa-dev-nav__api<?php echo $is_current ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_permalink( $api ) ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $api ) ); ?></a>
								<?php else : ?>
									<?php // Coming-soon APIs are never links - not even to themselves when they are the page open. ?>
									<span class="wa-dev-nav__api<?php echo $is_current ? ' is-active' : ' is-muted'; ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $api ) ); ?><small><?php echo esc_html( wa_dev_statuses()[ wa_dev_status( $api->ID ) ] ); ?></small></span>
								<?php endif; ?>

								<?php if ( $is_current && $toc ) : ?>
									<ul class="wa-dev-nav__toc">
										<?php foreach ( $toc as $item ) : ?>
											<li>
												<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
												<?php if ( ! empty( $item['ops'] ) ) : ?>
													<ul>
														<?php foreach ( $item['ops'] as $op ) : ?>
															<li><a href="#<?php echo esc_attr( $op['id'] ); ?>"><?php echo wa_api_method( $op['method'] ); ?><span><?php echo esc_html( $op['op']['summary'] ?? $op['id'] ); ?></span></a></li>
														<?php endforeach; ?>
													</ul>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
					</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</nav>
</aside>
