<?php
/**
 * Diviflow Mega Menu - Native Divi 5 Module Handler.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

namespace Diviflow\Modules\MegaMenu;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use ET\Builder\Packages\ModuleLibrary\ModuleRegistration;
use ET\Builder\Packages\Module\Module;
use ET\Builder\FrontEnd\BlockParser\BlockParserStore;

/**
 * Native Divi 5 Module Class.
 */
class Diviflow_MM_Module_D5 {

	/**
	 * Register the native Divi 5 module in WordPress and Divi's Module Library.
	 *
	 * @return void
	 */
	public static function register() {
		$metadata_dir = plugin_dir_path( __FILE__ ) . 'diviflow-mega-menu';

		if ( class_exists( '\ET\Builder\Packages\ModuleLibrary\ModuleRegistration' ) ) {
			ModuleRegistration::register_module(
				$metadata_dir,
				[
					'render_callback' => [ self::class, 'render_callback' ],
				]
			);
		}
	}

	/**
	 * Front-end render callback for Divi 5 block module.
	 *
	 * @param array     $attrs                       Block attributes saved by VB.
	 * @param string    $content                     Rendered inner blocks.
	 * @param \WP_Block $block                       Parsed block object.
	 * @param object    $elements                    ModuleElements instance.
	 * @param array     $_default_printed_style_attrs Default style attributes.
	 * @return string Rendered HTML.
	 */
	public static function render_callback( $attrs, $content, $block, $elements = null, $_default_printed_style_attrs = [] ) {
		// Enqueue frontend scripts & styles.
		\Diviflow_MM_Assets::enqueue_frontend();

		// Extract attributes from Divi 5 schema.
		$menu_id = $attrs['menu']['advanced']['menuId']['desktop']['value'] ?? $attrs['menu_id'] ?? '';
		if ( empty( $menu_id ) ) {
			// Fallback: pick the first available WordPress nav menu.
			$menus = wp_get_nav_menus();
			if ( ! empty( $menus ) ) {
				$menu_id = $menus[0]->term_id;
			}
		}

		$show_cta_val   = $attrs['cta']['advanced']['showCta']['desktop']['value'] ?? $attrs['show_cta'] ?? 'on';
		$show_cta       = 'off' !== $show_cta_val && false !== $show_cta_val;

		$cta_text       = $attrs['cta']['advanced']['ctaText']['desktop']['value'] ?? $attrs['cta_text'] ?? 'Get a Quote';
		$cta_url        = $attrs['cta']['advanced']['ctaUrl']['desktop']['value'] ?? $attrs['cta_url'] ?? '#';
		$cta_target_val = $attrs['cta']['advanced']['ctaTarget']['desktop']['value'] ?? $attrs['cta_target'] ?? 'off';
		$cta_target     = ( 'on' === $cta_target_val || '_blank' === $cta_target_val ) ? '_blank' : '_self';

		$cta_use_icon   = $attrs['cta']['advanced']['ctaUseIcon']['desktop']['value'] ?? 'off';
		$cta_icon       = $attrs['cta']['advanced']['ctaIcon']['desktop']['value'] ?? 'arrow-right';
		$cta_placement  = $attrs['cta']['advanced']['ctaIconPlacement']['desktop']['value'] ?? 'right';
		$cta_hover_only = $attrs['cta']['advanced']['ctaIconOnHover']['desktop']['value'] ?? 'off';
		$cta_icon_color = $attrs['cta']['decoration']['ctaIconColor']['desktop']['value'] ?? '';

		$drawer_title        = $attrs['drawer']['advanced']['drawerTitle']['desktop']['value'] ?? $attrs['drawer_title'] ?? 'Menu';
		$drawer_pos          = $attrs['drawer']['advanced']['drawerPosition']['desktop']['value'] ?? $attrs['drawer_position'] ?? 'right';
		$drawer_pos_tablet   = $attrs['drawer']['advanced']['drawerPosition']['tablet']['value'] ?? '';
		$drawer_pos_phone    = $attrs['drawer']['advanced']['drawerPosition']['phone']['value'] ?? '';
		$drawer_width        = $attrs['drawer']['advanced']['drawerWidth']['desktop']['value'] ?? '';
		$drawer_width_tablet = $attrs['drawer']['advanced']['drawerWidth']['tablet']['value'] ?? '';
		$drawer_width_phone  = $attrs['drawer']['advanced']['drawerWidth']['phone']['value'] ?? '';

		$show_logo_val  = $attrs['logo']['advanced']['showLogo']['desktop']['value'] ?? 'on';
		$logo_type      = $attrs['logo']['advanced']['logoType']['desktop']['value'] ?? 'text';
		$logo_text      = $attrs['logo']['advanced']['logoText']['desktop']['value'] ?? 'Your Brand';
		$logo_img       = $attrs['logo']['advanced']['logoImage']['desktop']['value']['src'] ?? $attrs['logo']['advanced']['logoImage']['desktop']['value'] ?? '';
		$logo_url       = $attrs['logo']['advanced']['logoUrl']['desktop']['value'] ?? home_url( '/' );
		$logo_width     = $attrs['logo']['advanced']['logoWidth']['desktop']['value'] ?? '';
		$logo_radius    = $attrs['logo']['advanced']['logoBorderRadius']['desktop']['value'] ?? '';

		$item_gap        = $attrs['menu']['advanced']['itemGap']['desktop']['value'] ?? '26px';
		$item_gap_tablet = $attrs['menu']['advanced']['itemGap']['tablet']['value'] ?? '';
		$item_gap_phone  = $attrs['menu']['advanced']['itemGap']['phone']['value'] ?? '';
		$menu_alignment  = $attrs['menu']['advanced']['menuAlignment']['desktop']['value'] ?? $attrs['menu_alignment'] ?? 'left';

		$dp = $attrs['dropdown']['advanced'] ?? [];
		$dropdown_top_offset        = $dp['topOffset']['desktop']['value'] ?? '';
		$dropdown_top_offset_tablet = $dp['topOffset']['tablet']['value'] ?? '';
		$dropdown_top_offset_phone  = $dp['topOffset']['phone']['value'] ?? '';
		$dropdown_animation         = $dp['animation']['desktop']['value'] ?? 'fade';
		$dropdown_width             = $dp['width']['desktop']['value'] ?? '';
		$dropdown_max_width         = $dp['maxWidth']['desktop']['value'] ?? '';
		$dropdown_max_height        = $dp['maxHeight']['desktop']['value'] ?? '';
		$dropdown_text_align  = $dp['textAlign']['desktop']['value'] ?? 'left';
		$dropdown_text_color  = $dp['textColor']['desktop']['value'] ?? '';
		$dropdown_text_hover  = $dp['textHoverColor']['desktop']['value'] ?? '';
		$dropdown_font_size   = $dp['fontSize']['desktop']['value'] ?? '';
		$dropdown_font_weight = $dp['fontWeight']['desktop']['value'] ?? '';
		$dropdown_bg_color    = $dp['bgColor']['desktop']['value'] ?? '';
		$dropdown_radius      = $dp['borderRadius']['desktop']['value'] ?? '';
		$dropdown_border_w    = $dp['borderWidth']['desktop']['value'] ?? '';
		$dropdown_border_col  = $dp['borderColor']['desktop']['value'] ?? '';
		$dropdown_shadow      = $dp['boxShadow']['desktop']['value'] ?? 'medium';
		$dropdown_ind_show    = $dp['dropdownIndicatorShow']['desktop']['value'] ?? 'on';
		$dropdown_menu_icon   = $dp['dropdownMenuIcon']['desktop']['value'] ?? $dp['dropdownIndicatorIcon']['desktop']['value'] ?? 'chevron';
		$dropdown_ind_size    = $dp['dropdownMenuIconSize']['desktop']['value'] ?? $dp['dropdownIndicatorSize']['desktop']['value'] ?? '';
		$dropdown_ind_color   = $dp['dropdownMenuIconColor']['desktop']['value'] ?? $dp['dropdownIndicatorColor']['desktop']['value'] ?? '';
		$dropdown_ind_hover   = $dp['dropdownMenuIconHoverColor']['desktop']['value'] ?? $dp['dropdownIndicatorHoverColor']['desktop']['value'] ?? '';

		$dpi = $attrs['dropdownItems']['advanced'] ?? [];
		$item_divider_show    = $dpi['itemDividerShow']['desktop']['value'] ?? 'off';
		$item_divider_color   = $dpi['itemDividerColor']['desktop']['value'] ?? '';
		$item_divider_style   = $dpi['itemDividerStyle']['desktop']['value'] ?? 'solid';
		$item_divider_width   = $dpi['itemDividerWidth']['desktop']['value'] ?? '1px';
		$item_icon_show       = $dpi['itemIconShow']['desktop']['value'] ?? 'off';
		$item_icon            = $dpi['itemIcon']['desktop']['value'] ?? '';
		$item_icon_color      = $dpi['itemIconColor']['desktop']['value'] ?? '';
		$item_icon_hover      = $dpi['itemIconColor']['hover']['value'] ?? $dpi['itemIconHoverColor']['desktop']['value'] ?? '';
		$item_icon_size       = $dpi['itemIconSize']['desktop']['value'] ?? '';
		$item_icon_placement  = $dpi['itemIconPlacement']['desktop']['value'] ?? 'right';
		$item_padding         = $dpi['itemPadding']['desktop']['value'] ?? '';

		$mob = $attrs['mobileMenu']['advanced'] ?? [];
		$mobile_icon_closed       = $mob['mobileIconClosed']['desktop']['value'] ?? '&#x61;';
		$mobile_icon_closed_color = $mob['mobileIconClosedColor']['desktop']['value'] ?? '';
		$mobile_icon_closed_hover = $mob['mobileIconClosedColor']['hover']['value'] ?? '';
		$mobile_icon_closed_size  = $mob['mobileIconClosedSize']['desktop']['value'] ?? '';
		$mobile_icon_open         = $mob['mobileIconOpen']['desktop']['value'] ?? '&#x4d;';
		$mobile_icon_open_color   = $mob['mobileIconOpenColor']['desktop']['value'] ?? '';
		$mobile_icon_open_hover   = $mob['mobileIconOpenColor']['hover']['value'] ?? '';
		$mobile_icon_open_size    = $mob['mobileIconOpenSize']['desktop']['value'] ?? '';

		$mob_menu_bg        = $mob['mobileMenuBgColor']['desktop']['value'] ?? '';
		$mob_menu_text      = $mob['mobileMenuTextColor']['desktop']['value'] ?? '';
		$mob_menu_active    = $mob['mobileMenuTextActiveColor']['desktop']['value'] ?? '';
		$mob_submenu_bg     = $mob['mobileSubmenuBgColor']['desktop']['value'] ?? '';
		$mob_submenu_text   = $mob['mobileSubmenuTextColor']['desktop']['value'] ?? '';
		$mob_submenu_hover  = $mob['mobileSubmenuTextHoverColor']['desktop']['value'] ?? '';
		$mob_title_color    = $mob['mobileDrawerTitleColor']['desktop']['value'] ?? '';
		$mob_close_color    = $mob['mobileDrawerCloseColor']['desktop']['value'] ?? '';

		$options = [
			'menu_id'                        => $menu_id,
			'show_logo'                      => $show_logo_val,
			'logo_type'                      => $logo_type,
			'logo_text'                      => $logo_text,
			'logo'                           => $logo_img,
			'logo_url'                       => $logo_url,
			'logo_max_width'                 => $logo_width,
			'logo_border_radius'             => $logo_radius,
			'item_gap'                       => $item_gap,
			'item_gap_tablet'                => $item_gap_tablet,
			'item_gap_phone'                 => $item_gap_phone,
			'menu_alignment'                 => $menu_alignment,
			'mega_trigger'                   => 'hover',
			'dropdown_animation'             => $dropdown_animation,
			'dropdown_top_offset'            => $dropdown_top_offset,
			'dropdown_top_offset_tablet'     => $dropdown_top_offset_tablet,
			'dropdown_top_offset_phone'      => $dropdown_top_offset_phone,
			'dropdown_width'                 => $dropdown_width,
			'dropdown_max_width'             => $dropdown_max_width,
			'dropdown_max_height'            => $dropdown_max_height,
			'dropdown_text_align'            => $dropdown_text_align,
			'dropdown_text_color'            => $dropdown_text_color,
			'dropdown_text_hover_color'      => $dropdown_text_hover,
			'dropdown_font_size'             => $dropdown_font_size,
			'dropdown_font_weight'           => $dropdown_font_weight,
			'dropdown_bg_color'              => $dropdown_bg_color,
			'dropdown_border_radius'         => $dropdown_radius,
			'dropdown_border_width'          => $dropdown_border_w,
			'dropdown_border_color'          => $dropdown_border_col,
			'dropdown_box_shadow'            => $dropdown_shadow,
			'dropdown_indicator_show'        => $dropdown_ind_show,
			'dropdown_menu_icon'             => $dropdown_menu_icon,
			'dropdown_indicator_icon'        => $dropdown_menu_icon,
			'dropdown_indicator_size'        => $dropdown_ind_size,
			'dropdown_indicator_color'       => $dropdown_ind_color,
			'dropdown_indicator_hover_color' => $dropdown_ind_hover,
			'dropdown_item_divider_show'     => $item_divider_show,
			'dropdown_item_divider_color'    => $item_divider_color,
			'dropdown_item_divider_style'    => $item_divider_style,
			'dropdown_item_divider_width'    => $item_divider_width,
			'dropdown_item_icon_show'        => $item_icon_show,
			'dropdown_item_icon'             => $item_icon,
			'dropdown_item_icon_color'       => $item_icon_color,
			'dropdown_item_icon_hover_color' => $item_icon_hover,
			'dropdown_item_icon_size'        => $item_icon_size,
			'dropdown_item_icon_placement'   => $item_icon_placement,
			'dropdown_item_padding'          => $item_padding,
			'mobile_icon_closed'             => $mobile_icon_closed,
			'mobile_icon_closed_color'       => $mobile_icon_closed_color,
			'mobile_icon_closed_hover'       => $mobile_icon_closed_hover,
			'mobile_icon_closed_size'        => $mobile_icon_closed_size,
			'mobile_icon_open'               => $mobile_icon_open,
			'mobile_icon_open_color'         => $mobile_icon_open_color,
			'mobile_icon_open_hover'         => $mobile_icon_open_hover,
			'mobile_icon_open_size'          => $mobile_icon_open_size,
			'show_cta_button'                => $show_cta,
			'cta_text'                       => $cta_text,
			'cta_url'                        => $cta_url,
			'cta_target'                     => $cta_target,
			'cta_use_icon'                   => $cta_use_icon,
			'cta_icon'                       => $cta_icon,
			'cta_icon_color'                 => $cta_icon_color,
			'cta_icon_placement'             => $cta_placement,
			'cta_icon_on_hover'              => $cta_hover_only,
			'show_search_icon'               => false,
			'show_cart_icon'                 => false,
			'show_badges'                    => true,
			'enable_mobile_menu'             => true,
			'mobile_breakpoint'              => 980,
			'mobile_style'                   => 'drawer',
			'drawer_side'                    => $drawer_pos,
			'drawer_side_tablet'             => $drawer_pos_tablet,
			'drawer_side_phone'              => $drawer_pos_phone,
			'drawer_width'                   => $drawer_width,
			'drawer_width_tablet'            => $drawer_width_tablet,
			'drawer_width_phone'             => $drawer_width_phone,
			'drawer_title'                   => $drawer_title,
			'mobile_menu_bg_color'           => $mob_menu_bg,
			'mobile_menu_text_color'         => $mob_menu_text,
			'mobile_menu_text_active_color'  => $mob_menu_active,
			'mobile_submenu_bg_color'        => $mob_submenu_bg,
			'mobile_submenu_text_color'      => $mob_submenu_text,
			'mobile_submenu_text_hover_color'=> $mob_submenu_hover,
			'mobile_drawer_title_color'      => $mob_title_color,
			'mobile_drawer_close_color'      => $mob_close_color,
		];

		// Compile and inject custom CSS if configured in the module's Advanced tab.
		$order_index     = $block->parsed_block['orderIndex'] ?? 0;
		$order_class     = 'df-mega-menu-module_' . $order_index;
		$custom_css      = self::generate_custom_css( $attrs['css'] ?? [], '.' . $order_class );
		$custom_css_html = ! empty( $custom_css )
			? '<style class="df-custom-css-' . esc_attr( $order_class ) . '">' . $custom_css . '</style>'
			: '';

		$inner_html = \Diviflow_MM_Renderer::render_mega_nav( $options ) . $custom_css_html;

		if ( class_exists( '\ET\Builder\Packages\Module\Module' ) && isset( $block->parsed_block['id'] ) ) {
			$parent = isset( $block->parsed_block['storeInstance'] )
				? BlockParserStore::get_parent( $block->parsed_block['id'], $block->parsed_block['storeInstance'] )
				: null;

			$style_component = ( $elements && method_exists( $elements, 'style_components' ) )
				? $elements->style_components( [ 'attrName' => 'module' ] )
				: '';

			return Module::render(
				[
					'orderIndex'          => $block->parsed_block['orderIndex'] ?? 0,
					'storeInstance'       => $block->parsed_block['storeInstance'] ?? null,
					'attrs'               => $attrs,
					'id'                  => $block->parsed_block['id'],
					'elements'            => $elements,
					'name'                => $block->block_type->name,
					'moduleCategory'      => $block->block_type->category,
					'stylesComponent'     => [ self::class, 'module_styles' ],
					'parentId'            => $parent->id ?? '',
					'parentName'          => $parent->blockName ?? '',
					'children'            => $style_component . $inner_html,
				]
			);
		}

		return $inner_html;
	}

