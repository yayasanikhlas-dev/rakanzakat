<?php
/**
 * Public shortcodes: payment form and receipt.
 *
 * @package RakanZakat
 */

defined( 'ABSPATH' ) || exit;

class RakanZakat_Shortcode {

	public static function register() {
		add_shortcode( 'rakanzakat_form', array( __CLASS__, 'form' ) );
		add_shortcode( 'rakanzakat_receipt', array( __CLASS__, 'receipt' ) );
		add_shortcode( 'rakanzakat_failed', array( __CLASS__, 'failed' ) );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_render_status' ) );
	}

	public static function enqueue_public() {
		if ( get_query_var( 'rz_portal' ) ) {
			return;
		}
		wp_enqueue_script(
			'rakanzakat-tracker',
			RAKANZAKAT_URL . 'public/js/tracker.js',
			array(),
			RAKANZAKAT_VERSION,
			true
		);
		wp_localize_script(
			'rakanzakat-tracker',
			'RakanZakatTrack',
			array(
				'endpoint' => rest_url( 'rakanzakat/v1/track' ),
			)
		);

		wp_enqueue_style(
			'rakanzakat-inter',
			'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
			array(),
			null
		);
		wp_enqueue_style( 'rakanzakat-form', RAKANZAKAT_URL . 'public/css/form.css', array( 'rakanzakat-inter' ), RAKANZAKAT_VERSION );
		wp_register_style(
			'rakanzakat-landing',
			RAKANZAKAT_URL . 'public/css/landing.css',
			array( 'rakanzakat-form' ),
			RAKANZAKAT_VERSION
		);
		wp_enqueue_script( 'rakanzakat-form', RAKANZAKAT_URL . 'public/js/form.js', array(), RAKANZAKAT_VERSION, true );
		wp_localize_script(
			'rakanzakat-form',
			'RakanZakatPay',
			array(
				'endpoint' => rest_url( 'rakanzakat/v1/checkout' ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
			)
		);
	}

	public static function form( $atts = array() ) {
		$atts = shortcode_atts(
			array(
				'header'      => 'yes',
				'kicker'      => 'Cara Pembayaran',
				'title'       => 'Bayar Zakat Secara Online',
				'description' => 'Sistem pembayaran zakat secara online ini menyediakan platform pembayaran zakat dengan lebih efisyen dan bersistematik.',
				'step_1'      => '1. Isi Maklumat Pembayaran',
				'step_2'      => '2. Pilih Kaedah Pembayaran',
				'step_3'      => '3. Resit bayaran zakat',
				'button'      => 'Bayar Sekarang',
				'note'        => '',
				'presets'     => 'yes',
			),
			is_array( $atts ) ? $atts : array(),
			'rakanzakat_form'
		);

		$types    = RakanZakat_Settings::zakat_types();
		$id_types = RakanZakat_Settings::id_types();
		$states   = RakanZakat_Settings::states();
		$hauls    = RakanZakat_Settings::haul_years();
		$min      = RakanZakat_Settings::min_amount();
		$presets  = array( 50, 100, 250, 500, 1000 );
		$show_presets = 'yes' === $atts['presets'] || '1' === (string) $atts['presets'];
		$show_header  = 'no' !== $atts['header'] && '0' !== (string) $atts['header'];
		if ( $show_header ) {
			if ( '' === trim( (string) $atts['kicker'] ) ) {
				$atts['kicker'] = 'Cara Pembayaran';
			}
			if ( '' === trim( (string) $atts['title'] ) ) {
				$atts['title'] = 'Bayar Zakat Secara Online';
			}
			if ( '' === trim( (string) $atts['description'] ) ) {
				$atts['description'] = 'Sistem pembayaran zakat secara online ini menyediakan platform pembayaran zakat dengan lebih efisyen dan bersistematik.';
			}
			if ( '' === trim( (string) $atts['step_1'] ) ) {
				$atts['step_1'] = '1. Isi Maklumat Pembayaran';
			}
			if ( '' === trim( (string) $atts['step_2'] ) ) {
				$atts['step_2'] = '2. Pilih Kaedah Pembayaran';
			}
			if ( '' === trim( (string) $atts['step_3'] ) ) {
				$atts['step_3'] = '3. Resit bayaran zakat';
			}
		}

		ob_start();
		?>
		<div class="js-rakanzakat-form" id="bayar">
			<?php if ( $show_header ) : ?>
			<div class="rzf-hero">
				<p class="rzf-hero__badge">
					<svg viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
					<?php echo esc_html( $atts['kicker'] ); ?>
				</p>
				<?php if ( $atts['title'] ) : ?>
					<h2 class="rzf-hero__title"><?php echo esc_html( $atts['title'] ); ?></h2>
				<?php endif; ?>
				<?php if ( $atts['description'] ) : ?>
					<p class="rzf-hero__lead"><?php echo esc_html( $atts['description'] ); ?></p>
				<?php endif; ?>
				<div class="rzf-hero__steps">
					<div class="rzf-hero__step">
						<span class="rzf-hero__icon" aria-hidden="true">
							<svg viewBox="0 0 48 48" fill="none"><rect x="12" y="8" width="24" height="32" rx="3" stroke="#60A5FA" stroke-width="2"/><path d="M18 18h12M18 24h12M18 30h8" stroke="#60A5FA" stroke-width="2" stroke-linecap="round"/></svg>
						</span>
						<span><?php echo esc_html( $atts['step_1'] ); ?></span>
					</div>
					<div class="rzf-hero__step">
						<span class="rzf-hero__icon" aria-hidden="true">
							<svg viewBox="0 0 48 48" fill="none"><rect x="10" y="16" width="28" height="20" rx="3" stroke="#60A5FA" stroke-width="2"/><path d="M16 16v-2a8 8 0 0116 0v2" stroke="#60A5FA" stroke-width="2" stroke-linecap="round"/><circle cx="30" cy="26" r="2" fill="#60A5FA"/></svg>
						</span>
						<span><?php echo esc_html( $atts['step_2'] ); ?></span>
					</div>
					<div class="rzf-hero__step">
						<span class="rzf-hero__icon" aria-hidden="true">
							<svg viewBox="0 0 48 48" fill="none"><path d="M16 10h16l6 6v22a3 3 0 01-3 3H16a3 3 0 01-3-3V13a3 3 0 013-3z" stroke="#60A5FA" stroke-width="2"/><path d="M32 10v7h7M20 24h12M20 30h8" stroke="#60A5FA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</span>
						<span><?php echo esc_html( $atts['step_3'] ); ?></span>
					</div>
				</div>
			</div>
			<?php endif; ?>
			<div class="rzf-card">
			<form method="post" novalidate>
				<div class="rzf-grid-2">
					<div>
						<label class="rzf-label" for="rz-name">
							<span>Nama Penuh / Nama Syarikat@Organisasi</span>
							<span class="rzf-req">*</span>
							<button type="button" class="rzf-help" title="Sila masukkan nama penuh mengikut MyKad atau nama syarikat seperti pendaftaran SSM" aria-label="Bantuan nama">
								<svg viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
							</button>
						</label>
						<input class="custom-input" id="rz-name" type="text" name="name" required autocomplete="name" placeholder="Nama penuh pembayar zakat | Syarikat seperti SSM">
					</div>
					<div>
						<label class="rzf-label" for="rz-mobile">No. Telefon <span class="rzf-req">*</span></label>
						<div class="rzf-phone">
							<div class="rzf-phone__prefix" aria-hidden="true">
								<svg viewBox="0 0 640 480"><path fill="#cc0000" d="M0 0h640v480H0z"/><path stroke="#fff" stroke-width="34.3" d="M0 51.4h640M0 120h640M0 188.6h640M0 257.1h640M0 325.7h640M0 394.3h640M0 462.9h640"/><path fill="#000066" d="M0 0h320v274.3H0z"/><circle cx="160" cy="137.1" r="91.4" fill="#fc0"/><circle cx="182.9" cy="137.1" r="80" fill="#000066"/><polygon fill="#fc0" points="194.3,64 199.5,91.4 224,79 217.1,105.7 244.3,105.1 226.7,126.1 251.4,137.1 226.7,148.2 244.3,169.2 217.1,168.6 224,195.3 199.5,182.9 194.3,210.3 182.9,185.7 168.6,206.9 171.4,179.8 144.3,188.6 158.6,165.3 133.3,160.9 154.3,143.6 131.4,137.1 154.3,130.7 133.3,113.4 158.6,109 144.3,85.7 171.4,94.5 168.6,67.4 182.9,88.6"/></svg>
								<span>+60</span>
							</div>
							<input class="custom-input" id="rz-mobile" type="tel" name="mobile" required autocomplete="tel" inputmode="numeric" placeholder="Contoh: 0129876543">
						</div>
					</div>
				</div>

				<div class="rzf-grid-2">
					<div>
						<label class="rzf-label" for="rz-id-type">Jenis Pengenalan <span class="rzf-req">*</span></label>
						<select class="custom-input" id="rz-id-type" name="id_type" required>
							<option value="" disabled selected>- Sila Pilih -</option>
							<?php foreach ( $id_types as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div>
						<label class="rzf-label" for="rz-id-number">No. Pengenalan <span class="rzf-req">*</span></label>
						<input class="custom-input" id="rz-id-number" type="text" name="id_number" required maxlength="32" autocomplete="off" placeholder="Contoh: 900101011234">
					</div>
				</div>

				<div class="rzf-address">
					<div class="rzf-address__head">
						<p class="rzf-address__title">Alamat Penuh</p>
						<div class="rzf-address__line"></div>
					</div>
					<div class="rzf-grid-2">
						<div>
							<label class="rzf-label" for="rz-address-1">Alamat Baris 1 <span class="rzf-req">*</span></label>
							<input class="custom-input" id="rz-address-1" type="text" name="address_1" required autocomplete="address-line1" placeholder="Alamat Baris 1">
						</div>
						<div>
							<label class="rzf-label" for="rz-address-2">Alamat Baris 2</label>
							<input class="custom-input" id="rz-address-2" type="text" name="address_2" autocomplete="address-line2" placeholder="Alamat Baris 2">
						</div>
					</div>
					<div class="rzf-grid-city">
						<div>
							<label class="rzf-label" for="rz-city">Bandar <span class="rzf-req">*</span></label>
							<input class="custom-input" id="rz-city" type="text" name="city" required autocomplete="address-level2" placeholder="Bandar">
						</div>
						<div>
							<label class="rzf-label" for="rz-state">Negeri <span class="rzf-req">*</span></label>
							<select class="custom-input" id="rz-state" name="state" required>
								<?php foreach ( $states as $key => $label ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $key, 'Selangor' ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div>
							<label class="rzf-label" for="rz-postcode">Poskod <span class="rzf-req">*</span></label>
							<input class="custom-input" id="rz-postcode" type="text" name="postcode" required inputmode="numeric" maxlength="5" pattern="[0-9]{5}" placeholder="Poskod" autocomplete="postal-code">
						</div>
					</div>
				</div>

				<div>
					<label class="rzf-label" for="rz-email">Emel <span class="rzf-req">*</span></label>
					<input class="custom-input" id="rz-email" type="email" name="email" required autocomplete="email" placeholder="ali@email.com">
				</div>

				<div class="rzf-grid-zakat">
					<div>
						<label class="rzf-label" for="rz-zakat-type">
							<span>Jenis Zakat</span>
							<span class="rzf-req">*</span>
							<button type="button" class="rzf-help" title="Pilih kategori zakat yang ingin ditunaikan" aria-label="Bantuan jenis zakat">
								<svg viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
							</button>
						</label>
						<select class="custom-input" id="rz-zakat-type" name="zakat_type" required>
							<option value="" disabled selected>- Sila Pilih Jenis Zakat -</option>
							<?php foreach ( $types as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div>
						<label class="rzf-label" for="rz-haul">Haul/Tahun <span class="rzf-req">*</span></label>
						<select class="custom-input" id="rz-haul" name="haul_year" required>
							<option value="" disabled selected>- Tahun -</option>
							<?php foreach ( $hauls as $year ) : ?>
								<option value="<?php echo esc_attr( $year ); ?>"><?php echo esc_html( $year ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<div>
					<label class="rzf-label" for="rz-amount">Amaun (RM) <span class="rzf-req">*</span></label>
					<div class="rzf-amount">
						<span class="rzf-amount__prefix">RM</span>
						<input class="custom-input" id="rz-amount" type="number" name="amount" min="<?php echo esc_attr( $min ); ?>" step="0.01" required placeholder="0.00" inputmode="decimal">
					</div>
					<?php if ( $show_presets ) : ?>
					<div class="rzf-chips">
						<?php foreach ( $presets as $preset ) : ?>
							<button type="button" class="chip-btn" data-amount="<?php echo esc_attr( $preset ); ?>">RM<?php echo esc_html( (string) $preset ); ?></button>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>

				<div class="rzf-niat-wrap">
					<div class="rzf-niat-box">
						<label class="rzf-niat">
							<input type="checkbox" name="niat" value="1" required>
							<span>Niat Membayar Zakat <span class="rzf-req">*</span></span>
						</label>
						<p class="rzf-niat-text">Inilah wang sebanyak <strong class="js-rz-niat-amount">RM0.00</strong> sebagai menunaikan zakat yang wajib ke atas diri saya kerana ALLAH Ta'ala.</p>
					</div>
				</div>

				<p class="rz-error" hidden></p>
				<div class="rzf-actions">
					<p class="rzf-note"><?php echo $atts['note'] ? esc_html( $atts['note'] ) : 'Transaksi selamat &amp; rasmi melalui Rakanzakat.com'; ?></p>
					<button type="submit" class="rzf-submit"><?php echo esc_html( $atts['button'] ); ?></button>
				</div>
			</form>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public static function receipt() {
		$token   = isset( $_GET['rz_token'] ) ? sanitize_text_field( wp_unslash( $_GET['rz_token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$status  = isset( $_GET['rz_status'] ) ? sanitize_key( wp_unslash( $_GET['rz_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$row     = $token ? RakanZakat_Payments::get_by_token( $token ) : null;
		$types   = RakanZakat_Settings::zakat_types();

		ob_start();
		?>
		<div class="js-rakanzakat-form rz-receipt">
			<?php if ( $row && 'paid' === $row->status ) : ?>
				<p class="rz-form__kicker">Pembayaran berjaya</p>
				<h2>Jazakallahu khairan</h2>
				<p>Kutipan zakat anda telah direkodkan. Resit juga dihantar oleh Billplz ke emel anda.</p>
				<dl class="rz-receipt__meta">
					<div><dt>Rujukan</dt><dd><?php echo esc_html( $row->bill_id ); ?></dd></div>
					<div><dt>Nama</dt><dd><?php echo esc_html( $row->payer_name ); ?></dd></div>
					<?php if ( ! empty( $row->id_number ) ) : ?>
						<div><dt>No. Pengenalan</dt><dd><?php echo esc_html( RakanZakat_Payments::mask_id( $row->id_number ) ); ?></dd></div>
					<?php endif; ?>
					<div><dt>Jenis</dt><dd><?php echo esc_html( $types[ $row->zakat_type ] ?? $row->zakat_type ); ?></dd></div>
					<div><dt>Amaun</dt><dd><?php echo esc_html( RakanZakat_Settings::format_money( $row->paid_amount_sen ?: $row->amount_sen ) ); ?></dd></div>
				</dl>
			<?php elseif ( $row ) : ?>
				<p class="rz-form__kicker">Belum selesai</p>
				<h2>Pembayaran belum berjaya</h2>
				<p>Status semasa: <strong><?php echo esc_html( $row->status ); ?></strong>. Anda boleh cuba semula dari halaman bayar zakat.</p>
			<?php elseif ( 'paid' === $status ) : ?>
				<h2>Terima kasih</h2>
				<p>Pembayaran sedang disahkan. Sila semak emel anda sebentar lagi.</p>
			<?php else : ?>
				<h2>Tiada rekod pembayaran</h2>
				<p>Jika anda baru selesai membayar, tunggu sebentar dan muat semula halaman ini.</p>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * URL of the built-in payment status screen (no WordPress page needed).
	 */
	public static function status_url( $args = array() ) {
		return add_query_arg( array_merge( array( 'rz_payment' => 'status' ), $args ), home_url( '/' ) );
	}

	/**
	 * Render the status screen inside the active theme for ?rz_payment=status.
	 */
	public static function maybe_render_status() {
		if ( ! isset( $_GET['rz_payment'] ) || 'status' !== sanitize_key( wp_unslash( $_GET['rz_payment'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		status_header( 200 );
		nocache_headers();
		add_filter( 'wp_robots', 'wp_robots_no_robots' );
		add_filter(
			'pre_get_document_title',
			static function () {
				return 'Status Pembayaran — ' . get_bloginfo( 'name' );
			}
		);
		// Own minimal header/footer instead of the theme's, so the screen stays
		// focused; wp_head()/wp_footer() still load the plugin and theme assets.
		$s    = RakanZakat_Settings::get_all();
		$name = '' !== trim( (string) $s['brand_name'] ) ? $s['brand_name'] : get_bloginfo( 'name' );
		$logo = self::brand_logo_url();
		?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'rz-status-body' ); ?>>
<?php wp_body_open(); ?>
<header class="rz-status-header">
	<div class="rz-status-header__inner">
		<a class="rz-status-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo ); ?>" alt="" height="40">
			<?php endif; ?>
			<span><?php echo esc_html( $name ); ?></span>
		</a>
		<?php if ( '' !== trim( (string) $s['brand_badge'] ) ) : ?>
			<span class="rz-status-header__badge"><?php echo esc_html( $s['brand_badge'] ); ?></span>
		<?php endif; ?>
	</div>
</header>
<main class="rz-status-main">
	<?php echo self::failed(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</main>
<footer class="rz-status-footer">
	<div class="rz-status-footer__inner">
		<span>&copy; <?php echo esc_html( wp_date( 'Y' ) . ' ' . $name ); ?></span>
		<?php if ( '' !== trim( (string) $s['brand_footer'] ) ) : ?>
			<span aria-hidden="true">&middot;</span>
			<span><?php echo esc_html( $s['brand_footer'] ); ?></span>
		<?php endif; ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
		<?php
		exit;
	}

	/**
	 * Brand logo: plugin setting, then the theme's custom logo, then the bundled one.
	 */
	private static function brand_logo_url() {
		$ids = array( (int) RakanZakat_Settings::get( 'brand_logo_id', 0 ), (int) get_theme_mod( 'custom_logo' ) );
		foreach ( $ids as $id ) {
			if ( $id ) {
				$url = wp_get_attachment_image_url( $id, 'thumbnail' );
				if ( $url ) {
					return $url;
				}
			}
		}
		return RAKANZAKAT_URL . 'public/img/logo.png';
	}

	/**
	 * Failed / pending payment page. Contact line only shows once a support
	 * phone or email is set in Portal > Tetapan > Jenama.
	 *
	 * Attributes: title, message, signoff (use | for new lines), button, button_url.
	 */
	public static function failed( $atts = array() ) {
		$s    = RakanZakat_Settings::get_all();
		$atts = shortcode_atts(
			array(
				'title'      => '' !== trim( (string) $s['failed_title'] ) ? $s['failed_title'] : 'Maaf, status pembayaran masih diproses.',
				'message'    => '' !== trim( (string) $s['failed_message'] ) ? $s['failed_message'] : 'Sistem masih belum menerima status pembayaran anda.',
				'signoff'    => '',
				'button'     => 'Ke Halaman Utama',
				'button_url' => home_url( '/' ),
			),
			is_array( $atts ) ? $atts : array(),
			'rakanzakat_failed'
		);

		if ( '' !== trim( (string) $atts['signoff'] ) ) {
			$signoff = explode( '|', $atts['signoff'] );
		} elseif ( '' !== trim( (string) $s['failed_signoff'] ) ) {
			$signoff = preg_split( '/\r\n|\r|\n/', $s['failed_signoff'] );
		} else {
			$signoff = array( 'Yang Benar', $s['brand_name'], $s['brand_footer'] );
		}
		$signoff = array_values( array_filter( array_map( 'trim', (array) $signoff ), 'strlen' ) );

		$phone = trim( (string) $s['support_phone'] );
		$email = sanitize_email( $s['support_email'] );
		$tel   = preg_replace( '/[^0-9+]/', '', $phone );

		// Payment reference, when Billplz sent the payer back with a token.
		$token = isset( $_GET['rz_token'] ) ? sanitize_text_field( wp_unslash( $_GET['rz_token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$row   = $token ? RakanZakat_Payments::get_by_token( $token ) : null;
		$types = RakanZakat_Settings::zakat_types();

		// "Try again" goes to the payment form page when the plugin created one.
		$pages   = (array) get_option( 'rakanzakat_pages', array() );
		$pay_url = ! empty( $pages['pay'] ) ? get_permalink( (int) $pages['pay'] ) : '';

		ob_start();
		?>
		<section class="js-rakanzakat-form rz-failed" aria-labelledby="rz-failed-title">
			<div class="rz-failed__card">
				<div class="rz-failed__icon" aria-hidden="true">
					<svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
						<g class="rz-failed__glass">
							<rect x="30" y="14" width="60" height="14" rx="7" fill="#A97C50" stroke="#6B3410" stroke-width="4"/>
							<rect x="30" y="92" width="60" height="14" rx="7" fill="#A97C50" stroke="#6B3410" stroke-width="4"/>
							<path d="M38 28h44c0 18-16 24-16 32s16 14 16 32H38c0-18 16-24 16-32S38 46 38 28z" fill="#fff" stroke="#6B3410" stroke-width="4" stroke-linejoin="round"/>
							<path d="M46 36h28c-2 8-9 12-14 16-5-4-12-8-14-16z" fill="#FF7A2F"/>
							<path d="M60 74c6 3 12 8 14 14H46c2-6 8-11 14-14z" fill="#FF7A2F"/>
						</g>
					</svg>
				</div>

				<span class="rz-failed__badge">Belum selesai</span>
				<h1 class="rz-failed__title" id="rz-failed-title"><?php echo esc_html( $atts['title'] ); ?></h1>
				<p class="rz-failed__lead"><?php echo esc_html( $atts['message'] ); ?></p>

				<?php if ( $row ) : ?>
					<dl class="rz-failed__meta">
						<div><dt>No. rujukan</dt><dd><?php echo esc_html( $row->bill_id ); ?></dd></div>
						<div><dt>Jenis</dt><dd><?php echo esc_html( $types[ $row->zakat_type ] ?? $row->zakat_type ); ?></dd></div>
						<div><dt>Amaun</dt><dd><?php echo esc_html( RakanZakat_Settings::format_money( $row->amount_sen ) ); ?></dd></div>
					</dl>
				<?php endif; ?>

				<ul class="rz-failed__notes">
					<li>Jika wang telah ditolak dari akaun anda, status akan dikemas kini secara automatik dalam beberapa minit.</li>
					<li>Resit akan dihantar ke emel anda sebaik sahaja pembayaran disahkan.</li>
					<li>Jika pembayaran dibatalkan, anda boleh cuba semula bila-bila masa.</li>
				</ul>

				<div class="rz-failed__actions">
					<?php if ( $pay_url ) : ?>
						<a class="rz-failed__btn rz-failed__btn--primary" href="<?php echo esc_url( $pay_url ); ?>">Cuba Bayar Semula</a>
					<?php endif; ?>
					<?php if ( $atts['button'] ) : ?>
						<a class="rz-failed__btn <?php echo $pay_url ? 'rz-failed__btn--ghost' : 'rz-failed__btn--primary'; ?>" href="<?php echo esc_url( $atts['button_url'] ); ?>"><?php echo esc_html( $atts['button'] ); ?></a>
					<?php endif; ?>
				</div>

				<?php if ( $phone || $email ) : ?>
					<div class="rz-failed__contact">
						<strong>Perlukan bantuan?</strong>
						<span>Hubungi pihak pengurusan
						<?php if ( $phone ) : ?>
							di <a href="<?php echo esc_url( 'tel:' . $tel ); ?>"><?php echo esc_html( $phone ); ?></a>
						<?php endif; ?>
						<?php if ( $phone && $email ) : ?>atau<?php endif; ?>
						<?php if ( $email ) : ?>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
						<?php endif; ?></span>
					</div>
				<?php endif; ?>

				<?php if ( $signoff ) : ?>
					<p class="rz-failed__signoff">
						<?php echo implode( '<br>', array_map( 'esc_html', $signoff ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</p>
				<?php endif; ?>
			</div>
		</section>
		<?php
		return ob_get_clean();
	}
}
