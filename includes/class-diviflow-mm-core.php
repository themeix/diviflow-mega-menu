<?php
/**
 * Core plugin class coordinator.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main coordinator class for Diviflow Mega Menu Builder.
 */
class Diviflow_MM_Core {

	/**
	 * Singleton instance.
	 *
	 * @var Diviflow_MM_Core|null
	 */
	private static $instance = null;

	/**
	 * CPT handler instance.
	 *
	 * @var Diviflow_MM_CPT
	 */
	public $cpt;

	/**
	 * Nav menu handler instance.
	 *
	 * @var Diviflow_MM_Nav
	 */
	public $nav;

	/**
	 * Renderer handler instance.
	 *
	 * @var Diviflow_MM_Renderer
	 */
	public $renderer;

	/**
	 * Admin handler instance.
	 *
	 * @var Diviflow_MM_Admin
	 */
	public $admin;

	/**
	 * Assets handler instance.
	 *
	 * @var Diviflow_MM_Assets
	 */
	public $assets;

	/**
	 * Get singleton instance.
	 *
	 * @return Diviflow_MM_Core
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->init_components();
		add_action( 'admin_notices', array( $this, 'check_divi_dependency' ) );

		// Divi 5 Native Module registration & VB Assets.
		add_action( 'init', array( $this, 'register_d5_module' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_d5_visual_builder_assets' ), 5 );

		// Divi 4 legacy module fallback (only loaded when Divi 5 is inactive).
		add_action( 'et_builder_ready', array( $this, 'register_builder_modules' ) );
	}

	/**
	 * Initialize plugin components.
	 *
	 * @return void
	 */
	private function init_components() {
		$this->cpt      = new Diviflow_MM_CPT();
		$this->nav      = new Diviflow_MM_Nav();
		$this->renderer = new Diviflow_MM_Renderer();
		$this->admin    = new Diviflow_MM_Admin();
		$this->assets   = new Diviflow_MM_Assets();
	}

	/**
	 * Register native Divi 5 module if Divi 5 is enabled.
	 *
	 * @return void
	 */
	public function register_d5_module() {
		if ( function_exists( 'et_builder_d5_enabled' ) && et_builder_d5_enabled() ) {
			require_once DIVIFLOW_MM_DIR . 'includes/modules/class-diviflow-mm-module-d5.php';
			\Diviflow\Modules\MegaMenu\Diviflow_MM_Module_D5::register();
		}
	}

	/**
	 * Register Visual Builder assets for Divi 5.
	 *
	 * @return void
	 */
	public function register_d5_visual_builder_assets() {
		if ( function_exists( 'et_builder_d5_enabled' ) && et_builder_d5_enabled() && class_exists( '\ET\Builder\VisualBuilder\Assets\PackageBuildManager' ) ) {
			\ET\Builder\VisualBuilder\Assets\PackageBuildManager::register_package_build(
				array(
					'name'    => 'diviflow-mega-menu-builder-bundle',
					'version' => DIVIFLOW_MM_VERSION,
					'script'  => array(
						'src'                => DIVIFLOW_MM_URL . 'assets/js/diviflow-vb-bundle.js',
						'deps'               => array( 'divi-module-library', 'divi-vendor-wp-hooks', 'divi-module' ),
						'enqueue_top_window' => true,
						'enqueue_app_window' => true,
					),
				)
			);
		}
	}

	/**
	 * Register Divi Builder custom modules (Divi 4 legacy mode).
	 *
	 * @return void
	 */
	public function register_builder_modules() {
		// When Divi 5 is enabled, skip Divi 4 legacy module to prevent backwards compatibility mode.
		if ( function_exists( 'et_builder_d5_enabled' ) && et_builder_d5_enabled() ) {
			return;
		}

		if ( ! function_exists( 'et_ph_pattern_field_templates' ) && defined( 'ET_BUILDER_DIR' ) && file_exists( ET_BUILDER_DIR . 'feature/background-masks/PatternFields.php' ) ) {
			require_once ET_BUILDER_DIR . 'feature/background-masks/PatternFields.php';
		}
		if ( ! class_exists( 'ET_Builder_Global_Presets_Settings' ) && defined( 'ET_BUILDER_DIR' ) && file_exists( ET_BUILDER_DIR . 'feature/global-presets/Settings.php' ) ) {
			require_once ET_BUILDER_DIR . 'feature/global-presets/Settings.php';
		}
		if ( class_exists( 'ET_Builder_Module' ) ) {
			require_once DIVIFLOW_MM_DIR . 'includes/modules/class-diviflow-mm-module.php';
			Diviflow_MM_Module::register();
		}
	}

	/**
	 * Check if Divi Theme or Divi Builder is active.
	 *
	 * @return bool
	 */
	public function is_divi_active() {
		return (
			function_exists( 'et_setup_theme' ) ||
			function_exists( 'et_builder_init_global_settings' ) ||
			defined( 'ET_BUILDER_PLUGIN_VERSION' ) ||
			'Divi' === get_template() ||
			'Extra' === get_template()
		);
	}

	/**
	 * Display admin notice if Divi is missing.
	 *
	 * @return void
	 */
	public function check_divi_dependency() {
		if ( ! $this->is_divi_active() && current_user_can( 'activate_plugins' ) ) {
			?>
			<div class="notice notice-warning is-dismissible">
				<p>
					<?php
					echo esc_html__(
						'Diviflow - Mega Menu Builder requires the Divi Theme or Divi Builder to be active to enable visual layout editing.',
						'diviflow-mega-menu-builder'
					);
					?>
				</p>
			</div>
			<?php
		}
	}
}
