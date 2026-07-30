<?php
/**
 * Static HP Case Study Tabs markup (desktop pixel pass).
 * Sample content only — ACF wiring comes in a later step.
 *
 * @package ACF_Solutions
 */

$theme_uri = get_template_directory_uri();
$img       = $theme_uri . '/assets/images';

$tabs = array( 'Zapier', 'Intuit', 'Socure', 'Tipalti', 'Redis' );
?>
<section class="asol" data-asol-block>
	<div class="asol__glow" aria-hidden="true"></div>

	<div class="asol__inner">
		<h2 class="asol__headline">
			<span class="asol__headline-light"><?php esc_html_e( 'Loved. Adopted.', 'acf-solutions' ); ?></span>
			<span class="asol__headline-bold-wrap">
				<span class="asol__headline-bold"><?php esc_html_e( 'Trusted', 'acf-solutions' ); ?></span>
				<img
					class="asol__headline-underline"
					src="<?php echo esc_url( $img . '/trusted-underline.svg' ); ?>"
					alt=""
					width="235"
					height="27"
					decoding="async"
				/>
			</span>
		</h2>

		<div class="asol__body">
			<div class="asol__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Case studies', 'acf-solutions' ); ?>">
				<?php foreach ( $tabs as $index => $label ) : ?>
					<?php
					$is_active = 1 === $index; // Intuit active to match Figma.
					$tab_id    = 'asol-tab-' . $index;
					$panel_id  = 'asol-panel-' . $index;
					?>
					<button
						type="button"
						class="asol__tab<?php echo $is_active ? ' is-active' : ''; ?>"
						id="<?php echo esc_attr( $tab_id ); ?>"
						role="tab"
						aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $panel_id ); ?>"
						data-asol-tab
						data-index="<?php echo esc_attr( (string) $index ); ?>"
					>
						<img
							class="asol__tab-spotlight"
							src="<?php echo esc_url( $img . '/light-teal.svg' ); ?>"
							alt=""
							decoding="async"
							aria-hidden="true"
						/>
						<span class="asol__tab-logo"><?php echo esc_html( $label ); ?></span>
						<span class="asol__tab-line" aria-hidden="true"></span>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="asol__panels">
				<div
					class="asol__panel is-active"
					id="asol-panel-1"
					role="tabpanel"
					aria-labelledby="asol-tab-1"
					data-asol-panel
					data-index="1"
				>
					<div class="asol__card">
						<div class="asol__quote-col">
							<div class="asol__quote-top">
								<img
									class="asol__quote-mark"
									src="<?php echo esc_url( $img . '/quote-mark.svg' ); ?>"
									alt=""
									width="94"
									height="74"
									decoding="async"
								/>
								<blockquote class="asol__quote">
									<?php
									esc_html_e(
										'Every time that we need to make any change, we don’t need to reach out to support. We are independent and we can make those changes Every time that we need to make any change, we don’t need to reach out to support.”',
										'acf-solutions'
									);
									?>
								</blockquote>
							</div>

							<div class="asol__author">
								<span class="asol__author-logo" aria-hidden="true">intuit</span>
								<div class="asol__author-text">
									<p class="asol__author-name">Johnathan Smith Cole</p>
									<p class="asol__author-title">Senior Director, GTM Operations</p>
								</div>
							</div>

							<a class="asol__cta" href="#">
								<span><?php esc_html_e( 'Case Study', 'acf-solutions' ); ?></span>
								<img
									src="<?php echo esc_url( $img . '/icon-arrow.svg' ); ?>"
									alt=""
									width="40"
									height="40"
									decoding="async"
								/>
							</a>
						</div>

						<div class="asol__data">
							<div class="asol__metrics">
								<img
									class="asol__metrics-spotlight"
									src="<?php echo esc_url( $img . '/light-teal.svg' ); ?>"
									alt=""
									decoding="async"
									aria-hidden="true"
								/>

								<div class="asol__feature-cards">
									<div class="asol__feature asol__feature--solutions">
										<div class="asol__feature-label-wrap">
											<p class="asol__feature-label"><?php esc_html_e( 'Solutions used', 'acf-solutions' ); ?></p>
											<span class="asol__feature-line" aria-hidden="true"></span>
										</div>
										<ul class="asol__icons">
											<li class="asol__icon-item">
												<img src="<?php echo esc_url( $img . '/solutions/CPQ.svg' ); ?>" alt="" width="35" height="34" />
												<span>CPQ</span>
											</li>
											<li class="asol__icon-item">
												<img src="<?php echo esc_url( $img . '/solutions/DealRoom.svg' ); ?>" alt="" width="33" height="32" />
												<span>DealRoom</span>
											</li>
										</ul>
									</div>

									<div class="asol__feature asol__feature--crm">
										<div class="asol__feature-label-wrap">
											<p class="asol__feature-label"><?php esc_html_e( 'CRM used', 'acf-solutions' ); ?></p>
											<span class="asol__feature-line" aria-hidden="true"></span>
										</div>
										<div class="asol__icons asol__icons--crm">
											<div class="asol__icon-item">
												<img
													class="asol__crm-logo"
													src="<?php echo esc_url( $img . '/crm/Salesforce.svg' ); ?>"
													alt=""
													width="63"
													height="34"
												/>
												<span>Salesforce</span>
											</div>
										</div>
									</div>
								</div>

								<div class="asol__stats">
									<div class="asol__stat">
										<p class="asol__stat-value">100%</p>
										<p class="asol__stat-label">Adoption without resistance</p>
									</div>
									<div class="asol__stat">
										<p class="asol__stat-value">3 wk</p>
										<p class="asol__stat-label">Implementation time</p>
									</div>
									<div class="asol__stat">
										<p class="asol__stat-value">3 geo</p>
										<p class="asol__stat-label">EMEA, APAC, US</p>
									</div>
								</div>

								<!-- Mobile 2×2 grid tiles (CRM + stats) — hidden on desktop via CSS -->
								<div class="asol__tiles">
									<div class="asol__tile asol__tile--crm">
										<img
											class="asol__crm-logo"
											src="<?php echo esc_url( $img . '/crm/Salesforce.svg' ); ?>"
											alt=""
										/>
										<p class="asol__tile-name">Salesforce</p>
										<p class="asol__tile-label"><?php esc_html_e( 'CRM used', 'acf-solutions' ); ?></p>
									</div>
									<div class="asol__tile">
										<p class="asol__stat-value">100%</p>
										<p class="asol__stat-label">Adoption without resistance</p>
									</div>
									<div class="asol__tile">
										<p class="asol__stat-value">3 wk</p>
										<p class="asol__stat-label">Implementation time</p>
									</div>
									<div class="asol__tile">
										<p class="asol__stat-value">3 geo</p>
										<p class="asol__stat-label">EMEA, APAC, US</p>
									</div>
								</div>
							</div>

							<div class="asol__video">
								<div class="asol__video-media">
									<div class="asol__video-poster" aria-hidden="true"></div>
									<span class="asol__video-badge">dealhub + intuit</span>
									<span class="asol__video-name">Colin Tanner</span>
									<a class="asol__video-play" href="#" aria-label="<?php esc_attr_e( 'Play video', 'acf-solutions' ); ?>">
										<img src="<?php echo esc_url( $img . '/icon-play.svg' ); ?>" alt="" width="56" height="56" />
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
