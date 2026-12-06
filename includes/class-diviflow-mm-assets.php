<?php
/**
 * Assets registration and enqueuing.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles enqueuing styles and scripts for admin and frontend.
 */
class Diviflow_MM_Assets {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );
	}

	/**
	 * Enqueue admin scripts and styles.
	 *
	 * @param string $hook Admin page hook suffix.
	 * @return void
	 */
	public function enqueue_admin_assets( $hook ) {
		// Only load on nav-menus.php, settings page, or post editing for df_mega_menu.
		$is_nav_menus   = 'nav-menus.php' === $hook;
		$is_df_settings = strpos( $hook, 'diviflow' ) !== false;
		$is_df_cpt      = false;

		global $post_type;
		if ( Diviflow_MM_CPT::POST_TYPE === $post_type ) {
			$is_df_cpt = true;
		}

		if ( ! $is_nav_menus && ! $is_df_settings && ! $is_df_cpt ) {
			return;
		}

		if ( $is_nav_menus ) {
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_script( 'wp-color-picker' );
		}

		wp_enqueue_style(
			'diviflow-mm-admin',
			DIVIFLOW_MM_URL . 'assets/css/admin.css',
			array(),
			DIVIFLOW_MM_VERSION
		);

		wp_enqueue_script(
			'diviflow-mm-admin',
			DIVIFLOW_MM_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			DIVIFLOW_MM_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		wp_localize_script(
			'diviflow-mm-admin',
			'diviflowMMAdmin',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'diviflow_mm_admin_nonce' ),
				'selectLayout' => esc_html__( 'Please select a layout for the mega menu.', 'diviflow-mega-menu-builder' ),
				'i18n'         => array(
					'saving'         => esc_html__( 'Saving...', 'diviflow-mega-menu-builder' ),
					'saved'          => esc_html__( 'Saved successfully!', 'diviflow-mega-menu-builder' ),
					'error'          => esc_html__( 'Failed to save settings.', 'diviflow-mega-menu-builder' ),
					'loadingBuilder' => esc_html__( 'Opening Divi Visual Builder...', 'diviflow-mega-menu-builder' ),
					'megaMenuBtn'    => esc_html__( 'Mega Menu', 'diviflow-mega-menu-builder' ),
				),
			)
		);
	}

	/**
	 * Register frontend scripts and styles with deferred strategy.
	 *
	 * @return void
	 */
	public function register_frontend_assets() {
		// Dynamically inherit Divi's native content width and breakpoint.
		$divi_content_width = function_exists( 'et_get_option' ) ? absint( et_get_option( 'content_width', 1080 ) ) : 1080;
		if ( empty( $divi_content_width ) ) {
			$divi_content_width = 1080;
		}

		wp_register_style(
			'diviflow-mm-frontend',
			DIVIFLOW_MM_URL . 'assets/css/frontend.css',
			array(),
			DIVIFLOW_MM_VERSION
		);

		wp_register_script(
			'diviflow-mm-frontend',
			DIVIFLOW_MM_URL . 'assets/js/frontend.js',
			array(),
			DIVIFLOW_MM_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		wp_localize_script(
			'diviflow-mm-frontend',
			'diviflowMMConfig',
			array(
				'breakpoint'     => 980,
				'hoverDelay'     => 200,
				'containerWidth' => $divi_content_width,
			)
		);

		// Automatically enqueue in Divi Visual Builder or when viewing a single Mega Menu post.
		if ( ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) || is_singular( Diviflow_MM_CPT::POST_TYPE ) ) {
			self::enqueue_frontend();
		}
	}

	/**
	 * Enqueue registered frontend assets when a component is displayed.
	 *
	 * @return void
	 */
	public static function enqueue_frontend() {
		wp_enqueue_style( 'diviflow-mm-frontend' );
		wp_enqueue_script( 'diviflow-mm-frontend' );
	}
}
