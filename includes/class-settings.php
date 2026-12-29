<?php
/**
 * Plugin settings helper.
 *
 * @package RakanZakat
 */

defined( 'ABSPATH' ) || exit;

class RakanZakat_Settings {

	const OPTION = 'rakanzakat_settings';

	/** Billplz will not create a bill below RM1.00. */
	const MIN_AMOUNT_FLOOR = 1;

	public static function get_all() {
		$defaults = array(
			'api_key'       => '',
			'x_signature'   => '',
			'collection_id' => '',
			'sandbox'       => 1,
			'min_amount'    => 1,
			'thankyou_page' => 0,
			'failed_page'   => 0,
			'track_admins'    => 0,
			'update_source'   => 'github',
			'github_repo'     => 'yayasanikhlas-dev/rakanzakat',
			'github_token'    => '',
			'update_json_url' => '',
			'auto_update'     => 0,
			'brand_name'      => 'Rakan Zakat',
			'brand_tagline'   => 'Saluran rasmi bayar zakat',
			'brand_badge'     => 'LZS (PA 2928)',
			'brand_footer'    => 'Rakan rasmi Lembaga Zakat Selangor',
			'support_email'   => '',
			'support_phone'   => '',
			'brand_logo_id'   => 0,
			'brand_logo_dark_id' => 0,
			'sidebar_color'   => '#0A2540',
			'primary_color'   => '#0B5EDA',
			'accent_color'    => '#FEE506',
			'bg_color'        => '#FAF8FF',
			'show_partner_badge' => 1,
			'default_commission_pct' => 10,
			'cookie_days'     => 30,
			'creative_text'   => 'Tunaikan zakat melalui saluran rasmi Rakan Zakat.',
			'notify_receipt'  => 0,
			'notify_admin'    => 0,
			'notify_emails'   => '',
			'amount_presets'  => '50,100,250,500,1000',
			'failed_title'    => '',
			'failed_message'  => '',
			'failed_signoff'  => '',
			'gtm_id'          => '',
			'gtm_server_url'  => '',
			'ga4_id'          => '',
			// LZS figures (Julai-Disember 2026). Edit in Portal > Tetapan > Nisab & Emas.
			'pending_days'    => 2,
			'nisab_year'      => 38748,
			'nisab_label'     => '2026',
			'gold_999'        => 514.15,
			'gold_950'        => 488.45,
			'gold_916'        => 470.97,
			'gold_875'        => 449.89,
			'gold_835'        => 429.32,
			'gold_750'        => 385.62,
		);
		$saved = get_option( self::OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		return array_merge( $defaults, $saved );
	}

	public static function get( $key, $default = '' ) {
		$all = self::get_all();
		return isset( $all[ $key ] ) ? $all[ $key ] : $default;
	}

	/**
	 * Minimum checkout amount in RM, never below the Billplz floor.
	 */
	public static function min_amount() {
		$min = (float) str_replace( ',', '', (string) self::get( 'min_amount', self::MIN_AMOUNT_FLOOR ) );
		return max( (float) self::MIN_AMOUNT_FLOOR, $min );
	}

	public static function update( $data ) {
		$current = self::get_all();
		update_option( self::OPTION, array_merge( $current, $data ) );
	}

	/**
	 * Client IP. Forwarded headers are only trusted when the site opts in with
	 * define( 'RAKANZAKAT_TRUST_PROXY', true ) (e.g. behind Cloudflare).
	 */
	public static function client_ip() {
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		if ( defined( 'RAKANZAKAT_TRUST_PROXY' ) && RAKANZAKAT_TRUST_PROXY ) {
			foreach ( array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR' ) as $header ) {
				if ( empty( $_SERVER[ $header ] ) ) {
					continue;
				}
				$parts = explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) ) );
				$cand  = trim( $parts[0] );
				if ( filter_var( $cand, FILTER_VALIDATE_IP ) ) {
					return $cand;
				}
			}
		}
		return $ip;
	}

	public static function id_types() {
		return array(
			'mykad'    => __( 'MyKad / NRIC', 'rakanzakat' ),
			'passport' => __( 'Passport', 'rakanzakat' ),
			'ssm'      => __( 'SSM (Syarikat)', 'rakanzakat' ),
			'polis'    => __( 'No. Polis', 'rakanzakat' ),
			'tentera'  => __( 'No. Tentera', 'rakanzakat' ),
			'lain'     => __( 'Lain-lain', 'rakanzakat' ),
		);
	}

	public static function states() {
		return array(
			'Johor'           => 'Johor',
			'Kedah'           => 'Kedah',
			'Kelantan'        => 'Kelantan',
			'Melaka'          => 'Melaka',
			'Negeri Sembilan' => 'Negeri Sembilan',
			'Pahang'          => 'Pahang',
			'Perak'           => 'Perak',
			'Perlis'          => 'Perlis',
			'Pulau Pinang'    => 'Pulau Pinang',
			'Sabah'           => 'Sabah',
			'Sarawak'         => 'Sarawak',
			'Selangor'        => 'Selangor',
			'Terengganu'      => 'Terengganu',
			'WP Kuala Lumpur' => 'WP Kuala Lumpur',
			'WP Labuan'       => 'WP Labuan',
			'WP Putrajaya'    => 'WP Putrajaya',
		);
	}

	public static function haul_years() {
		$current = (int) wp_date( 'Y' );
		$years   = array();
		for ( $y = $current; $y >= $current - 5; $y-- ) {
			$years[ (string) $y ] = (string) $y;
		}
		return $years;
	}

	public static function zakat_types() {
		return array(
			'pendapatan'  => __( 'Zakat Pendapatan', 'rakanzakat' ),
			'fitrah'      => __( 'Zakat Fitrah', 'rakanzakat' ),
			'perniagaan'  => __( 'Zakat Perniagaan', 'rakanzakat' ),
			'simpanan'    => __( 'Zakat Simpanan', 'rakanzakat' ),
			'emas'        => __( 'Zakat Emas', 'rakanzakat' ),
			'saham'       => __( 'Zakat Saham', 'rakanzakat' ),
			'kwsp'        => __( 'Zakat KWSP', 'rakanzakat' ),
			'qada'        => __( 'Qada Zakat', 'rakanzakat' ),
			'pertanian'   => __( 'Zakat Pertanian', 'rakanzakat' ),
			'lain-lain'   => __( 'Lain-lain / Sumbangan', 'rakanzakat' ),
		);
	}

	public static function platforms() {
		return array(
			'meta'    => 'Meta (Facebook / Instagram)',
			'google'  => 'Google Ads',
			'tiktok'  => 'TikTok Ads',
			'youtube' => 'YouTube',
			'organic' => 'Organik / SEO',
			'direct'  => 'Direct',
			'other'   => 'Lain-lain',
		);
	}

	public static function format_money( $sen ) {
		$sen = (int) $sen;
		return 'RM ' . number_format( $sen / 100, 2, '.', ',' );
	}

	public static function to_sen( $amount ) {
		$amount = str_replace( ',', '', (string) $amount );
		return (int) round( (float) $amount * 100 );
	}
}
