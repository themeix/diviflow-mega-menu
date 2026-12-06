<?php
/**
 * Diviflow Mega Menu Builder Module for Divi Builder.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'ET_Builder_Module' ) ) {
	return;
}

/**
 * Diviflow Mega Menu Module Class.
 */
class Diviflow_MM_Module extends ET_Builder_Module {

	/**
	 * Module registration tracker.
	 *
	 * @var bool
	 */
	private static $registered = false;

	/**
	 * Register the module with Divi Builder.
	 *
	 * @return void
	 */
	public static function register() {
		if ( ! function_exists( 'et_ph_pattern_field_templates' ) && defined( 'ET_BUILDER_DIR' ) && file_exists( ET_BUILDER_DIR . 'feature/background-masks/PatternFields.php' ) ) {
			require_once ET_BUILDER_DIR . 'feature/background-masks/PatternFields.php';
		}
		if ( ! class_exists( 'ET_Builder_Global_Presets_Settings' ) && defined( 'ET_BUILDER_DIR' ) && file_exists( ET_BUILDER_DIR . 'feature/global-presets/Settings.php' ) ) {
			require_once ET_BUILDER_DIR . 'feature/global-presets/Settings.php';
		}
		if ( ! self::$registered && class_exists( 'ET_Builder_Module' ) ) {
			self::$registered = true;
			new self();
		}
	}

	/**
	 * Initialize module properties and settings modal toggles.
	 *
	 * @return void
	 */
	public function init() {
		$this->name       = esc_html__( 'Diviflow Mega Menu', 'diviflow-mega-menu-builder' );
		$this->plural     = esc_html__( 'Diviflow Mega Menus', 'diviflow-mega-menu-builder' );
		$this->slug       = 'df_mega_menu_nav';
		$this->vb_support = 'on';

		$this->main_css_element = '%%order_class%%.df_mega_menu_nav';

		$this->settings_modal_toggles = array(
			'general'    => array(
				'toggles' => array(
					'main_content'  => esc_html__( 'Menu', 'diviflow-mega-menu-builder' ),
					'brand'         => esc_html__( 'Logo & Brand', 'diviflow-mega-menu-builder' ),
					'mega_settings' => esc_html__( 'Mega Menu Settings', 'diviflow-mega-menu-builder' ),
					'elements'      => esc_html__( 'Header Elements', 'diviflow-mega-menu-builder' ),
					'mobile_menu'   => esc_html__( 'Mobile Navigation', 'diviflow-mega-menu-builder' ),
				),
			),
			'advanced'   => array(
				'toggles' => array(
					'layout'        => array(
						'title'    => esc_html__( 'Layout & Alignment', 'diviflow-mega-menu-builder' ),
						'priority' => 10,
					),
					'menu'          => array(
						'title'    => esc_html__( 'Menu Text', 'diviflow-mega-menu-builder' ),
						'priority' => 20,
					),
					'dropdown'      => array(
						'title'    => esc_html__( 'Dropdown & Mega Menu', 'diviflow-mega-menu-builder' ),
						'priority' => 30,
					),
					'badge'         => array(
						'title'    => esc_html__( 'Badges', 'diviflow-mega-menu-builder' ),
						'priority' => 40,
					),
					'icon_settings' => array(
						'title'    => esc_html__( 'Icons', 'diviflow-mega-menu-builder' ),
						'priority' => 50,
					),
					'cta_btn_style' => array(
						'title'    => esc_html__( 'Action (CTA) Button', 'diviflow-mega-menu-builder' ),
						'priority' => 55,
					),
					'mobile_style'  => array(
						'title'    => esc_html__( 'Mobile Menu Styling', 'diviflow-mega-menu-builder' ),
						'priority' => 60,
					),
				),
			),
			'custom_css' => array(
				'toggles' => array(
					'attributes'      => array(
						'title'    => esc_html__( 'Attributes', 'diviflow-mega-menu-builder' ),
						'priority' => 10,
					),
					'classes'         => array(
						'title'    => esc_html__( 'CSS ID & Classes', 'diviflow-mega-menu-builder' ),
						'priority' => 15,
					),
					'custom_css'      => array(
						'title'    => esc_html__( 'Custom CSS', 'diviflow-mega-menu-builder' ),
						'priority' => 20,
					),
					'conditions'      => array(
						'title'    => esc_html__( 'Conditions', 'diviflow-mega-menu-builder' ),
						'priority' => 30,
					),
					'interactions'    => array(
						'title'    => esc_html__( 'Interactions', 'diviflow-mega-menu-builder' ),
						'priority' => 40,
					),
					'visibility'      => array(
						'title'    => esc_html__( 'Visibility', 'diviflow-mega-menu-builder' ),
						'priority' => 50,
					),
					'transition'      => array(
						'title'    => esc_html__( 'Transitions', 'diviflow-mega-menu-builder' ),
						'priority' => 60,
					),
					'position_fields' => array(
						'title'    => esc_html__( 'Position', 'diviflow-mega-menu-builder' ),
						'priority' => 70,
					),
					'scroll_effects'  => array(
						'title'    => esc_html__( 'Scroll Effects', 'diviflow-mega-menu-builder' ),
						'priority' => 80,
					),
					'animation'       => array(
						'title'    => esc_html__( 'Animation', 'diviflow-mega-menu-builder' ),
						'priority' => 90,
					),
				),
			),
		);

		$this->advanced_fields = array(
			'fonts'              => array(
				'menu'     => array(
					'label'           => esc_html__( 'Menu', 'diviflow-mega-menu-builder' ),
					'css'             => array(
						'main'         => "{$this->main_css_element} .df-nav-menu > li > a",
						'limited_main' => "{$this->main_css_element} .df-nav-menu > li > a, {$this->main_css_element} .df-nav-menu > li",
						'hover'        => "{$this->main_css_element} .df-nav-menu > li:hover > a",
					),
					'line_height'     => array(
						'default' => '1em',
					),
					'font_size'       => array(
						'default'        => '15px',
						'range_settings' => array(
							'min'  => '10',
							'max'  => '32',
							'step' => '1',
						),
					),
					'letter_spacing'  => array(
						'default'        => '0px',
						'range_settings' => array(
							'min'  => '0',
							'max'  => '10',
							'step' => '1',
						),
					),
					'hide_text_align' => true,
				),
				'dropdown' => array(
					'label'           => esc_html__( 'Dropdown Links', 'diviflow-mega-menu-builder' ),
					'css'             => array(
						'main'  => "{$this->main_css_element} .sub-menu li a",
						'hover' => "{$this->main_css_element} .sub-menu li:hover > a",
					),
					'line_height'     => array(
						'default' => '1.4em',
					),
					'font_size'       => array(
						'default'        => '14px',
						'range_settings' => array(
							'min'  => '10',
							'max'  => '24',
							'step' => '1',
						),
					),
					'letter_spacing'  => array(
						'default'        => '0px',
						'range_settings' => array(
							'min'  => '0',
							'max'  => '8',
							'step' => '1',
						),
					),
					'hide_text_align' => true,
				),
			),
			'background'         => array(
				'options' => array(
					'background_color' => array(
						'default' => 'transparent',
					),
				),
			),
			'borders'            => array(
				'default' => array(),
			),
			'box_shadow'         => array(
				'default' => array(
					'css' => array(
						'main' => '%%order_class%%',
					),
				),
			),
			'margin_padding'     => array(
				'css' => array(
					'main' => '%%order_class%%',
				),
			),
			'attributes'         => array(),
			'display_conditions' => array(),
			'interactions'       => array(),
			'visibility'         => array(),
			'position_fields'    => array(),
			'transition'         => array(),
			'scroll_effects'     => array(),
			'transform'          => array(),
			'animation'          => array(),
			'link_options'       => array(),
			'text_shadow'        => array(),
			'overflow'           => array(
				'default' => 'visible',
			),
			'button'             => false,
		);

		$this->custom_css_fields = array(
			'top_level_link'     => array(
				'label'    => esc_html__( 'Top Level Menu Link', 'diviflow-mega-menu-builder' ),
				'selector' => '%%order_class%% .df-nav-menu > li > a',
			),
			'active_link'        => array(
				'label'    => esc_html__( 'Active Menu Link', 'diviflow-mega-menu-builder' ),
				'selector' => '%%order_class%% .df-nav-menu > li.current-menu-item > a',
			),
			'mega_panel'         => array(
				'label'    => esc_html__( 'Mega Menu Dropdown Panel', 'diviflow-mega-menu-builder' ),
				'selector' => '%%order_class%% .df-mega-menu-wrapper',
			),
			'standard_dropdown'  => array(
				'label'    => esc_html__( 'Standard Dropdown (Sub-menu)', 'diviflow-mega-menu-builder' ),
				'selector' => '%%order_class%% ul.sub-menu',
			),
			'mobile_toggle_btn'  => array(
				'label'    => esc_html__( 'Mobile Hamburger Button', 'diviflow-mega-menu-builder' ),
				'selector' => '%%order_class%% .df-mobile-toggle',
			),
			'mobile_menu_drawer' => array(
				'label'    => esc_html__( 'Mobile Navigation Drawer', 'diviflow-mega-menu-builder' ),
				'selector' => '%%order_class%% .df-mobile-drawer, %%order_class%% .df-mobile-nav-panel',
			),
		);
	}

