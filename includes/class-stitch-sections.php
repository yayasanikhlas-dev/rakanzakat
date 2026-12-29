<?php
/**
 * Stitch landing sections (screenshot blocks) for Elementor widgets.
 *
 * @package RakanZakat
 */

defined( 'ABSPATH' ) || exit;

class RakanZakat_Stitch_Sections {

	public static function href( $control, $fallback = '#' ) {
		if ( is_array( $control ) && ! empty( $control['url'] ) ) {
			return $control['url'];
		}
		if ( is_string( $control ) && '' !== $control ) {
			return $control;
		}
		return $fallback;
	}

	public static function icon( $name ) {
		$icons = array(
			'help'     => '<path d="M11 18h2v-2h-2v2zm1-16C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-2.21 0-4 1.79-4 4h2c0-1.1.9-2 2-2s2 .9 2 2c0 2-3 1.75-3 5h2c0-2.25 3-2.5 3-5 0-2.21-1.79-4-4-4z"/>',
			'calc'     => '<path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 7h2v2H7V7zm4 0h2v2h-2V7zm4 0h2v2h-2V7zM7 11h2v2H7v-2zm4 0h2v2h-2v-2zm4 0h2v6h-2v-6zM7 15h2v2H7v-2zm4 0h2v2h-2v-2z"/>',
			'shield'   => '<path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>',
			'work'     => '<path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/>',
			'shop'     => '<path d="M21.9 8.89l-1.05-4.37c-.22-.9-1-1.52-1.91-1.52H5.05c-.9 0-1.69.63-1.9 1.52L2.1 8.89c-.24 1.02-.02 2.06.62 2.88.08.11.19.19.28.29V19c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2v-6.94c.09-.09.2-.18.28-.28.64-.82.87-1.87.62-2.89zM13 5h1.96l.54 4.52c.07.62-.48 1.14-1.1 1.14-.56 0-1.04-.42-1.1-.97L13 5zm-4.5 0H10l-.3 4.69c-.07.55-.55.97-1.1.97-.62 0-1.17-.52-1.1-1.14L8.5 5zM4.22 9.47l.95-3.97h1.61l-.54 4.52c-.07.64.43 1.22 1.07 1.22.04 0 .08 0 .12-.01-1.02-.19-1.81-1.05-1.91-2.1L4.22 9.47zM20 19H4v-6.03c.08.01.16.03.24.03.87 0 1.66-.43 2.14-1.1.5.67 1.3 1.1 2.19 1.1.89 0 1.69-.43 2.19-1.1.5.67 1.3 1.1 2.19 1.1.89 0 1.69-.43 2.19-1.1.48.67 1.27 1.1 2.14 1.1.08 0 .16-.02.24-.03V19zm-.47-9.53c-.1 1.05-.89 1.91-1.91 2.1.04.01.08.01.12.01.64 0 1.14-.58 1.07-1.22L17.22 5.5h1.61l.7 3.97z"/>',
			'savings'  => '<path d="M19.83 7.5l-2.27-2.27c.07-.42.18-.81.32-1.15.48-1.19.19-2.61-.81-3.61-1.03-1.03-2.38-1.31-3.56-.8-.29.12-.57.27-.82.46-.24-.18-.51-.33-.8-.46-1.17-.51-2.53-.22-3.56.81-1.01 1-1.3 2.42-.81 3.61.14.34.25.73.32 1.15L4.17 7.5C3.47 8.2 3 9.16 3 10.28V17c0 1.1.9 2 2 2h1v1c0 .55.45 1 1 1s1-.45 1-1v-1h8v1c0 .55.45 1 1 1s1-.45 1-1v-1h1c1.1 0 2-.9 2-2v-6.72c0-1.12-.47-2.08-1.17-2.78zM12 4c.74 0 1.17.64 1.33 1.18.12.41.17.86.17 1.32H10.5c0-.46.05-.91.17-1.32C10.83 4.64 11.26 4 12 4zm7 13H5v-6.72c0-.48.2-.92.52-1.28L7.77 6.75h8.46l2.25 2.25c.32.36.52.8.52 1.28V17z"/><circle cx="8.5" cy="12.5" r="1.5"/><path d="M14.5 11h-2v2h2v2h2v-2h2v-2h-2v-2h-2v2z"/>',
			'diamond'  => '<path d="M19 3H5L2 9l10 12L22 9l-3-6zM9.62 8l1.5-3h1.76l1.5 3H9.62zM11 10v6.68L5.44 10H11zm2 0h5.56L13 16.68V10zM5.26 8l1.5-3h1.7L6.96 8H5.26zm9.28-3h1.7l1.5 3h-1.7l-1.5-3z"/>',
			'wallet'   => '<path d="M21 7.28V5c0-1.1-.9-2-2-2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-2.28c.59-.35 1-.98 1-1.72V9c0-.74-.41-1.38-1-1.72zM20 9v6h-7V9h7zM5 19V5h14v2h-6c-1.1 0-2 .9-2 2v6c0 1.1.9 2 2 2h6v2H5z"/><circle cx="16" cy="12" r="1.5"/>',
			'trend'    => '<path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>',
			'update'   => '<path d="M21 10.12h-6.78l2.74-2.82c-2.73-2.7-7.15-2.8-9.88-.1-2.73 2.71-2.73 7.08 0 9.79s7.15 2.71 9.88 0C18.32 15.65 19 14.08 19 12.1h2c0 1.98-.88 4.55-2.64 6.29-3.51 3.48-9.21 3.48-12.72 0-3.5-3.47-3.53-9.11-.02-12.58s9.14-3.47 12.65 0L21 3v7.12zM12.5 8v4.25l3.5 2.08-.72 1.21L11 13V8h1.5z"/>',
			'layers'   => '<path d="M11.99 18.54l-7.37-5.73L3 14.07l9 7 9-7-1.63-1.27-7.38 5.74zM12 16l7.36-5.73L21 9l-9-7-9 7 1.63 1.27L12 16z"/>',
			'arrow'    => '<path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/>',
			'percent'  => '<path d="M7.5 4C5.57 4 4 5.57 4 7.5S5.57 11 7.5 11 11 9.43 11 7.5 9.43 4 7.5 4zM19 4l-9.5 16H7L16.5 4H19zM16.5 13c-1.93 0-3.5 1.57-3.5 3.5s1.57 3.5 3.5 3.5 3.5-1.57 3.5-3.5-1.57-3.5-3.5-3.5z"/>',
			'lock'     => '<path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>',
			'verified' => '<path d="M23 12l-2.44-2.79.34-3.69-3.61-.82-1.89-3.2L12 2.96 8.6 1.5 6.71 4.69 3.1 5.5l.34 3.7L1 12l2.44 2.79-.34 3.7 3.61.82L8.6 22.5l3.4-1.47 3.4 1.46 1.89-3.19 3.61-.82-.34-3.69L23 12zm-12.91 4.72l-3.8-3.81 1.48-1.48 2.32 2.33 5.85-5.87 1.48 1.48-7.33 7.35z"/>',
			'mail'     => '<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>',
			'check'    => '<path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>',
		);
		$path = isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['help'];
		return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $path . '</svg>';
	}