	/**
	 * Custom CSS fields for Diviflow Mega Menu module.
	 *
	 * @return array
	 */
	public static function custom_css(): array {
		$registered = class_exists( '\WP_Block_Type_Registry' )
			? \WP_Block_Type_Registry::get_instance()->get_registered( 'diviflow/mega-menu' )
			: null;

		if ( $registered && ! empty( $registered->customCssFields ) ) {
			return (array) $registered->customCssFields;
		}

		return [
			'menuLink'          => [
				'subName'        => 'menuLink',
				'selectorSuffix' => ' .df-nav-menu li a',
				'label'          => 'Menu Link',
			],
			'activeMenuLink'    => [
				'subName'        => 'activeMenuLink',
				'selectorSuffix' => ' .df-nav-menu li.current-menu-item a',
				'label'          => 'Active Menu Link',
			],
			'dropdownContainer' => [
				'subName'        => 'dropdownContainer',
				'selectorSuffix' => ' .sub-menu, {{selector}} .df-mega-menu-wrapper',
				'label'          => 'Dropdown Menu Container',
			],
			'dropdownLinks'     => [
				'subName'        => 'dropdownLinks',
				'selectorSuffix' => ' .sub-menu a',
				'label'          => 'Dropdown Menu Links',
			],
			'mobileToggle'      => [
				'subName'        => 'mobileToggle',
				'selectorSuffix' => ' .df-mobile-toggle',
				'label'          => 'Mobile Menu Toggle',
			],
			'mobileDrawer'      => [
				'subName'        => 'mobileDrawer',
				'selectorSuffix' => ' .df-mobile-drawer',
				'label'          => 'Mobile Menu Drawer',
			],
			'ctaButton'         => [
				'subName'        => 'ctaButton',
				'selectorSuffix' => ' .df-cta-button',
				'label'          => 'CTA Button',
			],
		];
	}