	/**
	 * Get default menu ID (primary or first available).
	 *
	 * @return string
	 */
	public static function get_default_menu_id() {
		$locations = get_nav_menu_locations();
		if ( ! empty( $locations['primary-menu'] ) ) {
			return (string) $locations['primary-menu'];
		}
		$menus = wp_get_nav_menus();
		if ( ! empty( $menus ) && ! is_wp_error( $menus ) ) {
			return (string) $menus[0]->term_id;
		}
		return '';
	}

	/**
	 * Get list of available WordPress navigation menus.
	 *
	 * @return array
	 */
	public static function get_menu_options() {
		$menus   = wp_get_nav_menus();
		$options = array(
			'' => esc_html__( '-- Select a WordPress Menu --', 'diviflow-mega-menu-builder' ),
		);

		if ( ! empty( $menus ) && ! is_wp_error( $menus ) ) {
			foreach ( $menus as $menu_obj ) {
				$options[ (string) $menu_obj->term_id ] = esc_html( $menu_obj->name );
			}
		}

		return $options;
	}

	/**
	 * Define settings modal fields.
	 *
	 * @return array
	 */
	public function get_fields() {
		$fields = array(
			'menu_id'                 => array(
				'label'           => esc_html__( 'Select Menu', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'basic_option',
				'options'         => self::get_menu_options(),
				'default'         => self::get_default_menu_id(),
				'description'     => sprintf(
					'<p class="description">%1$s. <a href="%2$s" target="_blank">%3$s</a>.</p>',
					esc_html__( 'Choose which WordPress navigation menu to render in this header', 'diviflow-mega-menu-builder' ),
					esc_url( admin_url( 'nav-menus.php' ) ),
					esc_html__( 'Manage Menus in WP Admin', 'diviflow-mega-menu-builder' )
				),
				'toggle_slug'     => 'main_content',
			),
			'menu_alignment'          => array(
				'label'           => esc_html__( 'Menu Alignment', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'layout',
				'options'         => array(
					'left'          => esc_html__( 'Left Aligned', 'diviflow-mega-menu-builder' ),
					'center'        => esc_html__( 'Centered', 'diviflow-mega-menu-builder' ),
					'right'         => esc_html__( 'Right Aligned', 'diviflow-mega-menu-builder' ),
					'space_between' => esc_html__( 'Space Between (Logo Left, Menu Right)', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'left',
				'tab_slug'        => 'advanced',
				'toggle_slug'     => 'layout',
			),
			'menu_items_gap'          => array(
				'label'           => esc_html__( 'Space Between Menu Items', 'diviflow-mega-menu-builder' ),
				'type'            => 'range',
				'option_category' => 'layout',
				'default'         => '24px',
				'default_unit'    => 'px',
				'range_settings'  => array(
					'min'  => '0',
					'max'  => '80',
					'step' => '2',
				),
				'tab_slug'        => 'advanced',
				'toggle_slug'     => 'layout',
				'mobile_options'  => true,
			),
			'logo'                    => array(
				'label'              => esc_html__( 'Logo Image', 'diviflow-mega-menu-builder' ),
				'type'               => 'upload',
				'option_category'    => 'basic_option',
				'upload_button_text' => esc_html__( 'Upload Logo', 'diviflow-mega-menu-builder' ),
				'choose_text'        => esc_html__( 'Choose Logo Image', 'diviflow-mega-menu-builder' ),
				'update_text'        => esc_html__( 'Set As Logo', 'diviflow-mega-menu-builder' ),
				'description'        => esc_html__( 'Upload a branding logo image to display alongside the navigation bar.', 'diviflow-mega-menu-builder' ),
				'toggle_slug'        => 'brand',
			),
			'logo_url'                => array(
				'label'           => esc_html__( 'Logo Link URL', 'diviflow-mega-menu-builder' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'description'     => esc_html__( 'Destination URL when clicking the logo. Leave empty to default to site homepage.', 'diviflow-mega-menu-builder' ),
				'toggle_slug'     => 'brand',
			),
			'logo_alt'                => array(
				'label'           => esc_html__( 'Logo Alt Text', 'diviflow-mega-menu-builder' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'description'     => esc_html__( 'Accessibility image alt attribute for the logo.', 'diviflow-mega-menu-builder' ),
				'toggle_slug'     => 'brand',
			),
			'logo_max_width'          => array(
				'label'          => esc_html__( 'Logo Max Width', 'diviflow-mega-menu-builder' ),
				'type'           => 'range',
				'default'        => '160px',
				'default_unit'   => 'px',
				'range_settings' => array(
					'min'  => '30',
					'max'  => '500',
					'step' => '5',
				),
				'tab_slug'       => 'advanced',
				'toggle_slug'    => 'layout',
				'mobile_options' => true,
			),
			'mega_trigger'            => array(
				'label'           => esc_html__( 'Dropdown Open Trigger', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'configuration',
				'options'         => array(
					'hover' => esc_html__( 'Hover (Mouseover)', 'diviflow-mega-menu-builder' ),
					'click' => esc_html__( 'Click / Tap', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'hover',
				'toggle_slug'     => 'mega_settings',
			),
			'mega_default_width'      => array(
				'label'           => esc_html__( 'Default Dropdown Width', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'layout',
				'options'         => array(
					'container' => esc_html__( 'Container Width (Grid Aligned)', 'diviflow-mega-menu-builder' ),
					'fullwidth' => esc_html__( 'Full Screen Width (100vw)', 'diviflow-mega-menu-builder' ),
					'custom'    => esc_html__( 'Custom Width', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'container',
				'toggle_slug'     => 'mega_settings',
			),
			'mega_custom_width'       => array(
				'label'          => esc_html__( 'Custom Dropdown Width', 'diviflow-mega-menu-builder' ),
				'type'           => 'range',
				'default'        => '960px',
				'default_unit'   => 'px',
				'range_settings' => array(
					'min'  => '300',
					'max'  => '1400',
					'step' => '10',
				),
				'show_if'        => array(
					'mega_default_width' => 'custom',
				),
				'toggle_slug'    => 'mega_settings',
			),
			'dropdown_animation'      => array(
				'label'           => esc_html__( 'Dropdown Animation', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'configuration',
				'options'         => array(
					'fade'  => esc_html__( 'Fade In', 'diviflow-mega-menu-builder' ),
					'slide' => esc_html__( 'Slide Down', 'diviflow-mega-menu-builder' ),
					'zoom'  => esc_html__( 'Zoom In', 'diviflow-mega-menu-builder' ),
					'none'  => esc_html__( 'None (Instant)', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'fade',
				'toggle_slug'     => 'mega_settings',
			),
			'show_cta_button'         => array(
				'label'           => esc_html__( 'Show Action (CTA) Button', 'diviflow-mega-menu-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array(
					'off' => esc_html__( 'No', 'diviflow-mega-menu-builder' ),
					'on'  => esc_html__( 'Yes', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'off',
				'toggle_slug'     => 'elements',
			),
			'cta_text'                => array(
				'label'           => esc_html__( 'Button Text', 'diviflow-mega-menu-builder' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'default'         => esc_html__( 'Get a Quote', 'diviflow-mega-menu-builder' ),
				'show_if'         => array(
					'show_cta_button' => 'on',
				),
				'toggle_slug'     => 'elements',
			),
			'cta_url'                 => array(
				'label'           => esc_html__( 'Button Link URL', 'diviflow-mega-menu-builder' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'default'         => '#',
				'show_if'         => array(
					'show_cta_button' => 'on',
				),
				'toggle_slug'     => 'elements',
			),
			'cta_target'              => array(
				'label'           => esc_html__( 'Button Link Target', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'basic_option',
				'options'         => array(
					'_self'  => esc_html__( 'In The Same Window', 'diviflow-mega-menu-builder' ),
					'_blank' => esc_html__( 'In A New Tab', 'diviflow-mega-menu-builder' ),
				),
				'default'         => '_self',
				'show_if'         => array(
					'show_cta_button' => 'on',
				),
				'toggle_slug'     => 'elements',
			),
			'show_search_icon'        => array(
				'label'           => esc_html__( 'Show Search Icon', 'diviflow-mega-menu-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array(
					'off' => esc_html__( 'No', 'diviflow-mega-menu-builder' ),
					'on'  => esc_html__( 'Yes', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'off',
				'toggle_slug'     => 'elements',
			),
			'show_cart_icon'          => array(
				'label'           => esc_html__( 'Show WooCommerce Cart Icon', 'diviflow-mega-menu-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array(
					'off' => esc_html__( 'No', 'diviflow-mega-menu-builder' ),
					'on'  => esc_html__( 'Yes', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'off',
				'toggle_slug'     => 'elements',
			),
			'show_badges'             => array(
				'label'           => esc_html__( 'Show Menu Badges', 'diviflow-mega-menu-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array(
					'on'  => esc_html__( 'Yes', 'diviflow-mega-menu-builder' ),
					'off' => esc_html__( 'No', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'on',
				'toggle_slug'     => 'elements',
			),
			'enable_mobile_menu'      => array(
				'label'           => esc_html__( 'Enable Responsive Mobile Menu', 'diviflow-mega-menu-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array(
					'on'  => esc_html__( 'Yes', 'diviflow-mega-menu-builder' ),
					'off' => esc_html__( 'No', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'on',
				'toggle_slug'     => 'mobile_menu',
			),
			'mobile_breakpoint'       => array(
				'label'           => esc_html__( 'Mobile Breakpoint', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'layout',
				'options'         => array(
					'980'  => esc_html__( 'Tablet (980px and below)', 'diviflow-mega-menu-builder' ),
					'767'  => esc_html__( 'Mobile Phone (767px and below)', 'diviflow-mega-menu-builder' ),
					'1024' => esc_html__( 'Small Desktop (1024px and below)', 'diviflow-mega-menu-builder' ),
				),
				'default'         => '980',
				'toggle_slug'     => 'mobile_menu',
			),
			'mobile_style'            => array(
				'label'           => esc_html__( 'Mobile Menu Presentation', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'layout',
				'options'         => array(
					'drawer'   => esc_html__( 'Slide-out Side Drawer', 'diviflow-mega-menu-builder' ),
					'dropdown' => esc_html__( 'Accordion Dropdown', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'drawer',
				'toggle_slug'     => 'mobile_menu',
			),
			'drawer_side'             => array(
				'label'           => esc_html__( 'Drawer Slide Direction', 'diviflow-mega-menu-builder' ),
				'type'            => 'select',
				'option_category' => 'layout',
				'options'         => array(
					'right'  => esc_html__( 'From Right', 'diviflow-mega-menu-builder' ),
					'left'   => esc_html__( 'From Left', 'diviflow-mega-menu-builder' ),
					'center' => esc_html__( 'Center Modal / Popup', 'diviflow-mega-menu-builder' ),
				),
				'default'         => 'right',
				'show_if'         => array(
					'mobile_style' => 'drawer',
				),
				'toggle_slug'     => 'mobile_menu',
			),
			'drawer_title'            => array(
				'label'           => esc_html__( 'Drawer Header Title', 'diviflow-mega-menu-builder' ),
				'type'            => 'text',
				'option_category' => 'basic_option',
				'default'         => esc_html__( 'Menu', 'diviflow-mega-menu-builder' ),
				'show_if'         => array(
					'mobile_style' => 'drawer',
				),
				'toggle_slug'     => 'mobile_menu',
			),
			'active_link_color'       => array(
				'label'          => esc_html__( 'Active Link Color', 'diviflow-mega-menu-builder' ),
				'type'           => 'color-alpha',
				'custom_color'   => true,
				'tab_slug'       => 'advanced',
				'toggle_slug'    => 'menu',
				'hover'          => 'tabs',
				'mobile_options' => true,
			),
			'hover_link_color'        => array(
				'label'        => esc_html__( 'Link Hover Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'menu',
			),
			'dropdown_top_offset'     => array(
				'label'           => esc_html__( 'Dropdown Distance (Top Offset)', 'diviflow-mega-menu-builder' ),
				'type'            => 'range',
				'option_category' => 'layout',
				'tab_slug'        => 'advanced',
				'toggle_slug'     => 'dropdown',
				'default'         => '6px',
				'default_unit'    => 'px',
				'allowed_units'   => array( 'px', '%', 'em', 'rem', 'vh' ),
				'range_settings'  => array(
					'min'  => '0',
					'max'  => '120',
					'step' => '1',
				),
				'mobile_options'  => true,
				'responsive'      => true,
				'description'     => esc_html__( 'Vertical distance between parent menu and dropdown.', 'diviflow-mega-menu-builder' ),
			),
			'dropdown_width'          => array(
				'label'           => esc_html__( 'Dropdown Width', 'diviflow-mega-menu-builder' ),
				'type'            => 'range',
				'option_category' => 'layout',
				'tab_slug'        => 'advanced',
				'toggle_slug'     => 'dropdown',
				'default'         => '240px',
				'default_unit'    => 'px',
				'allowed_units'   => array( 'px', '%', 'em', 'rem', 'vw' ),
				'range_settings'  => array(
					'min'  => '100',
					'max'  => '800',
					'step' => '5',
				),
				'mobile_options'  => true,
				'responsive'      => true,
				'description'     => esc_html__( 'Width for standard dropdown sub-menus.', 'diviflow-mega-menu-builder' ),
			),
			'dropdown_bg_color'       => array(
				'label'        => esc_html__( 'Dropdown Background Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'default'      => '#ffffff',
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'dropdown',
			),
			'dropdown_text_color'     => array(
				'label'        => esc_html__( 'Dropdown Link Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'dropdown',
			),
			'dropdown_border_radius'  => array(
				'label'          => esc_html__( 'Dropdown Border Radius', 'diviflow-mega-menu-builder' ),
				'type'           => 'range',
				'default'        => '8px',
				'default_unit'   => 'px',
				'range_settings' => array(
					'min'  => '0',
					'max'  => '40',
					'step' => '1',
				),
				'tab_slug'       => 'advanced',
				'toggle_slug'    => 'dropdown',
			),
			'cta_bg_color'            => array(
				'label'        => esc_html__( 'Button Background Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'default'      => '#0070e0',
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'cta_btn_style',
			),
			'cta_text_color'          => array(
				'label'        => esc_html__( 'Button Text Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'default'      => '#ffffff',
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'cta_btn_style',
			),
			'cta_border_radius'       => array(
				'label'          => esc_html__( 'Button Border Radius', 'diviflow-mega-menu-builder' ),
				'type'           => 'range',
				'default'        => '4px',
				'default_unit'   => 'px',
				'range_settings' => array(
					'min'  => '0',
					'max'  => '50',
					'step' => '1',
				),
				'tab_slug'       => 'advanced',
				'toggle_slug'    => 'cta_btn_style',
			),
			'mobile_menu_bg_color'    => array(
				'label'        => esc_html__( 'Mobile Menu Background', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'default'      => '#0e1115',
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'mobile_style',
			),
			'mobile_menu_text_color'  => array(
				'label'        => esc_html__( 'Mobile Menu Text Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'default'      => '#ffffff',
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'mobile_style',
			),
			'mobile_hamburger_color'  => array(
				'label'        => esc_html__( 'Hamburger Icon Color', 'diviflow-mega-menu-builder' ),
				'type'         => 'color-alpha',
				'custom_color' => true,
				'default'      => '#334155',
				'tab_slug'     => 'advanced',
				'toggle_slug'  => 'mobile_style',
			),
		);

		return $fields;
	}

	/**
	 * Render module output on frontend and visual builder.
	 *
	 * @param array  $attrs       Module attributes.
	 * @param string $content     Module content.
	 * @param string $render_slug Module slug.
	 * @return string Rendered HTML.
	 */
	public function render( $attrs, $content, $render_slug ) {
		$menu_id            = ! empty( $this->props['menu_id'] ) ? absint( $this->props['menu_id'] ) : absint( self::get_default_menu_id() );
		$menu_alignment     = ! empty( $this->props['menu_alignment'] ) ? sanitize_key( $this->props['menu_alignment'] ) : 'left';
		$menu_items_gap     = ! empty( $this->props['menu_items_gap'] ) ? sanitize_text_field( $this->props['menu_items_gap'] ) : '24px';
		$logo               = ! empty( $this->props['logo'] ) ? esc_url_raw( $this->props['logo'] ) : '';
		$logo_url           = ! empty( $this->props['logo_url'] ) ? esc_url_raw( $this->props['logo_url'] ) : home_url( '/' );
		$logo_alt           = ! empty( $this->props['logo_alt'] ) ? sanitize_text_field( $this->props['logo_alt'] ) : get_bloginfo( 'name' );
		$logo_max_width     = ! empty( $this->props['logo_max_width'] ) ? sanitize_text_field( $this->props['logo_max_width'] ) : '160px';
		$mega_trigger       = ! empty( $this->props['mega_trigger'] ) ? sanitize_key( $this->props['mega_trigger'] ) : 'hover';
		$mega_default_width = ! empty( $this->props['mega_default_width'] ) ? sanitize_key( $this->props['mega_default_width'] ) : 'container';
		$dropdown_animation = ! empty( $this->props['dropdown_animation'] ) ? sanitize_key( $this->props['dropdown_animation'] ) : 'fade';
		$show_cta_button    = ! empty( $this->props['show_cta_button'] ) && 'on' === $this->props['show_cta_button'];
		$cta_text           = ! empty( $this->props['cta_text'] ) ? sanitize_text_field( $this->props['cta_text'] ) : esc_html__( 'Get a Quote', 'diviflow-mega-menu-builder' );
		$cta_url            = ! empty( $this->props['cta_url'] ) ? esc_url_raw( $this->props['cta_url'] ) : '#';
		$cta_target         = ! empty( $this->props['cta_target'] ) ? sanitize_key( $this->props['cta_target'] ) : '_self';
		$show_search_icon   = ! empty( $this->props['show_search_icon'] ) && 'on' === $this->props['show_search_icon'];
		$show_cart_icon     = ! empty( $this->props['show_cart_icon'] ) && 'on' === $this->props['show_cart_icon'];
		$show_badges        = ! empty( $this->props['show_badges'] ) && 'off' !== $this->props['show_badges'];
		$enable_mobile_menu = ! empty( $this->props['enable_mobile_menu'] ) && 'off' !== $this->props['enable_mobile_menu'];
		$mobile_breakpoint  = ! empty( $this->props['mobile_breakpoint'] ) ? absint( $this->props['mobile_breakpoint'] ) : 980;
		$mobile_style       = ! empty( $this->props['mobile_style'] ) ? sanitize_key( $this->props['mobile_style'] ) : 'drawer';
		$drawer_side        = ! empty( $this->props['drawer_side'] ) ? sanitize_key( $this->props['drawer_side'] ) : 'right';
		$drawer_title       = ! empty( $this->props['drawer_title'] ) ? sanitize_text_field( $this->props['drawer_title'] ) : esc_html__( 'Menu', 'diviflow-mega-menu-builder' );

		// Ensure frontend scripts and styles are enqueued.
		Diviflow_MM_Assets::enqueue_frontend();

		// Apply dynamic CSS rules.
		$this->apply_custom_module_styles( $render_slug );

		// Outer classes.
		$wrapper_classes   = array();
		$wrapper_classes[] = 'df-mega-nav-module';
		$wrapper_classes[] = 'df-align-' . $menu_alignment;
		$wrapper_classes[] = 'df-trigger-' . $mega_trigger;
		$wrapper_classes[] = 'df-anim-' . $dropdown_animation;
		$wrapper_classes[] = 'df-breakpoint-' . $mobile_breakpoint;
		$wrapper_classes[] = 'df-mobile-style-' . $mobile_style;
		$wrapper_classes[] = 'df-drawer-pos-' . $drawer_side;
		if ( ! empty( $logo ) ) {
			$wrapper_classes[] = 'df-has-logo';
		}
		if ( ! $show_badges ) {
			$wrapper_classes[] = 'df-hide-badges';
		}

		$is_builder = ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) || is_admin();

		// Build Logo HTML.
		$logo_html = '';
		if ( ! empty( $logo ) ) {
			$logo_html = sprintf(
				'<div class="df-nav-logo-wrap" style="max-width: %1$s;">
					<a href="%2$s" class="df-nav-logo-link" rel="home">
						<img src="%3$s" alt="%4$s" class="df-nav-logo-img" />
					</a>
				</div>',
				esc_attr( $logo_max_width ),
				esc_url( $logo_url ),
				esc_url( $logo ),
				esc_attr( $logo_alt )
			);
		}

		// Build Nav Menu HTML.
		$nav_menu_html = '';
		if ( ! empty( $menu_id ) ) {
			$nav_args = array(
				'menu'            => $menu_id,
				'container'       => 'nav',
				'container_class' => 'df-nav-menu-container',
				'menu_class'      => 'df-nav-menu',
				'echo'            => false,
				'fallback_cb'     => false,
			);
			$nav_menu_html = wp_nav_menu( $nav_args );
		}

		// If no menu chosen and in builder preview, display helpful guidance box.
		if ( empty( $nav_menu_html ) && $is_builder ) {
			$nav_menu_html = sprintf(
				'<div class="df-builder-placeholder">
					<div class="df-builder-placeholder-icon"><span class="dashicons dashicons-menu-alt3"></span></div>
					<div class="df-builder-placeholder-content">
						<strong>%1$s</strong>
						<p>%2$s</p>
					</div>
				</div>',
				esc_html__( 'Diviflow Mega Menu Builder', 'diviflow-mega-menu-builder' ),
				esc_html__( 'Please select a WordPress Menu in the module Content settings to display your navigation and mega menus.', 'diviflow-mega-menu-builder' )
			);
		}

		// Build CTA Button HTML.
		$cta_html        = '';
		$mobile_cta_html = '';
		if ( $show_cta_button && ! empty( $cta_text ) ) {
			$cta_html = sprintf(
				'<div class="df-nav-element df-cta-wrap">
					<a href="%1$s" class="df-cta-button" target="%2$s">%3$s</a>
				</div>',
				esc_url( $cta_url ),
				esc_attr( $cta_target ),
				esc_html( $cta_text )
			);
			$mobile_cta_html = sprintf(
				'<div class="df-drawer-cta">
					<a href="%1$s" class="df-cta-button df-cta-fullwidth" target="%2$s">%3$s</a>
				</div>',
				esc_url( $cta_url ),
				esc_attr( $cta_target ),
				esc_html( $cta_text )
			);
		}

		// Build Search Icon & Form.
		$search_html = '';
		if ( $show_search_icon ) {
			$search_html = sprintf(
				'<div class="df-nav-element df-search-wrap">
					<button type="button" class="df-search-toggle" aria-label="%1$s">
						<svg class="df-icon-svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					</button>
					<div class="df-search-popup" role="dialog" aria-hidden="true">
						<form role="search" method="get" class="df-search-form" action="%2$s">
							<input type="search" class="df-search-input" placeholder="%3$s" name="s" />
							<button type="submit" class="df-search-submit" aria-label="%4$s">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
							</button>
						</form>
					</div>
				</div>',
				esc_attr__( 'Open search form', 'diviflow-mega-menu-builder' ),
				esc_url( home_url( '/' ) ),
				esc_attr__( 'Search &hellip;', 'diviflow-mega-menu-builder' ),
				esc_attr__( 'Search', 'diviflow-mega-menu-builder' )
			);
		}

		// Build WooCommerce Cart Icon.
		$cart_html = '';
		if ( $show_cart_icon && class_exists( 'WooCommerce' ) && WC()->cart ) {
			$cart_count = WC()->cart->get_cart_contents_count();
			$cart_url   = wc_get_cart_url();
			$cart_html  = sprintf(
				'<div class="df-nav-element df-cart-wrap">
					<a href="%1$s" class="df-cart-toggle" aria-label="%2$s">
						<svg class="df-icon-svg" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
						<span class="df-cart-count %3$s">%4$d</span>
					</a>
				</div>',
				esc_url( $cart_url ),
				esc_attr__( 'View Shopping Cart', 'diviflow-mega-menu-builder' ),
				$cart_count > 0 ? 'df-cart-has-items' : 'df-cart-empty',
				absint( $cart_count )
			);
		}

		// Build Mobile Hamburger Toggle Button.
		$hamburger_html = '';
		if ( $enable_mobile_menu ) {
			$hamburger_html = sprintf(
				'<button type="button" class="df-mobile-toggle" aria-label="%1$s" aria-expanded="false">
					<span class="df-hamburger-box">
						<span class="df-hamburger-line line-1"></span>
						<span class="df-hamburger-line line-2"></span>
						<span class="df-hamburger-line line-3"></span>
					</span>
				</button>',
				esc_attr__( 'Toggle Mobile Navigation', 'diviflow-mega-menu-builder' )
			);
		}

		// Build Off-Canvas Mobile Drawer.
		$drawer_html = '';
		if ( $enable_mobile_menu ) {
			$drawer_html = sprintf(
				'<div class="df-mobile-drawer df-drawer-%1$s" aria-hidden="true" role="dialog">
					<div class="df-drawer-header">
						<span class="df-drawer-title">%2$s</span>
						<button type="button" class="df-drawer-close" aria-label="%3$s">&times;</button>
					</div>
					<div class="df-drawer-content">
						%4$s
						%5$s
					</div>
				</div>
				<div class="df-drawer-overlay" aria-hidden="true"></div>',
				esc_attr( $drawer_side ),
				esc_html( $drawer_title ),
				esc_attr__( 'Close navigation menu', 'diviflow-mega-menu-builder' ),
				$nav_menu_html,
				$mobile_cta_html
			);
		}

		// Assemble final component output.
		$output  = sprintf(
			'<div class="df-mega-nav-module %1$s" data-breakpoint="%2$d" data-style="%3$s" data-drawer-side="%4$s">
				<div class="df-menu-inner-container">
					%5$s
					<div class="df-menu-navigation-area df-desktop-nav">
						%6$s
					</div>
					<div class="df-menu-elements-area">
						%7$s
						%8$s
						%9$s
						%10$s
					</div>
				</div>
				%11$s
			</div>',
			esc_attr( implode( ' ', $wrapper_classes ) ),
			absint( $mobile_breakpoint ),
			esc_attr( $mobile_style ),
			esc_attr( $drawer_side ),
			$logo_html,
			$nav_menu_html,
			$cta_html,
			$search_html,
			$cart_html,
			$hamburger_html,
			$drawer_html
		);

		return $this->_render_module_wrapper( $output, $render_slug );
	}

	/**
	 * Generate and apply inline CSS styles for this module instance.
	 *
	 * @param string $render_slug Module render slug.
	 * @return void
	 */
	protected function apply_custom_module_styles( $render_slug ) {
		$main_selector = $this->main_css_element;

		// Active Link Color.
		if ( ! empty( $this->props['active_link_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-nav-menu > li.current-menu-item > a, {$main_selector} .df-nav-menu > li.current_page_item > a",
					'declaration' => sprintf( 'color: %1$s !important;', esc_html( $this->props['active_link_color'] ) ),
				)
			);
		}

		// Hover Link Color.
		if ( ! empty( $this->props['hover_link_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-nav-menu > li:hover > a",
					'declaration' => sprintf( 'color: %1$s !important;', esc_html( $this->props['hover_link_color'] ) ),
				)
			);
		}

		// Items Spacing Gap.
		if ( ! empty( $this->props['menu_items_gap'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-nav-menu",
					'declaration' => sprintf( 'gap: %1$s;', esc_html( $this->props['menu_items_gap'] ) ),
				)
			);
		}

		// Dropdown Background (scoped to desktop nav so mobile drawer remains themed).
		if ( ! empty( $this->props['dropdown_bg_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-desktop-nav .df-mega-menu-wrapper, {$main_selector} .df-desktop-nav .sub-menu",
					'declaration' => sprintf( 'background-color: %1$s !important;', esc_html( $this->props['dropdown_bg_color'] ) ),
				)
			);
		}

		// Dropdown Text Color.
		if ( ! empty( $this->props['dropdown_text_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-desktop-nav .sub-menu li a",
					'declaration' => sprintf( 'color: %1$s !important;', esc_html( $this->props['dropdown_text_color'] ) ),
				)
			);
		}

		// Dropdown Border Radius.
		if ( ! empty( $this->props['dropdown_border_radius'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-desktop-nav .df-mega-menu-wrapper, {$main_selector} .df-desktop-nav .sub-menu",
					'declaration' => sprintf( 'border-radius: %1$s;', esc_html( $this->props['dropdown_border_radius'] ) ),
				)
			);
		}

		// Dropdown Top Offset.
		$dropdown_top_offset = et_pb_responsive_options()->get_property_values( $this->props, 'dropdown_top_offset' );
		if ( ! empty( $dropdown_top_offset['desktop'] ) ) {
			et_pb_responsive_options()->generate_responsive_css(
				$dropdown_top_offset,
				"{$main_selector} .df-desktop-nav .df-mega-menu-wrapper, {$main_selector} .df-desktop-nav ul.sub-menu",
				'margin-top',
				$render_slug
			);
		}

		// Dropdown Width.
		$dropdown_width = et_pb_responsive_options()->get_property_values( $this->props, 'dropdown_width' );
		if ( ! empty( $dropdown_width['desktop'] ) ) {
			et_pb_responsive_options()->generate_responsive_css(
				$dropdown_width,
				"{$main_selector} .df-desktop-nav ul.sub-menu",
				'width',
				$render_slug
			);
		}

		// Hamburger Icon Color.
		if ( ! empty( $this->props['mobile_hamburger_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-mobile-toggle .df-hamburger-line",
					'declaration' => sprintf( 'background-color: %1$s !important;', esc_html( $this->props['mobile_hamburger_color'] ) ),
				)
			);
		}

		// Mobile Menu Background.
		if ( ! empty( $this->props['mobile_menu_bg_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-mobile-nav-panel, {$main_selector}.df-breakpoint-active .df-nav-menu-container, {$main_selector} .df-mobile-drawer",
					'declaration' => sprintf( 'background-color: %1$s !important;', esc_html( $this->props['mobile_menu_bg_color'] ) ),
				)
			);
		}

		// Mobile Menu Text Color.
		if ( ! empty( $this->props['mobile_menu_text_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector}.df-breakpoint-active .df-nav-menu li a, {$main_selector} .df-mobile-drawer, {$main_selector} .df-mobile-drawer a, {$main_selector} .df-mobile-drawer .df-drawer-title, {$main_selector} .df-mobile-drawer .df-drawer-close",
					'declaration' => sprintf( 'color: %1$s !important;', esc_html( $this->props['mobile_menu_text_color'] ) ),
				)
			);
		}

		// CTA Button Custom Styles.
		if ( ! empty( $this->props['cta_bg_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-cta-button",
					'declaration' => sprintf( 'background-color: %1$s !important;', esc_html( $this->props['cta_bg_color'] ) ),
				)
			);
		}

		if ( ! empty( $this->props['cta_text_color'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-cta-button",
					'declaration' => sprintf( 'color: %1$s !important;', esc_html( $this->props['cta_text_color'] ) ),
				)
			);
		}

		if ( ! empty( $this->props['cta_border_radius'] ) ) {
			ET_Builder_Element::set_style(
				$render_slug,
				array(
					'selector'    => "{$main_selector} .df-cta-button",
					'declaration' => sprintf( 'border-radius: %1$s !important;', esc_html( $this->props['cta_border_radius'] ) ),
				)
			);
		}

		// Compile Custom CSS fields from Advanced tab.
		$custom_css_map = array(
			'custom_css_main_element'       => $main_selector,
			'custom_css_before'             => "{$main_selector}:before",
			'custom_css_after'              => "{$main_selector}:after",
			'custom_css_top_level_link'     => "{$main_selector} .df-nav-menu > li > a",
			'custom_css_active_link'        => "{$main_selector} .df-nav-menu > li.current-menu-item > a, {$main_selector} .df-nav-menu > li.current_page_item > a",
			'custom_css_mega_panel'         => "{$main_selector} .df-mega-menu-wrapper",
			'custom_css_standard_dropdown'  => "{$main_selector} ul.sub-menu",
			'custom_css_mobile_toggle_btn'  => "{$main_selector} .df-mobile-toggle",
			'custom_css_mobile_menu_drawer' => "{$main_selector} .df-mobile-drawer, {$main_selector} .df-mobile-nav-panel",
		);

		foreach ( $custom_css_map as $prop_name => $target_selector ) {
			if ( ! empty( $this->props[ $prop_name ] ) ) {
				$css_code = trim( wp_strip_all_tags( $this->props[ $prop_name ] ) );
				if ( '' !== $css_code ) {
					ET_Builder_Element::set_style(
						$render_slug,
						array(
							'selector'    => $target_selector,
							'declaration' => $css_code,
						)
					);
				}
			}
		}

		// Custom CSS Free-form (Custom CSS code entered in Divi 5 / Advanced tab).
		if ( ! empty( $this->props['custom_css_free_form'] ) ) {
			$raw_free_form = trim( wp_strip_all_tags( $this->props['custom_css_free_form'] ) );
			if ( '' !== $raw_free_form ) {
				ET_Builder_Element::set_style(
					$render_slug,
					array(
						'selector'    => $main_selector,
						'declaration' => $raw_free_form,
					)
				);
			}
		}
	}
}
