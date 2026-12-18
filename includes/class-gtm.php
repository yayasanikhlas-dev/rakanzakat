<?php
/**
 * Google Tag Manager (web + server-side) integration.
 *
 * - Loads the GTM web container on public pages (from the server container's
 *   own domain when one is set, so it is first-party).
 * - Pushes `begin_checkout` (form.js) and `purchase` (receipt) to dataLayer.
 * - When Billplz confirms a payment, sends the same `purchase` from the server
 *   to the GTM server container (GA4 Measurement Protocol endpoint), with the
 *   same transaction_id so GA4 / Google Ads / Meta de-duplicate the two.
 *
 * No payer name, email, phone or ID number is ever sent.
 *
 * @package RakanZakat
 */

defined( 'ABSPATH' ) || exit;

class RakanZakat_GTM {

	public static function register() {
		add_action( 'wp_head', array( __CLASS__, 'print_head' ), 1 );
		add_action( 'wp_body_open', array( __CLASS__, 'print_body' ), 1 );
	}

	/**
	 * Validated GTM web container id ("GTM-XXXX") or ''.
	 */
	public static function container_id() {
		$id = strtoupper( trim( (string) RakanZakat_Settings::get( 'gtm_id', '' ) ) );
		return preg_match( '/^GTM-[A-Z0-9]{4,12}$/', $id ) ? $id : '';
	}

	/**
	 * Validated GA4 measurement id ("G-XXXX") or ''.
	 */
	public static function measurement_id() {
		$id = strtoupper( trim( (string) RakanZakat_Settings::get( 'ga4_id', '' ) ) );
		return preg_match( '/^G-[A-Z0-9]{4,14}$/', $id ) ? $id : '';
	}

	/**
	 * HTTPS server container URL without trailing slash, or ''.
	 */
	public static function server_url() {
		$url = esc_url_raw( trim( (string) RakanZakat_Settings::get( 'gtm_server_url', '' ) ), array( 'https' ) );
		return $url ? untrailingslashit( $url ) : '';
	}