	/**
	 * Sanitize a block of CSS declarations entered in the module's Custom CSS fields.
	 *
	 * @param mixed $css_code Raw CSS declarations.
	 * @return string
	 */
	public static function sanitize_css_code( $css_code ): string {
		// Strip markup and any '<' so user CSS can never close the <style> tag it is printed in.
		$css_code = wp_strip_all_tags( (string) $css_code );
		$css_code = str_replace( array( '<', '{', '}' ), '', $css_code );
		return trim( $css_code );
	}

	/**
	 * Build scoped custom CSS from the module's Advanced > Custom CSS fields.
	 *
	 * @param array  $css_attr   CSS attribute values.
	 * @param string $module_sel Module selector.
	 * @return string
	 */
	public static function generate_custom_css( $css_attr, $module_sel = '.df-mega-menu-module' ): string {
		if ( empty( $css_attr ) || ! is_array( $css_attr ) ) {
			return '';
		}

		$field_suffixes = [
			'mainElement'       => '',
			'before'            => '::before',
			'after'             => '::after',
			'menuLink'          => ' .df-nav-menu li a',
			'activeMenuLink'    => ' .df-nav-menu li.current-menu-item a',
			'dropdownContainer' => ' .sub-menu, ' . $module_sel . ' .df-mega-menu-wrapper',
			'dropdownLinks'     => ' .sub-menu a',
			'mobileToggle'      => ' .df-mobile-toggle',
			'mobileDrawer'      => ' .df-mobile-drawer',
			'ctaButton'         => ' .df-cta-button',
		];

		$output = '';

		// Desktop / Default
		$desktop_vals = $css_attr['desktop']['value'] ?? [];
		if ( is_array( $desktop_vals ) ) {
			foreach ( $desktop_vals as $field_key => $css_code ) {
				if ( ! empty( trim( (string) $css_code ) ) ) {
					$suffix   = $field_suffixes[ $field_key ] ?? '';
					$selector = $module_sel . $suffix;
					$output  .= $selector . ' { ' . self::sanitize_css_code( $css_code ) . " }\n";
				}
			}
		}

		// Tablet
		$tablet_vals = $css_attr['tablet']['value'] ?? [];
		if ( is_array( $tablet_vals ) ) {
			$tablet_css = '';
			foreach ( $tablet_vals as $field_key => $css_code ) {
				if ( ! empty( trim( (string) $css_code ) ) ) {
					$suffix     = $field_suffixes[ $field_key ] ?? '';
					$selector   = $module_sel . $suffix;
					$tablet_css .= $selector . ' { ' . self::sanitize_css_code( $css_code ) . " }\n";
				}
			}
			if ( ! empty( $tablet_css ) ) {
				$output .= "@media only screen and (max-width: 980px) {\n" . $tablet_css . "}\n";
			}
		}

		// Phone
		$phone_vals = $css_attr['phone']['value'] ?? [];
		if ( is_array( $phone_vals ) ) {
			$phone_css = '';
			foreach ( $phone_vals as $field_key => $css_code ) {
				if ( ! empty( trim( (string) $css_code ) ) ) {
					$suffix    = $field_suffixes[ $field_key ] ?? '';
					$selector  = $module_sel . $suffix;
					$phone_css .= $selector . ' { ' . self::sanitize_css_code( $css_code ) . " }\n";
				}
			}
			if ( ! empty( $phone_css ) ) {
				$output .= "@media only screen and (max-width: 767px) {\n" . $phone_css . "}\n";
			}
		}

		return $output;
	}

