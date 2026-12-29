<?php
/**
 * Plugin bootstrap.
 *
 * @package RakanZakat
 */

defined( 'ABSPATH' ) || exit;

class RakanZakat_Plugin {

	private static $instance;

	public static function instance() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public static function activate() {
		require_once RAKANZAKAT_PATH . 'includes/class-activator.php';
		RakanZakat_Activator::activate();
	}

	public static function deactivate() {
		require_once RAKANZAKAT_PATH . 'includes/class-activator.php';
		RakanZakat_Activator::deactivate();
	}

	private function __construct() {
		$this->includes();
		// Upgrades flush rewrite rules and may create pages, which need $wp_rewrite;
		// it does not exist yet during plugins_loaded, so wait for init.
		add_action( 'init', array( 'RakanZakat_Activator', 'maybe_upgrade' ), 20 );
		add_action( 'rest_api_init', array( 'RakanZakat_REST', 'register' ) );
		add_action( 'init', array( 'RakanZakat_Shortcode', 'register' ) );
		RakanZakat_GTM::register();
		add_action( 'init', array( 'RakanZakat_Blocks', 'register_block' ) );
		add_action( 'widgets_init', array( 'RakanZakat_Blocks', 'register_widget' ) );
		add_action( 'wp_enqueue_scripts', array( 'RakanZakat_Shortcode', 'enqueue_public' ), 40 );
		RakanZakat_Elementor::init();
		RakanZakat_Landing::init();
		RakanZakat_Affiliates::init();
		RakanZakat_Portal::init();
		add_action( 'admin_init', array( 'RakanZakat_Landing', 'maybe_create_page' ) );
		add_action( 'admin_menu', array( 'RakanZakat_Admin', 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( 'RakanZakat_Admin', 'assets' ) );
		add_action( 'admin_init', array( 'RakanZakat_Admin', 'handle_actions' ) );
		add_action( 'admin_post_rakanzakat_export', array( 'RakanZakat_Payments', 'export_csv' ) );
		add_action( 'rakanzakat_expire_pending', array( 'RakanZakat_Payments', 'expire_pending' ) );
		add_action(
			'init',
			static function () {
				if ( ! wp_next_scheduled( 'rakanzakat_expire_pending' ) ) {
					wp_schedule_event( time() + 60, 'hourly', 'rakanzakat_expire_pending' );
				}
			}
		);
		add_action( 'rakanzakat_daily_rollup', array( 'RakanZakat_Tracker', 'rollup_daily' ) );
		add_filter( 'plugin_action_links_' . RAKANZAKAT_BASENAME, array( $this, 'action_links' ) );
		RakanZakat_Updater::init();
	}

	private function includes() {
		require_once RAKANZAKAT_PATH . 'includes/class-activator.php';
		require_once RAKANZAKAT_PATH . 'includes/class-settings.php';
		require_once RAKANZAKAT_PATH . 'includes/class-billplz.php';
		require_once RAKANZAKAT_PATH . 'includes/class-campaigns.php';
		require_once RAKANZAKAT_PATH . 'includes/class-payments.php';
		require_once RAKANZAKAT_PATH . 'includes/class-tracker.php';
		require_once RAKANZAKAT_PATH . 'includes/class-gtm.php';
		require_once RAKANZAKAT_PATH . 'includes/class-rest.php';
		require_once RAKANZAKAT_PATH . 'includes/class-shortcode.php';
		require_once RAKANZAKAT_PATH . 'includes/class-widget.php';
		require_once RAKANZAKAT_PATH . 'includes/class-sections.php';
		require_once RAKANZAKAT_PATH . 'includes/class-elementor.php';
		require_once RAKANZAKAT_PATH . 'includes/class-landing.php';
		require_once RAKANZAKAT_PATH . 'includes/class-updater.php';
		require_once RAKANZAKAT_PATH . 'includes/class-affiliates.php';
		require_once RAKANZAKAT_PATH . 'includes/class-users.php';
		require_once RAKANZAKAT_PATH . 'includes/class-portal.php';
		require_once RAKANZAKAT_PATH . 'admin/class-admin.php';
	}

	public function action_links( $links ) {
		$links[] = '<a href="' . esc_url( home_url( '/admin/' ) ) . '">' . esc_html__( 'Portal Admin', 'rakanzakat' ) . '</a>';
		$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=rakanzakat-settings' ) ) . '">' . esc_html__( 'Tetapan', 'rakanzakat' ) . '</a>';
		return $links;
	}
}
