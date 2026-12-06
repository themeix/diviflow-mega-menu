<?php
/**
 * Plugin Name:       Diviflow - Mega Menu Builder for Divi
 * Plugin URI:        https://diviflow.com/plugins/mega-menu-builder/
 * Description:       The ultimate mega menu builder extension for Divi. Design responsive, multi-column mega menus using the Divi Builder.
 * Version:           1.3.3
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Diviflow
 * Author URI:        https://diviflow.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       diviflow-mega-menu-builder
 * Domain Path:       /languages
 *
 * @package           Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Plugin constants.
define( 'DIVIFLOW_MM_VERSION', '1.3.3' );
define( 'DIVIFLOW_MM_FILE', __FILE__ );
define( 'DIVIFLOW_MM_DIR', plugin_dir_path( __FILE__ ) );
define( 'DIVIFLOW_MM_URL', plugin_dir_url( __FILE__ ) );
define( 'DIVIFLOW_MM_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Require include files.
 */
require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-core.php';
require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-cpt.php';
require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-nav.php';
require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-renderer.php';
require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-admin.php';
require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-assets.php';

/**
 * Initialize the plugin.
 *
 * @return void
 */
function diviflow_mm_init() {
	Diviflow_MM_Core::get_instance();
}
add_action( 'plugins_loaded', 'diviflow_mm_init' );

/**
 * Plugin activation hook.
 *
 * @return void
 */
function diviflow_mm_activate() {
	require_once DIVIFLOW_MM_DIR . 'includes/class-diviflow-mm-cpt.php';
	$cpt = new Diviflow_MM_CPT();
	$cpt->register_post_type();
	flush_rewrite_rules();
}
register_activation_hook( DIVIFLOW_MM_FILE, 'diviflow_mm_activate' );

/**
 * Plugin deactivation hook.
 *
 * @return void
 */
function diviflow_mm_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( DIVIFLOW_MM_FILE, 'diviflow_mm_deactivate' );