	/**
	 * Front-end styles callback for Divi 5 module.
	 * Registers CSS styles with Divi 5 Style library.
	 *
	 * @param array $args Module arguments passed by Divi 5 engine.
	 * @return void
	 */
	public static function module_styles( array $args ): void {
		$attrs    = $args['attrs'] ?? [];
		$elements = $args['elements'] ?? null;

		if ( ! $elements || ! class_exists( '\ET\Builder\FrontEnd\Module\Style' ) ) {
			return;
		}

		$order_class = $args['orderClass'] ?? '';
		$css_styles  = [];

		if ( class_exists( '\ET\Builder\Packages\Module\Options\Css\CssStyle' ) ) {
			$custom_css = self::custom_css();
			$css_style  = \ET\Builder\Packages\Module\Options\Css\CssStyle::style(
				[
					'selector'   => "{$order_class}.df-mega-menu-module",
					'attr'       => $attrs['css'] ?? [],
					'cssFields'  => $custom_css,
					'orderClass' => $order_class,
				]
			);
			if ( ! empty( $css_style ) ) {
				$css_styles[] = $css_style;
			}
		}

		\ET\Builder\FrontEnd\Module\Style::add(
			[
				'id'            => $args['id'],
				'name'          => $args['name'],
				'orderIndex'    => $args['orderIndex'],
				'storeInstance' => $args['storeInstance'],
				'styles'        => array_merge(
					[
						$elements->style( [ 'attrName' => 'module' ] ),
						$elements->style( [ 'attrName' => 'logo' ] ),
						$elements->style( [ 'attrName' => 'menu' ] ),
						$elements->style( [ 'attrName' => 'dropdown' ] ),
						$elements->style( [ 'attrName' => 'dropdownText' ] ),
						$elements->style( [ 'attrName' => 'dropdownItems' ] ),
						$elements->style( [ 'attrName' => 'cta' ] ),
					],
					$css_styles
				),
			]
		);
	}
}