	public static function kicker( $text ) {
		if ( '' === (string) $text ) {
			return '';
		}
		return '<p class="rzs-kicker"><i></i>' . esc_html( $text ) . '</p>';
	}

	public static function guide( $args ) {
		$cards = isset( $args['cards'] ) && is_array( $args['cards'] ) ? $args['cards'] : array();
		ob_start();
		?>
		<section class="rzs rzs-guide">
			<div class="rzs-inner">
				<div class="rzs-head">
					<?php echo self::kicker( $args['eyebrow'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( ! empty( $args['title'] ) ) : ?>
						<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead'] ) ) : ?>
						<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="rzs-cards-3">
					<?php foreach ( $cards as $card ) : ?>
						<article class="rzs-card">
							<div>
								<div class="rzs-icon"><?php echo self::icon( $card['icon'] ?? 'help' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
								<h3><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $card['text'] ?? '' ); ?></p>
							</div>
							<a class="rzs-link" href="<?php echo esc_url( self::href( $card['link'] ?? '#', '#' ) ); ?>">
								<?php echo esc_html( $card['link_text'] ?? '' ); ?>
								<?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function categories( $args ) {
		$cards = isset( $args['cards'] ) && is_array( $args['cards'] ) ? $args['cards'] : array();
		$style = isset( $args['card_style'] ) && 'style2' === $args['card_style'] ? 'style2' : 'style1';
		ob_start();
		?>
		<section class="rzs rzs-cats<?php echo 'style2' === $style ? ' rzs-cats--s2' : ''; ?>" id="kategori-zakat">
			<div class="rzs-inner">
				<div class="rzs-head rzs-head--split">
					<div>
						<?php echo self::kicker( $args['eyebrow'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( ! empty( $args['title'] ) ) : ?>
							<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $args['lead'] ) ) : ?>
							<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $args['badge'] ) ) : ?>
						<span class="rzs-chip"><?php echo self::icon( 'percent' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $args['badge'] ); ?></span>
					<?php endif; ?>
				</div>
				<div class="rzs-cards-4">
					<?php foreach ( $cards as $card ) : ?>
						<?php
						$guide = $card['guide_text'] ?? '';
						if ( 'style2' === $style && ( '' === $guide || 'Lihat Panduan' === $guide ) ) {
							$guide = 'Cara Kira';
						}
						if ( '' === $guide ) {
							$guide = 'Lihat Panduan';
						}
						$full = trim( (string) ( $card['full'] ?? '' ) );
						if ( '' === $full ) {
							$full = (string) ( $card['text'] ?? '' );
						}
						?>
						<article class="rzs-card rzs-cat<?php echo 'style2' === $style ? ' rzs-cat--s2' : ''; ?>"<?php echo 'style2' === $style ? ' tabindex="0"' : ''; ?>>
							<div>
								<div class="rzs-icon"><?php echo self::icon( $card['icon'] ?? 'work' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
								<h3><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
								<?php if ( 'style2' === $style ) : ?>
									<p class="rzs-cat__brief"><?php echo esc_html( $card['text'] ?? '' ); ?></p>
									<p class="rzs-cat__full"><?php echo esc_html( $full ); ?></p>
								<?php else : ?>
									<p><?php echo esc_html( $card['text'] ?? '' ); ?></p>
								<?php endif; ?>
							</div>
							<div class="rzs-cat__foot">
								<a href="<?php echo esc_url( self::href( $card['guide_link'] ?? '#langkah-bayar', '#langkah-bayar' ) ); ?>"><?php echo esc_html( $guide ); ?></a>
								<a class="rzs-btn rzs-btn--sm" href="<?php echo esc_url( self::href( $card['pay_link'] ?? '#bayar', '#bayar' ) ); ?>" data-rz-zakat="<?php echo esc_attr( $card['zakat_key'] ?? '' ); ?>">
									<?php echo esc_html( $card['pay_text'] ?? 'Bayar Sekarang' ); ?>
								</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function steps( $args ) {
		$cards = isset( $args['cards'] ) && is_array( $args['cards'] ) ? $args['cards'] : array();
		ob_start();
		?>
		<section class="rzs rzs-steps" id="langkah-bayar">
			<div class="rzs-inner rzs-steps-wrap">
				<div class="rzs-head">
					<?php echo self::kicker( $args['eyebrow'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( ! empty( $args['title'] ) ) : ?>
						<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead'] ) ) : ?>
						<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
					<?php endif; ?>
				</div>
				<div class="rzs-cards-3">
					<?php
					$i = 0;
					foreach ( $cards as $card ) :
						++$i;
						?>
						<article class="rzs-card">
							<div class="rzs-step-num<?php echo 2 === $i ? ' is-accent' : ''; ?>"><?php echo esc_html( $card['number'] ?? (string) $i ); ?></div>
							<h3><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
							<p><?php echo esc_html( $card['text'] ?? '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
				<?php if ( ! empty( $args['btn_text'] ) ) : ?>
					<a class="rzs-btn" href="<?php echo esc_url( self::href( $args['btn_url'] ?? '#bayar', '#bayar' ) ); ?>">
						<?php echo esc_html( $args['btn_text'] ); ?>
						<?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function official( $args ) {
		ob_start();
		?>
		<section class="rzs rzs-official" id="saluran-rasmi">
			<div class="rzs-inner rzs-official-grid">
				<div>
					<?php if ( ! empty( $args['badge'] ) ) : ?>
						<div class="rzs-badge"><?php echo self::icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $args['badge'] ); ?></div>
					<?php endif; ?>
					<?php if ( ! empty( $args['title'] ) ) : ?>
						<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead'] ) ) : ?>
						<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead_2'] ) ) : ?>
						<p class="rzs-lead" style="margin-top:12px"><?php echo esc_html( $args['lead_2'] ); ?></p>
					<?php endif; ?>
					<p style="margin-top:20px">
						<?php if ( ! empty( $args['link_1_text'] ) ) : ?>
							<a class="rzs-link" href="<?php echo esc_url( self::href( $args['link_1_url'] ?? '#faq-section', '#faq-section' ) ); ?>"><?php echo esc_html( $args['link_1_text'] ); ?> <?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $args['link_2_text'] ) ) : ?>
							<a class="rzs-link" style="margin-left:24px" href="<?php echo esc_url( self::href( $args['link_2_url'] ?? '#faq-section', '#faq-section' ) ); ?>"><?php echo esc_html( $args['link_2_text'] ); ?> <?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endif; ?>
					</p>
				</div>
				<div class="rzs-cred">
					<div class="rzs-cred__top">
						<div style="display:flex;gap:12px;align-items:center">
							<div class="rzs-cred__icon"><?php echo self::icon( 'verified' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<div>
								<h3 style="margin:0;font-size:18px"><?php echo esc_html( $args['card_title'] ?? '' ); ?></h3>
								<p style="margin:2px 0 0;font-size:12px;color:#475569"><?php echo esc_html( $args['card_sub'] ?? '' ); ?></p>
							</div>
						</div>
						<span class="rzs-cred__code"><?php echo esc_html( $args['card_code'] ?? '' ); ?></span>
					</div>
					<dl>
						<div class="rzs-row"><dt><?php echo esc_html( $args['row1_label'] ?? '' ); ?></dt><dd><?php echo esc_html( $args['row1_value'] ?? '' ); ?></dd></div>
						<div class="rzs-row"><dt><?php echo esc_html( $args['row2_label'] ?? '' ); ?></dt><dd style="color:#0b5eda"><?php echo esc_html( $args['row2_value'] ?? '' ); ?></dd></div>
						<div class="rzs-row"><dt><?php echo esc_html( $args['row3_label'] ?? '' ); ?></dt><dd><?php echo esc_html( $args['row3_value'] ?? '' ); ?></dd></div>
						<div class="rzs-row"><dt><?php echo esc_html( $args['row4_label'] ?? '' ); ?></dt><dd style="color:#0b5eda"><?php echo esc_html( $args['row4_value'] ?? '' ); ?></dd></div>
						<div class="rzs-row" style="border:0;display:block">
							<dt><?php echo esc_html( $args['tax_label'] ?? '' ); ?></dt>
							<dd class="rzs-tax"><?php echo esc_html( $args['tax_value'] ?? '' ); ?></dd>
						</div>
					</dl>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function impact_term( $raw ) {
		$raw = trim( (string) $raw );
		if ( '' === $raw ) {
			$raw = 'impak';
		}
		$slug = sanitize_title( $raw );
		foreach ( array( 'post_tag', 'category' ) as $tax ) {
			$term = get_term_by( 'slug', $slug, $tax );
			if ( ! $term || is_wp_error( $term ) ) {
				$term = get_term_by( 'name', $raw, $tax );
			}
			if ( $term && ! is_wp_error( $term ) ) {
				return $term;
			}
		}
		return null;
	}

	public static function impact_post_types() {
		$skip  = array( 'attachment', 'page', 'elementor_library', 'e-floating-buttons', 'e-landing-page' );
		$types = array( 'post' );
		foreach ( get_post_types( array( 'public' => true ), 'names' ) as $type ) {
			if ( in_array( $type, $skip, true ) ) {
				continue;
			}
			if ( is_object_in_taxonomy( $type, 'post_tag' ) || is_object_in_taxonomy( $type, 'category' ) ) {
				$types[] = $type;
			}
		}
		return array_values( array_unique( $types ) );
	}

	public static function impact_cards_from_posts( $args ) {
		$raw = trim( (string) ( $args['post_tag'] ?? 'impak' ) );
		if ( '' === $raw ) {
			$raw = 'impak';
		}
		$term  = self::impact_term( $raw );
		$count = max( 1, min( 12, (int) ( $args['posts_count'] ?? 3 ) ) );
		$slug  = sanitize_title( $raw );

		$query_args = array(
			'post_type'           => self::impact_post_types(),
			'post_status'         => 'publish',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		if ( $term ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => $term->taxonomy,
					'field'    => 'term_id',
					'terms'    => (int) $term->term_id,
				),
			);
		} else {
			$query_args['tax_query'] = array(
				'relation' => 'OR',
				array(
					'taxonomy' => 'post_tag',
					'field'    => 'slug',
					'terms'    => $slug,
				),
				array(
					'taxonomy' => 'category',
					'field'    => 'slug',
					'terms'    => $slug,
				),
			);
		}
		if ( function_exists( 'pll_languages_list' ) ) {
			$query_args['lang'] = '';
		}

		$query = new WP_Query( $query_args );
		if ( empty( $query->posts ) ) {
			$query_args['suppress_filters'] = true;
			$query                          = new WP_Query( $query_args );
		}

		$cards = array();
		foreach ( $query->posts as $post ) {
			$overlay = '';
			$tags    = get_the_tags( $post->ID );
			if ( $tags ) {
				foreach ( $tags as $tag ) {
					if ( $term && 'post_tag' === $term->taxonomy && (int) $tag->term_id === (int) $term->term_id ) {
						continue;
					}
					$overlay = $tag->name;
					break;
				}
				if ( '' === $overlay ) {
					$overlay = $tags[0]->name;
				}
			}
			$cats  = get_the_category( $post->ID );
			$badge = '';
			if ( $cats ) {
				foreach ( $cats as $cat ) {
					if ( $term && 'category' === $term->taxonomy && (int) $cat->term_id === (int) $term->term_id ) {
						continue;
					}
					$badge = $cat->name;
					break;
				}
				if ( '' === $badge ) {
					$badge = $cats[0]->name;
				}
			}
			$excerpt = $post->post_excerpt ? $post->post_excerpt : wp_strip_all_tags( $post->post_content );
			$thumb   = get_the_post_thumbnail_url( $post, 'large' );
			$cards[] = array(
				'image' => array( 'url' => $thumb ? $thumb : '' ),
				'tag'   => $overlay,
				'title' => get_the_title( $post ),
				'text'  => wp_trim_words( $excerpt, 28, '…' ),
				'meta'  => get_the_date( '', $post ),
				'badge' => $badge,
				'url'   => get_permalink( $post ),
			);
		}
		wp_reset_postdata();
		return $cards;
	}

	public static function impact( $args ) {
		$source = ( isset( $args['source'] ) && 'manual' === $args['source'] ) ? 'manual' : 'posts';
		$tag_in = trim( (string) ( $args['post_tag'] ?? 'impak' ) );
		if ( '' === $tag_in ) {
			$tag_in = 'impak';
		}
		if ( 'manual' === $source ) {
			$cards = isset( $args['cards'] ) && is_array( $args['cards'] ) ? $args['cards'] : array();
		} else {
			$cards = self::impact_cards_from_posts( $args );
			$term  = self::impact_term( $tag_in );
			$href  = self::href( $args['link_url'] ?? '', '' );
			if ( '' === $href && $term ) {
				$link = get_term_link( $term );
				if ( ! is_wp_error( $link ) ) {
					$args['link_url'] = array( 'url' => $link );
				}
			}
		}
		ob_start();
		?>
		<section class="rzs rzs-impact">
			<div class="rzs-inner">
				<div class="rzs-head rzs-head--split">
					<div>
						<?php echo self::kicker( $args['eyebrow'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( ! empty( $args['title'] ) ) : ?>
							<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
						<?php endif; ?>
						<?php if ( ! empty( $args['lead'] ) ) : ?>
							<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $args['link_text'] ) ) : ?>
						<a class="rzs-link" href="<?php echo esc_url( self::href( $args['link_url'] ?? '', '#' ) ); ?>">
							<?php echo esc_html( $args['link_text'] ); ?>
							<?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					<?php endif; ?>
				</div>
				<div class="rzs-cards-impact">
					<?php if ( empty( $cards ) && 'manual' !== $source ) : ?>
						<p class="rzs-impact__empty">Tiada post published dengan tag atau kategori <strong><?php echo esc_html( $tag_in ); ?></strong>. Edit post blog, letak tag/kategori tu, pastikan status Publish.</p>
					<?php endif; ?>
					<?php foreach ( $cards as $card ) : ?>
						<article class="rzs-impact-card">
							<?php
							$card_url = self::href( $card['url'] ?? '', '' );
							$open     = $card_url ? '<a class="rzs-impact-card__link" href="' . esc_url( $card_url ) . '">' : '';
							$close    = $card_url ? '</a>' : '';
							echo $open; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
							<div class="rzs-impact-card__media">
								<?php if ( ! empty( $card['image']['url'] ) ) : ?>
									<img src="<?php echo esc_url( $card['image']['url'] ); ?>" alt="<?php echo esc_attr( $card['title'] ?? '' ); ?>">
								<?php endif; ?>
								<?php if ( ! empty( $card['tag'] ) ) : ?>
									<span class="rzs-impact-card__tag"><?php echo esc_html( $card['tag'] ); ?></span>
								<?php endif; ?>
							</div>
							<div class="rzs-impact-card__body">
								<h3><?php echo esc_html( $card['title'] ?? '' ); ?></h3>
								<p><?php echo esc_html( $card['text'] ?? '' ); ?></p>
								<div class="rzs-impact-card__meta">
									<span><?php echo esc_html( $card['meta'] ?? '' ); ?></span>
									<?php if ( ! empty( $card['badge'] ) ) : ?>
										<span class="rzs-tag-dark"><?php echo esc_html( $card['badge'] ); ?></span>
									<?php endif; ?>
								</div>
							</div>
							<?php echo $close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function faq( $args ) {
		$items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();
		ob_start();
		?>
		<section class="rzs rzs-faq" id="faq-section">
			<div class="rzs-inner rzs-faq-wrap">
				<div class="rzs-head">
					<?php echo self::kicker( $args['eyebrow'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( ! empty( $args['title'] ) ) : ?>
						<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead'] ) ) : ?>
						<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php foreach ( $items as $i => $item ) : ?>
					<details class="rzs-acc"<?php echo 0 === (int) $i ? ' open' : ''; ?>>
						<summary><?php echo esc_html( $item['q'] ?? '' ); ?></summary>
						<p><?php echo esc_html( $item['a'] ?? '' ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function calc_trim_num( $n ) {
		return rtrim( rtrim( number_format( (float) $n, 2, '.', '' ), '0' ), '.' );
	}

	public static function calc_type_cfg( $item, $catalog = array() ) {
		if ( ! is_array( $item ) ) {
			$item = array();
		}
		if ( ! $catalog ) {
			$catalog = RakanZakat_Settings::zakat_types();
		}
		$key = isset( $item['zakat_key'] ) ? (string) $item['zakat_key'] : 'pendapatan';
		if ( 'lain' === $key ) {
			$key = 'lain-lain';
		}
		$modes = array( 'income', 'amount', 'head', 'flat', 'gold' );
		$mode  = isset( $item['mode'] ) ? (string) $item['mode'] : '';
		if ( 'emas' === $key ) {
			$mode = 'gold';
		} elseif ( ! in_array( $mode, $modes, true ) ) {
			if ( 'pendapatan' === $key ) {
				$mode = 'income';
			} elseif ( 'fitrah' === $key ) {
				$mode = 'head';
			} elseif ( in_array( $key, array( 'qada', 'lain-lain' ), true ) ) {
				$mode = 'flat';
			} else {
				$mode = 'amount';
			}
		}
		$label = trim( (string) ( $item['label'] ?? '' ) );
		if ( '' === $label ) {
			$label = isset( $catalog[ $key ] ) ? (string) $catalog[ $key ] : $key;
		}
		$amount_label = trim( (string) ( $item['amount_label'] ?? '' ) );
		if ( '' === $amount_label ) {
			if ( 'head' === $mode ) {
				$amount_label = 'Bilangan individu';
			} elseif ( 'flat' === $mode ) {
				$amount_label = 'Amaun (RM)';
			} else {
				$amount_label = 'Nilai / Amaun (RM)';
			}
		}
		$period = array_key_exists( 'period', $item ) ? (string) $item['period'] : '/ setahun';
		$hint   = trim( (string) ( $item['hint'] ?? '' ) );
		return array(
			'key'           => $key,
			'label'         => $label,
			'mode'          => $mode,
			'rate'          => (float) ( $item['rate'] ?? ( 'head' === $mode ? 7 : ( 'pertanian' === $key ? 5 : 2.5 ) ) ),
			'nisab_year'    => (float) ( $item['nisab_year'] ?? 24198 ),
			'nisab_month'   => (float) ( $item['nisab_month'] ?? 2016.5 ),
			'skip_nisab'    => 'yes' === ( $item['skip_nisab'] ?? '' ),
			'field_a_label' => (string) ( $item['field_a_label'] ?? 'Gaji Bulanan (RM)' ),
			'field_b_label' => (string) ( $item['field_b_label'] ?? 'Tolakan Had Kifayah (RM)' ),
			'field_a_value' => (float) ( $item['field_a_value'] ?? 5000 ),
			'field_b_value' => (float) ( $item['field_b_value'] ?? 2500 ),
			'amount_label'      => $amount_label,
			'amount_value'      => (float) ( $item['amount_value'] ?? ( 'head' === $mode ? 1 : 0 ) ),
			'period'            => $period,
			'hint'              => $hint,
			'gold_nisab_grams'  => (float) ( $item['gold_nisab_grams'] ?? 85 ),
		);
	}

	public static function default_gold_prices() {
		return array(
			array(
				'karat'  => '24 K',
				'purity' => '999',
				'price'  => 678.67,
			),
			array(
				'karat'  => '23 K',
				'purity' => '950',
				'price'  => 644.74,
			),
			array(
				'karat'  => '22 K',
				'purity' => '916',
				'price'  => 621.66,
			),
			array(
				'karat'  => '21 K',
				'purity' => '875',
				'price'  => 593.84,
			),
			array(
				'karat'  => '20 K',
				'purity' => '835',
				'price'  => 566.69,
			),
			array(
				'karat'  => '18 K',
				'purity' => '750',
				'price'  => 509.00,
			),
		);
	}

	public static function gold_prices_from_args( $args ) {
		$rows = isset( $args['gold_prices'] ) && is_array( $args['gold_prices'] ) ? $args['gold_prices'] : array();
		$out  = array();
		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$karat = trim( (string) ( $row['karat'] ?? '' ) );
			if ( '' === $karat ) {
				continue;
			}
			$out[] = array(
				'karat'  => $karat,
				'purity' => trim( (string) ( $row['purity'] ?? '' ) ),
				'price'  => round( (float) ( $row['price'] ?? 0 ), 2 ),
			);
		}
		return $out ? $out : self::default_gold_prices();
	}

	public static function calc_rate_chip( $cfg ) {
		$rate = self::calc_trim_num( $cfg['rate'] ?? 0 );
		if ( 'head' === ( $cfg['mode'] ?? '' ) ) {
			return 'Kadar RM' . $rate . '/orang';
		}
		if ( 'flat' === ( $cfg['mode'] ?? '' ) ) {
			return 'Amaun terus';
		}
		return 'Kadar ' . $rate . '%';
	}

	public static function calc_result_title( $cfg ) {
		$rate = self::calc_trim_num( $cfg['rate'] ?? 0 );
		if ( in_array( $cfg['mode'] ?? '', array( 'head', 'flat' ), true ) ) {
			return 'Jumlah Zakat Wajib';
		}
		return 'Jumlah Zakat Wajib (' . $rate . '%)';
	}

	public static function default_calc_types( $args = array() ) {
		$catalog = RakanZakat_Settings::zakat_types();
		$rate    = (float) ( $args['rate'] ?? 2.5 );
		$nisab_y = (float) ( $args['nisab_year'] ?? 24198 );
		$nisab_m = (float) ( $args['nisab_month'] ?? 2016.5 );
		$gaji    = (float) ( $args['default_gaji'] ?? 5000 );
		$kifayah = (float) ( $args['default_kifayah'] ?? 2500 );
		$items   = array();
		foreach ( $catalog as $key => $label ) {
			$item = array(
				'zakat_key'  => $key,
				'label'      => $label,
				'rate'       => $rate,
				'nisab_year' => $nisab_y,
			);
			if ( 'pendapatan' === $key ) {
				$item['label']         = 'Zakat Pendapatan (Gaji & Upah)';
				$item['mode']          = 'income';
				$item['nisab_month']   = $nisab_m;
				$item['field_a_label'] = 'Gaji Bulanan (RM)';
				$item['field_b_label'] = 'Tolakan Had Kifayah (RM)';
				$item['field_a_value'] = $gaji;
				$item['field_b_value'] = $kifayah;
				$item['period']        = '/ setahun';
				$item['hint']          = 'Kiraan: Bulanan x 12 bulan';
			} elseif ( 'fitrah' === $key ) {
				$item['mode']         = 'head';
				$item['rate']         = 7;
				$item['skip_nisab']   = 'yes';
				$item['amount_label'] = 'Bilangan individu';
				$item['amount_value'] = 1;
				$item['period']       = '/ jumlah';
				$item['hint']         = 'Kiraan: bilangan x kadar RM/orang';
			} elseif ( 'qada' === $key ) {
				$item['mode']         = 'flat';
				$item['skip_nisab']   = 'yes';
				$item['amount_label'] = 'Amaun qada (RM)';
				$item['period']       = '';
			} elseif ( 'lain-lain' === $key ) {
				$item['mode']         = 'flat';
				$item['skip_nisab']   = 'yes';
				$item['amount_label'] = 'Amaun (RM)';
				$item['period']       = '';
			} elseif ( 'emas' === $key ) {
				$item['mode']              = 'gold';
				$item['gold_nisab_grams']  = 85;
				$item['amount_label']      = 'Berat emas (gram)';
				$item['period']            = '/ setahun';
				$item['hint']              = 'Nisab 85 gram. Nilai = berat × harga segram LZS.';
			} else {
				$item['mode'] = 'amount';
				$labels       = array(
					'perniagaan' => 'Nilai bersih aset (RM)',
					'simpanan'   => 'Baki terendah (RM)',
					'saham'      => 'Nilai portfolio (RM)',
					'kwsp'       => 'Jumlah pengeluaran (RM)',
					'pertanian'  => 'Nilai hasil (RM)',
				);
				$periods = array(
					'kwsp'      => '/ pengeluaran',
					'pertanian' => '/ musim',
				);
				$item['amount_label'] = isset( $labels[ $key ] ) ? $labels[ $key ] : 'Nilai / Amaun (RM)';
				$item['period']       = isset( $periods[ $key ] ) ? $periods[ $key ] : '/ setahun';
				if ( 'pertanian' === $key ) {
					$item['rate'] = 5;
				}
			}
			$items[] = $item;
		}
		return $items;
	}

	/**
	 * Saved widget text can quote an old year and old figures; rewrite both.
	 */
	public static function apply_nisab_text( $args, $nisab, $label ) {
		$label = trim( $label );
		$year  = '' === $label ? '' : ' ' . esc_html( $label );
		if ( ! empty( $args['card_badge'] ) && '' !== $label ) {
			$args['card_badge'] = preg_replace( '/\bLZS 20\d\d\b/', 'LZS ' . $label, $args['card_badge'] );
		}
		if ( ! empty( $args['card_intro'] ) ) {
			$text = 'Nisab' . $year . ': <strong>RM' . number_format( $nisab, 0 ) . ' / RM' . number_format( $nisab / 12, 2 ) . ' bln</strong>';
			$args['card_intro'] = preg_replace( '~Nisab\s+20\d\d:\s*<strong>.*?</strong>~s', $text, $args['card_intro'] );
		}
		return $args;
	}

	/**
	 * Replace each row's price with the portal price for that purity, if set.
	 */
	public static function apply_portal_gold( $rows ) {
		foreach ( $rows as $i => $row ) {
			$purity = preg_replace( '/\D/', '', (string) $row['purity'] );
			$price  = $purity ? (float) RakanZakat_Settings::get( 'gold_' . $purity, 0 ) : 0;
			if ( $price > 0 ) {
				$rows[ $i ]['price'] = round( $price, 2 );
			}
		}
		return $rows;
	}

	public static function calculator( $args ) {
		$catalog = RakanZakat_Settings::zakat_types();
		$points  = isset( $args['points'] ) && is_array( $args['points'] ) ? $args['points'] : array();
		$raw     = isset( $args['types'] ) && is_array( $args['types'] ) ? $args['types'] : array();
		$raw     = array_values(
			array_filter(
				$raw,
				function ( $item ) {
					return is_array( $item ) && ! empty( $item['zakat_key'] );
				}
			)
		);
		if ( ! $raw ) {
			$raw = self::default_calc_types( $args );
		}
		$cfgs = array();
		foreach ( $raw as $item ) {
			$cfgs[] = self::calc_type_cfg( $item, $catalog );
		}
		// Portal figures win over widget values so they are updated in one place.
		$nisab = (float) RakanZakat_Settings::get( 'nisab_year', 0 );
		if ( $nisab > 0 ) {
			foreach ( $cfgs as $i => $cfg ) {
				$cfgs[ $i ]['nisab_year']  = $nisab;
				$cfgs[ $i ]['nisab_month'] = round( $nisab / 12, 2 );
			}
		}
		if ( $nisab > 0 ) {
			$args = self::apply_nisab_text( $args, $nisab, (string) RakanZakat_Settings::get( 'nisab_label', '' ) );
		}
		$first   = $cfgs[0];
		$pay_url = self::href( $args['btn_url'] ?? '#bayar', '#bayar' );
		$fmt     = function ( $n ) {
			return number_format( (float) $n, 2, '.', ',' );
		};
		$uid     = function_exists( 'wp_unique_id' ) ? wp_unique_id( 'rz-calc-type-' ) : uniqid( 'rz-calc-type-', false );
		$income  = 'income' === $first['mode'];
		$gold    = 'gold' === $first['mode'];
		$gold_rows = self::apply_portal_gold( self::gold_prices_from_args( $args ) );
		$gold_note = trim( (string) ( $args['gold_note'] ?? 'Harga emas yang digunakan bagi tujuan kiraan zakat adalah berdasarkan harga emas semasa yang ditetapkan oleh Lembaga Zakat Selangor (LZS) dan tertakluk kepada perubahan dari semasa ke semasa.' ) );
		$gold_src  = self::href( $args['gold_source'] ?? '', 'https://www.zakatselangor.com.my/info-semasa-nisab-emas-perak/' );
		ob_start();
		?>
		<section class="rzs rzs-calc">
			<div class="rzs-inner rzs-calc__grid">
				<div class="rzs-calc__copy">
					<?php echo self::kicker( $args['eyebrow'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php if ( ! empty( $args['title'] ) ) : ?>
						<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead'] ) ) : ?>
						<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
					<?php endif; ?>
					<?php if ( $points ) : ?>
						<ul class="rzs-calc__points">
							<?php foreach ( $points as $point ) : ?>
								<?php if ( empty( $point['text'] ) ) { continue; } ?>
								<li>
									<span class="rzs-calc__tick"><?php echo self::icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php echo esc_html( $point['text'] ); ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
				<form class="rzs-calc-card js-rz-calc" data-rate="<?php echo esc_attr( $first['rate'] ); ?>" data-nisab-year="<?php echo esc_attr( $first['nisab_year'] ); ?>" data-nisab-month="<?php echo esc_attr( $first['nisab_month'] ); ?>" data-gold-prices="<?php echo esc_attr( wp_json_encode( $gold_rows ) ); ?>" action="<?php echo esc_url( $pay_url ); ?>">
					<div class="rzs-calc-card__head">
						<div class="rzs-calc-card__title">
							<span class="rzs-calc-card__icon"><?php echo self::icon( 'calc' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<strong><?php echo esc_html( $args['card_title'] ?? 'Kalkulator & Bayaran Pantas' ); ?></strong>
						</div>
						<?php if ( ! empty( $args['card_badge'] ) ) : ?>
							<span class="rzs-chip"><?php echo esc_html( $args['card_badge'] ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( ! empty( $args['card_intro'] ) ) : ?>
						<p class="rzs-calc-card__intro"><?php echo wp_kses_post( $args['card_intro'] ); ?></p>
					<?php endif; ?>
					<div class="rzs-calc-card__row">
						<label for="<?php echo esc_attr( $uid ); ?>">Pilih Jenis Zakat</label>
						<span class="js-rz-calc-rate-chip rzs-chip"><?php echo esc_html( self::calc_rate_chip( $first ) ); ?></span>
					</div>
					<select id="<?php echo esc_attr( $uid ); ?>" class="js-rz-calc-type" name="zakat_type">
						<?php foreach ( $cfgs as $cfg ) : ?>
							<?php
							$payload = $cfg;
							unset( $payload['key'], $payload['label'] );
							?>
							<option value="<?php echo esc_attr( $cfg['key'] ); ?>" data-mode="<?php echo esc_attr( $cfg['mode'] ); ?>" data-cfg="<?php echo esc_attr( wp_json_encode( $payload ) ); ?>"><?php echo esc_html( $cfg['label'] ); ?></option>
						<?php endforeach; ?>
					</select>
					<div class="js-rz-calc-income rzs-calc-fields"<?php echo $income ? '' : ' hidden'; ?>>
						<label><span class="js-rz-calc-gaji-label"><?php echo esc_html( $first['field_a_label'] ); ?></span>
							<input class="js-rz-calc-gaji" type="number" inputmode="decimal" min="0" step="0.01" value="<?php echo esc_attr( number_format( $first['field_a_value'], 2, '.', '' ) ); ?>">
						</label>
						<label><span class="js-rz-calc-kifayah-label"><?php echo esc_html( $first['field_b_label'] ); ?></span>
							<input class="js-rz-calc-kifayah" type="number" inputmode="decimal" min="0" step="0.01" value="<?php echo esc_attr( number_format( $first['field_b_value'], 2, '.', '' ) ); ?>">
						</label>
					</div>
					<div class="js-rz-calc-amount rzs-calc-fields"<?php echo ( $income || $gold ) ? ' hidden' : ''; ?>>
						<label><span class="js-rz-calc-nilai-label"><?php echo esc_html( $first['amount_label'] ); ?></span>
							<input class="js-rz-calc-nilai" type="number" inputmode="decimal" min="0" step="0.01" value="<?php echo esc_attr( number_format( $first['amount_value'], 2, '.', '' ) ); ?>">
						</label>
					</div>
					<div class="js-rz-calc-gold"<?php echo $gold ? '' : ' hidden'; ?>>
						<div class="rzs-gold-table-wrap">
							<h3 class="rzs-gold-table__title"><?php echo esc_html( $args['gold_table_title'] ?? 'Harga Emas Semasa' ); ?></h3>
							<div class="rzs-gold-table-scroll">
								<table class="rzs-gold-table">
									<thead>
										<tr>
											<th>Bil</th>
											<th>Ketulenan (Karat)</th>
											<th>Jenis Emas</th>
											<th>Harga segram</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $gold_rows as $i => $row ) : ?>
											<tr>
												<td><?php echo esc_html( (string) ( $i + 1 ) ); ?>.</td>
												<td><?php echo esc_html( $row['karat'] ); ?></td>
												<td><?php echo esc_html( $row['purity'] ); ?></td>
												<td>RM <?php echo esc_html( $fmt( $row['price'] ) ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
							<?php if ( $gold_note ) : ?>
								<p class="rzs-gold-table__note"><?php echo esc_html( $gold_note ); ?></p>
							<?php endif; ?>
							<?php if ( $gold_src ) : ?>
								<p class="rzs-gold-table__src">Sumber: <a href="<?php echo esc_url( $gold_src ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $gold_src ); ?></a></p>
							<?php endif; ?>
						</div>
						<div class="rzs-calc-fields rzs-calc-fields--gold">
							<label>Ketulenan emas
								<select class="js-rz-calc-karat">
									<?php foreach ( $gold_rows as $row ) : ?>
										<option value="<?php echo esc_attr( $row['karat'] ); ?>" data-price="<?php echo esc_attr( $row['price'] ); ?>"><?php echo esc_html( $row['karat'] . ( $row['purity'] ? ' (' . $row['purity'] . ')' : '' ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>Berat emas dimiliki (gram)
								<input class="js-rz-calc-grams" type="number" inputmode="decimal" min="0" step="0.01" value="0">
							</label>
							<label>Nilai semasa emas (RM)
								<input class="js-rz-calc-gold-value" type="text" readonly value="0.00">
							</label>
						</div>
						<p class="js-rz-calc-gold-msg rzs-gold-msg">Anda tidak layak dikenakan zakat kerana tidak mencapai nisab zakat emas 85 gram.</p>
					</div>
					<div class="rzs-calc-notes">
						<span class="js-rz-calc-nisab"><?php
						if ( ! empty( $first['skip_nisab'] ) ) {
							echo 'Tiada syarat nisab';
						} elseif ( $gold ) {
							echo 'Nisab emas: <strong>' . esc_html( self::calc_trim_num( $first['gold_nisab_grams'] ?? 85 ) ) . ' gram</strong>';
						} elseif ( $income ) {
							echo 'Nisab bulanan: <strong>RM' . esc_html( $fmt( $first['nisab_month'] ) ) . '</strong>';
						} else {
							echo 'Nisab tahunan: <strong>RM' . esc_html( $fmt( $first['nisab_year'] ) ) . '</strong>';
						}
						?></span>
						<span class="js-rz-calc-hint"><?php echo esc_html( $first['hint'] ? $first['hint'] : ( $income ? 'Kiraan: Bulanan × 12 bulan' : '' ) ); ?></span>
					</div>
					<div class="rzs-calc-result">
						<div class="rzs-calc-result__top">
							<span class="rzs-calc-result__icon"><?php echo self::icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<div>
								<strong class="js-rz-calc-result-title"><?php echo esc_html( self::calc_result_title( $first ) ); ?></strong>
							</div>
							<span class="js-rz-calc-badge rzs-calc-badge is-yes">Wajib Zakat</span>
						</div>
						<div class="rzs-calc-result__sum">
							<span>RM</span>
							<strong class="js-rz-calc-total">0.00</strong>
							<small class="js-rz-calc-period"<?php echo '' === $first['period'] ? ' hidden' : ''; ?>><?php echo esc_html( $first['period'] ); ?></small>
						</div>
						<div class="rzs-calc-result__foot">
							<span class="js-rz-calc-formula">Formula: —</span>
							<em>Patuh Syariah</em>
						</div>
					</div>
					<button type="submit" class="rzs-btn rzs-calc-pay js-rz-calc-pay">
						<?php echo self::icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $args['btn_text'] ?? 'Tunaikan Zakat Ini Sekarang' ); ?>
						<?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
					<?php if ( ! empty( $args['card_note'] ) ) : ?>
						<p class="rzs-calc-trust"><?php echo self::icon( 'verified' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo esc_html( $args['card_note'] ); ?></p>
					<?php endif; ?>
				</form>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function cta( $args ) {
		ob_start();
		?>
		<section class="rzs rzs-cta">
			<div class="rzs-inner">
				<div class="rzs-cta-box">
					<div class="rzs-cta-icon"><?php echo self::icon( 'verified' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php if ( ! empty( $args['title'] ) ) : ?>
						<h2 class="rzs-title"><?php echo esc_html( $args['title'] ); ?></h2>
					<?php endif; ?>
					<?php if ( ! empty( $args['lead'] ) ) : ?>
						<p class="rzs-lead"><?php echo esc_html( $args['lead'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $args['btn_text'] ) ) : ?>
						<a class="rzs-btn" href="<?php echo esc_url( self::href( $args['btn_url'] ?? '#bayar', '#bayar' ) ); ?>">
							<?php echo self::icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo esc_html( $args['btn_text'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $args['note'] ) ) : ?>
						<p class="rzs-cta-note"><?php echo esc_html( $args['note'] ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}

	public static function marquee( $args ) {
		$gallery = isset( $args['gallery'] ) && is_array( $args['gallery'] ) ? $args['gallery'] : array();
		$imgs    = array();
		foreach ( $gallery as $item ) {
			if ( empty( $item['url'] ) ) {
				continue;
			}
			$imgs[] = array(
				'url' => $item['url'],
				'alt' => ! empty( $item['id'] ) ? get_post_meta( (int) $item['id'], '_wp_attachment_image_alt', true ) : '',
			);
		}
		if ( ! $imgs ) {
			return '';
		}
		$base = $imgs;
		while ( count( $imgs ) < 8 ) {
			$imgs = array_merge( $imgs, $base );
		}
		$dir   = isset( $args['direction'] ) ? $args['direction'] : 'left';
		if ( ! in_array( $dir, array( 'left', 'right', 'up', 'down' ), true ) ) {
			$dir = 'left';
		}
		$speed = max( 5, min( 120, (int) ( $args['speed'] ?? 28 ) ) );
		$lanes = max( 1, min( 3, (int) ( $args['lanes'] ?? 2 ) ) );
		$th    = max( 80, min( 420, (int) ( $args['tile_h'] ?? 180 ) ) );
		$tw    = max( 120, min( 480, (int) ( $args['tile_w'] ?? 260 ) ) );
		$gap   = max( 0, min( 32, (int) ( $args['gap'] ?? 8 ) ) );
		$pause = 'yes' === ( $args['pause_hover'] ?? 'yes' );
		$vh    = ( $th * $lanes ) + ( $gap * max( 0, $lanes - 1 ) );
		$cls   = 'rzs rzs-marquee is-' . $dir . ( $pause ? ' is-pause' : '' );
		$style = '--rzs-mq-speed:' . $speed . 's;--rzs-mq-lanes:' . $lanes . ';--rzs-mq-h:' . $th . 'px;--rzs-mq-w:' . $tw . 'px;--rzs-mq-gap:' . $gap . 'px;--rzs-mq-vh:' . $vh . 'px;';
		$cap   = trim( (string) ( $args['caption'] ?? '' ) );
		$href  = self::href( $args['caption_url'] ?? '', '' );
		ob_start();
		?>
		<section class="<?php echo esc_attr( $cls ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<div class="rzs-inner rzs-marquee__inner">
				<div class="rzs-marquee__frame">
					<div class="rzs-marquee__viewport">
						<div class="rzs-marquee__track">
							<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
								<div class="rzs-marquee__set"<?php echo 1 === $copy ? ' aria-hidden="true"' : ''; ?>>
									<?php foreach ( $imgs as $img ) : ?>
										<img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ); ?>" loading="lazy">
									<?php endforeach; ?>
								</div>
							<?php endfor; ?>
						</div>
					</div>
					<?php if ( '' !== $cap ) : ?>
						<?php if ( $href ) : ?>
							<a class="rzs-marquee__label" href="<?php echo esc_url( $href ); ?>">
								<?php echo esc_html( $cap ); ?>
								<?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php else : ?>
							<span class="rzs-marquee__label">
								<?php echo esc_html( $cap ); ?>
								<?php echo self::icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</span>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}
}
