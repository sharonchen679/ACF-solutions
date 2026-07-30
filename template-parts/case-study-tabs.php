<?php
/**
 * ACF Solutions Case Study Tabs template.
 *
 * @package ACF_Solutions
 */

$tabs = get_field( 'tabs' );
if ( empty( $tabs ) || ! is_array( $tabs ) ) {
	if ( is_admin() ) {
		echo '<p>' . esc_html__( 'Add at least one tab in the block settings.', 'acf-solutions' ) . '</p>';
	}
	return;
}

$img              = get_template_directory_uri() . '/assets/images';
$solution_options = acf_solutions_solution_options();
$crm_options      = acf_solutions_crm_options();
$block_base       = 'asol-' . ( ! empty( $block['id'] ) ? $block['id'] : wp_unique_id() );
?>
<section class="asol" data-asol-block>
	<div class="asol__glow" aria-hidden="true"></div>
	<div class="asol__inner">
		<h2 class="asol__headline">
			<span class="asol__headline-light"><?php esc_html_e( 'Loved. Adopted.', 'acf-solutions' ); ?></span>
			<span class="asol__headline-bold-wrap">
				<span class="asol__headline-bold"><?php esc_html_e( 'Trusted', 'acf-solutions' ); ?></span>
				<img class="asol__headline-underline" src="<?php echo esc_url( $img . '/trusted-underline.svg' ); ?>" alt="" width="235" height="27" decoding="async" />
			</span>
		</h2>

		<div class="asol__body">
			<div class="asol__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Case studies', 'acf-solutions' ); ?>">
				<?php foreach ( $tabs as $index => $tab ) : ?>
					<?php
					$tab_label = $tab['tab_label'] ?? sprintf( __( 'Tab %d', 'acf-solutions' ), $index + 1 );
					$tab_id    = $block_base . '-tab-' . $index;
					$panel_id  = $block_base . '-panel-' . $index;
					$is_active = 0 === $index;
					?>
					<button type="button" class="asol__tab<?php echo $is_active ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $tab_id ); ?>" role="tab" aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $panel_id ); ?>" data-asol-tab data-index="<?php echo esc_attr( (string) $index ); ?>">
						<img class="asol__tab-spotlight" src="<?php echo esc_url( $img . '/light-teal.svg' ); ?>" alt="" decoding="async" aria-hidden="true" />
						<?php echo acf_solutions_image_html( $tab['tab_logo'] ?? null, 'medium', 'asol__tab-logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( empty( $tab['tab_logo'] ) ) : ?><span class="asol__tab-logo"><?php echo esc_html( $tab_label ); ?></span><?php endif; ?>
						<span class="asol__tab-line" aria-hidden="true"></span>
						<span class="screen-reader-text"><?php echo esc_html( $tab_label ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="asol__panels">
				<?php foreach ( $tabs as $index => $tab ) : ?>
					<?php
					$tab_id             = $block_base . '-tab-' . $index;
					$panel_id           = $block_base . '-panel-' . $index;
					$is_active          = 0 === $index;
					$selected_solutions = $tab['solution_keys'] ?? array();
					$crm_key            = $tab['crm_key'] ?? 'salesforce';
					$crm_custom_logo    = $tab['crm_custom_logo'] ?? null;
					$crm_title          = '';
					$crm_logo_path      = '';
					if ( 'custom' === $crm_key ) {
						$crm_title = $tab['crm_custom_title'] ?? '';
					} elseif ( isset( $crm_options[ $crm_key ] ) ) {
						$crm_title     = $crm_options[ $crm_key ]['title'];
						$crm_logo_path = acf_solutions_asset_url( $crm_options[ $crm_key ]['logo'] );
					}
					$stats = ! empty( $tab['stats'] ) && is_array( $tab['stats'] ) ? $tab['stats'] : array();
					?>
					<div class="asol__panel<?php echo $is_active ? ' is-active' : ''; ?>" id="<?php echo esc_attr( $panel_id ); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr( $tab_id ); ?>" data-asol-panel data-index="<?php echo esc_attr( (string) $index ); ?>" <?php echo $is_active ? '' : ' hidden'; ?>>
						<div class="asol__card">
							<div class="asol__quote-col">
								<div class="asol__quote-top">
									<img class="asol__quote-mark" src="<?php echo esc_url( $img . '/quote-mark.svg' ); ?>" alt="" width="94" height="74" decoding="async" />
									<?php if ( ! empty( $tab['quote_text'] ) ) : ?><blockquote class="asol__quote"><?php echo nl2br( esc_html( $tab['quote_text'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></blockquote><?php endif; ?>
								</div>
								<div class="asol__author">
									<?php echo acf_solutions_image_html( $tab['tab_logo'] ?? null, 'medium', 'asol__author-logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<div class="asol__author-text">
										<?php if ( ! empty( $tab['author_name'] ) ) : ?><p class="asol__author-name"><?php echo esc_html( $tab['author_name'] ); ?></p><?php endif; ?>
										<?php if ( ! empty( $tab['author_title'] ) ) : ?><p class="asol__author-title"><?php echo esc_html( $tab['author_title'] ); ?></p><?php endif; ?>
									</div>
								</div>
								<a class="asol__cta" href="<?php echo esc_url( ! empty( $tab['case_study_url'] ) ? $tab['case_study_url'] : '#' ); ?>" <?php echo empty( $tab['case_study_url'] ) ? ' aria-disabled="true"' : ''; ?>><span><?php esc_html_e( 'Case Study', 'acf-solutions' ); ?></span><img src="<?php echo esc_url( $img . '/icon-arrow.svg' ); ?>" alt="" width="40" height="40" decoding="async" /></a>
							</div>

							<div class="asol__data">
								<div class="asol__metrics">
									<img class="asol__metrics-spotlight" src="<?php echo esc_url( $img . '/light-teal.svg' ); ?>" alt="" decoding="async" aria-hidden="true" />
									<div class="asol__feature-cards">
										<?php if ( ! empty( $selected_solutions ) ) : ?>
											<div class="asol__feature asol__feature--solutions">
												<div class="asol__feature-label-wrap"><p class="asol__feature-label"><?php esc_html_e( 'Solutions used', 'acf-solutions' ); ?></p><span class="asol__feature-line" aria-hidden="true"></span></div>
												<ul class="asol__icons">
													<?php foreach ( $selected_solutions as $solution_key ) : ?>
														<?php if ( isset( $solution_options[ $solution_key ] ) ) : ?>
															<li class="asol__icon-item"><img src="<?php echo esc_url( acf_solutions_asset_url( $solution_options[ $solution_key ]['icon'] ) ); ?>" alt="" width="35" height="34" /><span><?php echo esc_html( $solution_options[ $solution_key ]['title'] ); ?></span></li>
														<?php endif; ?>
													<?php endforeach; ?>
												</ul>
											</div>
										<?php endif; ?>
										<?php if ( ! empty( $crm_title ) || ! empty( $crm_logo_path ) || ! empty( $crm_custom_logo ) ) : ?>
											<div class="asol__feature asol__feature--crm">
												<div class="asol__feature-label-wrap"><p class="asol__feature-label"><?php esc_html_e( 'CRM used', 'acf-solutions' ); ?></p><span class="asol__feature-line" aria-hidden="true"></span></div>
												<div class="asol__icons asol__icons--crm"><div class="asol__icon-item">
													<?php if ( 'custom' === $crm_key ) : ?><?php echo acf_solutions_image_html( $crm_custom_logo, 'medium', 'asol__crm-logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php elseif ( ! empty( $crm_logo_path ) ) : ?><img class="asol__crm-logo" src="<?php echo esc_url( $crm_logo_path ); ?>" alt="" /><?php endif; ?>
													<?php if ( ! empty( $crm_title ) ) : ?><span><?php echo esc_html( $crm_title ); ?></span><?php endif; ?>
												</div></div>
											</div>
										<?php endif; ?>
									</div>
									<div class="asol__stats">
										<?php foreach ( $stats as $stat ) : ?>
											<div class="asol__stat"><?php if ( ! empty( $stat['value'] ) ) : ?><p class="asol__stat-value"><?php echo esc_html( $stat['value'] ); ?></p><?php endif; ?><?php if ( ! empty( $stat['title'] ) ) : ?><p class="asol__stat-label"><?php echo esc_html( $stat['title'] ); ?></p><?php endif; ?></div>
										<?php endforeach; ?>
									</div>
									<div class="asol__tiles">
										<div class="asol__tile asol__tile--crm">
											<?php if ( 'custom' === $crm_key ) : ?><?php echo acf_solutions_image_html( $crm_custom_logo, 'medium', 'asol__crm-logo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php elseif ( ! empty( $crm_logo_path ) ) : ?><img class="asol__crm-logo" src="<?php echo esc_url( $crm_logo_path ); ?>" alt="" /><?php endif; ?>
											<?php if ( ! empty( $crm_title ) ) : ?><p class="asol__tile-name"><?php echo esc_html( $crm_title ); ?></p><?php endif; ?>
											<p class="asol__tile-label"><?php esc_html_e( 'CRM used', 'acf-solutions' ); ?></p>
										</div>
										<?php foreach ( $stats as $stat ) : ?>
											<div class="asol__tile"><?php if ( ! empty( $stat['value'] ) ) : ?><p class="asol__stat-value"><?php echo esc_html( $stat['value'] ); ?></p><?php endif; ?><?php if ( ! empty( $stat['title'] ) ) : ?><p class="asol__stat-label"><?php echo esc_html( $stat['title'] ); ?></p><?php endif; ?></div>
										<?php endforeach; ?>
									</div>
								</div>
								<div class="asol__video">
									<div class="asol__video-media">
										<?php if ( ! empty( $tab['video_poster']['ID'] ) ) : ?><?php echo wp_get_attachment_image( (int) $tab['video_poster']['ID'], 'large', false, array( 'class' => 'asol__video-poster' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php else : ?><div class="asol__video-poster" aria-hidden="true"></div><?php endif; ?>
										<?php if ( ! empty( $tab['video_badge'] ) ) : ?><span class="asol__video-badge"><?php echo esc_html( $tab['video_badge'] ); ?></span><?php endif; ?>
										<?php if ( ! empty( $tab['video_name'] ) ) : ?><span class="asol__video-name"><?php echo esc_html( $tab['video_name'] ); ?></span><?php endif; ?>
										<?php if ( ! empty( $tab['video_url'] ) ) : ?><a class="asol__video-play" href="<?php echo esc_url( $tab['video_url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Play video', 'acf-solutions' ); ?>"><img src="<?php echo esc_url( $img . '/icon-play.svg' ); ?>" alt="" width="56" height="56" /></a><?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