	private static function should_output() {
		if ( is_admin() || ! self::container_id() ) {
			return false;
		}
		$path = (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		if ( preg_match( '#/(admin|affiliate-area)(/|$)#', $path ) ) {
			return false;
		}
		if ( ! RakanZakat_Settings::get( 'track_admins', 0 ) && current_user_can( 'manage_options' ) ) {
			return false;
		}
		return true;
	}

	public static function print_head() {
		if ( ! self::should_output() ) {
			return;
		}
		$base = self::server_url();
		$base = $base ? $base : 'https://www.googletagmanager.com';
		?>
<!-- Google Tag Manager -->
<script>window.dataLayer=window.dataLayer||[];</script>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=<?php echo wp_json_encode( $base . '/gtm.js?id=' ); ?>+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',<?php echo wp_json_encode( self::container_id() ); ?>);</script>
<!-- End Google Tag Manager -->
		<?php
	}

	public static function print_body() {
		if ( ! self::should_output() ) {
			return;
		}
		$base = self::server_url();
		$base = $base ? $base : 'https://www.googletagmanager.com';
		echo '<noscript><iframe src="' . esc_url( $base . '/ns.html?id=' . self::container_id() ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Clean tracking context posted by form.js (ids from cookies only).
	 */
	public static function sanitize_context( $raw ) {
		$raw = is_array( $raw ) ? $raw : array();
		$ctx = array(
			'ga_client_id' => preg_match( '/^[0-9]{5,12}\.[0-9]{5,12}$/', (string) ( $raw['ga_client_id'] ?? '' ) ) ? $raw['ga_client_id'] : '',
			'gclid'        => preg_match( '/^[A-Za-z0-9_-]{10,200}$/', (string) ( $raw['gclid'] ?? '' ) ) ? $raw['gclid'] : '',
			'fbp'          => preg_match( '/^fb\.[0-9]\.[0-9]+\.[0-9]+$/', (string) ( $raw['fbp'] ?? '' ) ) ? $raw['fbp'] : '',
			'fbc'          => preg_match( '/^fb\.[0-9]\.[0-9]+\.[A-Za-z0-9_-]+$/', (string) ( $raw['fbc'] ?? '' ) ) ? $raw['fbc'] : '',
		);
		return array_filter( $ctx );
	}

	/**
	 * Ecommerce params shared by the browser and the server `purchase`.
	 */
	public static function purchase_params( $row, $amount_sen = null ) {
		$types = RakanZakat_Settings::zakat_types();
		$sen   = null === $amount_sen ? ( (int) $row->paid_amount_sen ? (int) $row->paid_amount_sen : (int) $row->amount_sen ) : (int) $amount_sen;
		$value = round( $sen / 100, 2 );
		$name  = isset( $types[ $row->zakat_type ] ) ? $types[ $row->zakat_type ] : $row->zakat_type;
		return array(
			'transaction_id' => (string) $row->bill_id,
			'value'          => $value,
			'currency'       => 'MYR',
			'items'          => array(
				array(
					'item_id'   => (string) $row->zakat_type,
					'item_name' => (string) $name,
					'price'     => $value,
					'quantity'  => 1,
				),
			),
		);
	}

	/**
	 * dataLayer push for the thank-you screen (browser side). Same event_id as
	 * the server hit so Meta can de-duplicate.
	 */
	public static function purchase_script( $row ) {
		if ( ! self::container_id() || ! $row ) {
			return '';
		}
		$push = array(
			'event'     => 'purchase',
			'event_id'  => 'purchase_' . $row->bill_id,
			'ecommerce' => self::purchase_params( $row ),
		);
		$key = 'rz_purchase_' . $row->bill_id;
		return '<script>(function(){try{if(sessionStorage.getItem(' . wp_json_encode( $key ) . '))return;sessionStorage.setItem(' . wp_json_encode( $key ) . ',"1");}catch(e){}window.dataLayer=window.dataLayer||[];dataLayer.push({ecommerce:null});dataLayer.push(' . wp_json_encode( $push ) . ');})();</script>';
	}

	/**
	 * Server-side `purchase` to the GTM server container. Never throws and never
	 * blocks the Billplz callback for long.
	 *
	 * @param object $row Payment row (already marked paid).
	 */
	public static function send_purchase( $row, $amount_sen = null ) {
		$server = self::server_url();
		$mid    = self::measurement_id();
		if ( ! $server || ! $mid || ! $row ) {
			return false;
		}

		$meta = ! empty( $row->payer_meta ) ? json_decode( $row->payer_meta, true ) : array();
		$ctx  = is_array( $meta ) && ! empty( $meta['track'] ) && is_array( $meta['track'] ) ? $meta['track'] : array();

		$params                         = self::purchase_params( $row, $amount_sen );
		$params['event_id']             = 'purchase_' . $row->bill_id;
		$params['engagement_time_msec'] = 1;
		$params['zakat_type']           = (string) $row->zakat_type;
		$params['page_location']        = home_url( '/' );
		foreach ( array( 'gclid', 'fbp', 'fbc' ) as $k ) {
			if ( ! empty( $ctx[ $k ] ) ) {
				$params[ $k ] = $ctx[ $k ];
			}
		}
		if ( ! empty( $row->utm_source ) ) {
			$params['campaign_source'] = (string) $row->utm_source;
		}
		if ( ! empty( $row->utm_medium ) ) {
			$params['campaign_medium'] = (string) $row->utm_medium;
		}
		if ( ! empty( $row->utm_campaign ) ) {
			$params['campaign_name'] = (string) $row->utm_campaign;
		}

		// GA4 needs a client_id: the browser's when we have it, else a stable one.
		$client_id = ! empty( $ctx['ga_client_id'] ) ? $ctx['ga_client_id'] : 'rz.' . substr( md5( $row->bill_id ), 0, 16 );

		$body = array(
			'client_id' => $client_id,
			'events'    => array(
				array(
					'name'   => 'purchase',
					'params' => $params,
				),
			),
		);

		$url      = add_query_arg( 'measurement_id', rawurlencode( $mid ), $server . '/mp/collect' );
		$response = wp_remote_post(
			$url,
			array(
				'timeout' => 5,
				'headers' => array( 'Content-Type' => 'application/json' ),
				'body'    => wp_json_encode( $body ),
			)
		);

		if ( is_wp_error( $response ) ) {
			error_log( 'RakanZakat GTM server purchase failed for ' . $row->bill_id . ': ' . $response->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return false;
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( $code < 200 || $code >= 300 ) {
			error_log( 'RakanZakat GTM server purchase HTTP ' . $code . ' for ' . $row->bill_id ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			return false;
		}
		return true;
	}
}
