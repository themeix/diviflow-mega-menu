<?php
/**
 * Mega Menu layout renderer and shortcode handler.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles rendering Divi builder content for mega menus.
 */
class Diviflow_MM_Renderer {

	/**
	 * Track rendered layouts to avoid infinite loops.
	 *
	 * @var array
	 */
	private static $rendering = array();

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_shortcode( 'diviflow_mega_menu', array( $this, 'render_shortcode' ) );
		add_action( 'wp_footer', array( $this, 'render_direct_trigger_menus' ) );

		// Register order class suffix map and layout types for Divi 5 so mega menu styles never leak into host page
		add_filter( 'et_builder_order_class_name_suffix_map', array( $this, 'filter_order_class_suffix_map' ) );
		add_filter( 'et_theme_builder_layout_types', array( $this, 'filter_theme_builder_layout_types' ) );
	}

	/**
	 * Register _df_mm order class suffix for df_mega_menu layout type in Divi 5.
	 *
	 * @param array $map Order class name suffix map.
	 * @return array
	 */
	public function filter_order_class_suffix_map( $map ) {
		if ( ! is_array( $map ) ) {
			$map = array();
		}
		$map['df_mega_menu'] = '_df_mm';
		return $map;
	}

	/**
	 * Register df_mega_menu as a recognized layout type in Divi 5.
	 *
	 * @param array $types Theme builder layout types.
	 * @return array
	 */
	public function filter_theme_builder_layout_types( $types ) {
		if ( ! is_array( $types ) ) {
			$types = array();
		}
		if ( ! in_array( 'df_mega_menu', $types, true ) ) {
			$types[] = 'df_mega_menu';
		}
		return $types;
	}

	/**
	 * Post types that may be rendered as mega menu layouts.
	 *
	 * @return array
	 */
	public static function allowed_layout_post_types() {
		return array( Diviflow_MM_CPT::POST_TYPE, 'et_pb_layout' );
	}

	/**
	 * Whether a post may be rendered as a mega menu layout for the current visitor.
	 *
	 * Only mega menu / Divi Library posts are allowed. Published, non password-protected
	 * layouts render for everyone; anything else only for users who can edit it
	 * (e.g. builder previews).
	 *
	 * @param WP_Post $post Post object.
	 * @return bool
	 */
	public static function is_renderable_layout( $post ) {
		if ( ! $post instanceof WP_Post ) {
			return false;
		}
		if ( ! in_array( $post->post_type, self::allowed_layout_post_types(), true ) ) {
			return false;
		}
		if ( 'publish' === $post->post_status && empty( $post->post_password ) ) {
			return true;
		}
		return current_user_can( 'edit_post', $post->ID );
	}

	/**
	 * Render a Divi layout by Post ID.
	 *
	 * @param int $layout_id Post ID of the layout.
	 * @return string Rendered HTML.
	 */
	public static function render_layout( $layout_id ) {
		$layout_id = absint( $layout_id );
		if ( empty( $layout_id ) ) {
			return '';
		}

		// Prevent infinite recursion.
		if ( in_array( $layout_id, self::$rendering, true ) ) {
			return '';
		}
		self::$rendering[] = $layout_id;

		$post = get_post( $layout_id );
		if ( ! $post || empty( $post->post_content ) || ! self::is_renderable_layout( $post ) ) {
			// Remove from recursion tracker.
			self::$rendering = array_diff( self::$rendering, array( $layout_id ) );
			return '';
		}

		$content = $post->post_content;

		// Set Divi 5 layout scope to prevent order index and CSS leakage into parent page
		$has_block_parser_store = class_exists( '\ET\Builder\FrontEnd\BlockParser\BlockParserStore' );
		if ( $has_block_parser_store ) {
			\ET\Builder\FrontEnd\BlockParser\BlockParserStore::set_layout( array(
				'id'   => $layout_id,
				'type' => 'df_mega_menu',
			) );
		}

		// Process Gutenberg blocks (Divi 5).
		if ( function_exists( 'has_blocks' ) && has_blocks( $content ) && function_exists( 'do_blocks' ) ) {
			$content = do_blocks( $content );
		}

		// Process Divi 4 and standard shortcodes.
		$content = do_shortcode( $content );

		// Reset Divi 5 layout scope
		if ( $has_block_parser_store ) {
			\ET\Builder\FrontEnd\BlockParser\BlockParserStore::reset_layout();
		}

		// Apply standard content filters safely.
		if ( function_exists( 'wptexturize' ) ) {
			$content = wptexturize( $content );
		}
		if ( function_exists( 'convert_smilies' ) ) {
			$content = convert_smilies( $content );
		}
		if ( function_exists( 'wpautop' ) && false === strpos( $content, '<' ) ) {
			$content = wpautop( $content );
		}

		// Remove from recursion tracker.
		self::$rendering = array_diff( self::$rendering, array( $layout_id ) );

		return $content;
	}

	/**
	 * Shortcode callback: [diviflow_mega_menu id="123" width="container" align="center"]
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string Rendered shortcode output.
	 */
	public function render_shortcode( $atts ) {
		$args = shortcode_atts(
			array(
				'id'           => 0,
				'width'        => 'container',
				'custom_width' => '',
				'align'        => 'center',
				'trigger'      => 'hover',
				'animation'    => 'fade',
			),
			$atts,
			'diviflow_mega_menu'
		);

		$layout_id = absint( $args['id'] );
		if ( empty( $layout_id ) ) {
			return '';
		}

		$width        = Diviflow_MM_Nav::sanitize_choice( 'width', $args['width'] );
		$custom_width = Diviflow_MM_Nav::sanitize_css_width( $args['custom_width'] );
		$align        = Diviflow_MM_Nav::sanitize_choice( 'align', $args['align'] );
		$trigger      = Diviflow_MM_Nav::sanitize_choice( 'trigger', $args['trigger'] );
		$animation    = Diviflow_MM_Nav::sanitize_choice( 'animation', $args['animation'] );

		$style_attr = '';
		if ( 'custom' === $width && ! empty( $custom_width ) ) {
			$style_attr = ' style="--df-mega-custom-width:' . esc_attr( $custom_width ) . ';"';
		}

		$content = self::render_layout( $layout_id );
		if ( empty( $content ) ) {
			return '';
		}

		Diviflow_MM_Assets::enqueue_frontend();

		$output  = '<div class="df-mega-menu-standalone df-mega-menu-wrapper df-width-' . sanitize_html_class( $width ) . ' df-align-' . sanitize_html_class( $align ) . ' df-anim-' . sanitize_html_class( $animation ) . '"';
		$output .= $style_attr;
		$output .= ' data-df-mega-id="' . esc_attr( $layout_id ) . '"';
		$output .= ' data-df-width="' . esc_attr( $width ) . '"';
		$output .= ' data-df-align="' . esc_attr( $align ) . '"';
		$output .= ' data-df-trigger="' . esc_attr( $trigger ) . '"';
		$output .= ' data-df-anim="' . esc_attr( $animation ) . '"';
		$output .= ' role="region" aria-label="' . esc_attr__( 'Mega Menu Dropdown', 'diviflow-mega-menu-builder' ) . '">';
		$output .= '<div class="df-mega-menu-container">';
		$output .= $content;
		$output .= '</div></div>';

		return $output;
	}

	/**
	 * Render mega menus container in footer for direct triggers (e.g., class="df-mega-trigger").
	 *
	 * @return void
	 */
	public function render_direct_trigger_menus() {
		// Output footer container wrapper for standalone / direct trigger mega menus.
		echo '<div id="df-mega-menu-portals" style="display:none;" aria-hidden="true"></div>';
	}

	/**
	 * Render the full responsive navigation header markup with desktop mega menus and off-canvas mobile drawer.
	 *
	 * @param array $args Navigation options.
	 * @return string Rendered HTML markup.
	 */
	public static function render_mega_nav( $args = array() ) {
		$defaults = array(
			'menu_id'            => 0,
			'menu_alignment'     => 'left',
			'mega_trigger'       => 'hover',
			'dropdown_animation' => 'fade',
			'show_cta_button'    => true,
			'cta_text'           => 'Get a Quote',
			'cta_url'            => '#',
			'cta_target'         => '_self',
			'show_search_icon'   => false,
			'show_cart_icon'     => false,
			'show_badges'        => true,
			'enable_mobile_menu' => true,
			'mobile_breakpoint'  => 980,
			'mobile_style'       => 'drawer',
			'drawer_side'        => 'right',
			'drawer_side_tablet' => '',
			'drawer_side_phone'  => '',
			'drawer_width'       => '',
			'drawer_width_tablet'=> '',
			'drawer_width_phone' => '',
			'drawer_title'       => __( 'Menu', 'diviflow-mega-menu-builder' ),
			'mobile_menu_bg_color'            => '',
			'mobile_menu_text_color'          => '',
			'mobile_menu_text_active_color'   => '',
			'mobile_submenu_bg_color'         => '',
			'mobile_submenu_text_color'       => '',
			'mobile_submenu_text_hover_color' => '',
			'mobile_drawer_title_color'       => '',
			'mobile_drawer_close_color'       => '',
			'show_logo'          => 'on',
			'logo_type'          => 'text',
			'logo_text'          => 'Your Brand',
			'logo'               => '',
			'logo_url'           => home_url( '/' ),
			'logo_alt'           => get_bloginfo( 'name' ),
			'logo_max_width'     => '',
			'logo_border_radius' => '',
			'item_gap'                  => '26px',
			'item_gap_tablet'           => '',
			'item_gap_phone'            => '',
			'item_padding'              => '4px',
			'dropdown_top_offset'       => '',
			'dropdown_top_offset_tablet'=> '',
			'dropdown_top_offset_phone' => '',
			'dropdown_width'            => '',
			'dropdown_max_width'        => '',
			'dropdown_max_height'       => '',
			'dropdown_text_align'       => '',
			'dropdown_text_color'       => '',
			'dropdown_text_hover_color' => '',
			'dropdown_font_size'        => '',
			'dropdown_font_weight'      => '',
			'dropdown_bg_color'         => '',
			'dropdown_border_radius'    => '',
			'dropdown_border_width'     => '',
			'dropdown_border_color'     => '',
			'dropdown_box_shadow'       => '',
			'dropdown_indicator_show'        => 'on',
			'dropdown_menu_icon'             => '',
			'dropdown_indicator_icon'        => 'chevron',
			'dropdown_indicator_size'        => '',
			'dropdown_indicator_color'       => '',
			'dropdown_indicator_hover_color' => '',
			'dropdown_item_divider_show'     => 'off',
			'dropdown_item_divider_color'    => '',
			'dropdown_item_divider_style'    => 'solid',
			'dropdown_item_divider_width'    => '1px',
			'dropdown_item_icon_show'        => 'off',
			'dropdown_item_icon'             => '',
			'dropdown_item_icon_color'       => '',
			'dropdown_item_icon_hover_color' => '',
			'dropdown_item_icon_size'        => '',
			'dropdown_item_icon_placement'   => 'right',
			'dropdown_item_padding'          => '',
			'cta_use_icon'                   => 'off',
			'cta_icon'                       => 'arrow-right',
			'cta_icon_color'                 => '',
			'cta_icon_placement'             => 'right',
			'cta_icon_on_hover'              => 'off',
		);

		$r = wp_parse_args( $args, $defaults );

		Diviflow_MM_Assets::enqueue_frontend();

		$wrapper_classes   = array();
		$wrapper_classes[] = 'df-mega-nav-module';
		$wrapper_classes[] = 'df-align-' . sanitize_html_class( $r['menu_alignment'] );
		$wrapper_classes[] = 'df-trigger-' . sanitize_html_class( $r['mega_trigger'] );
		$wrapper_classes[] = 'df-anim-' . sanitize_html_class( $r['dropdown_animation'] );
		$wrapper_classes[] = 'df-breakpoint-' . absint( $r['mobile_breakpoint'] );
		$wrapper_classes[] = 'df-mobile-style-' . sanitize_html_class( $r['mobile_style'] );
		$wrapper_classes[] = 'df-drawer-pos-' . sanitize_html_class( $r['drawer_side'] );

		$has_logo = ( ! empty( $r['show_logo'] ) && 'off' !== $r['show_logo'] && false !== $r['show_logo'] );
		if ( $has_logo ) {
			$wrapper_classes[] = 'df-has-logo';
		}

		$has_cta = ( ! empty( $r['show_cta_button'] ) && 'off' !== $r['show_cta_button'] && false !== $r['show_cta_button'] );
		if ( $has_cta ) {
			$wrapper_classes[] = 'df-has-cta';
		}

		if ( ! $r['show_badges'] ) {
			$wrapper_classes[] = 'df-hide-badges';
		}

		$is_builder = ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) || is_admin();

		// Logo HTML
		$logo_html = '';
		if ( $has_logo ) {
			$logo_wrap_styles = array();
			if ( ! empty( $r['logo_max_width'] ) ) {
				$width_val = is_numeric( $r['logo_max_width'] ) ? $r['logo_max_width'] . 'px' : $r['logo_max_width'];
				$logo_wrap_styles[] = 'max-width: ' . esc_attr( $width_val ) . ';';
			}
			$logo_wrap_style_attr = ! empty( $logo_wrap_styles ) ? ' style="' . esc_attr( implode( ' ', $logo_wrap_styles ) ) . '"' : '';

			if ( 'image' === $r['logo_type'] && ! empty( $r['logo'] ) ) {
				$logo_img_styles = array();
				if ( ! empty( $r['logo_border_radius'] ) ) {
					$radius_val = is_numeric( $r['logo_border_radius'] ) ? $r['logo_border_radius'] . 'px' : $r['logo_border_radius'];
					$logo_img_styles[] = 'border-radius: ' . esc_attr( $radius_val ) . ';';
				}
				$logo_img_style_attr = ! empty( $logo_img_styles ) ? ' style="' . esc_attr( implode( ' ', $logo_img_styles ) ) . '"' : '';

				$logo_html = sprintf(
					'<div class="df-nav-logo-wrap"%1$s>
						<a href="%2$s" class="df-nav-logo-link" rel="home">
							<img src="%3$s" alt="%4$s" class="df-nav-logo-img"%5$s />
						</a>
					</div>',
					$logo_wrap_style_attr,
					esc_url( $r['logo_url'] ),
					esc_url( $r['logo'] ),
					esc_attr( $r['logo_alt'] ),
					$logo_img_style_attr
				);
			} else {
				$brand_text = ! empty( $r['logo_text'] ) ? $r['logo_text'] : 'Your Brand';
				$logo_html  = sprintf(
					'<div class="df-nav-logo-wrap"%1$s>
						<a href="%2$s" class="df-nav-logo-link df-brand-text-link" rel="home">
							<span class="df-brand-text">%3$s</span><span class="df-brand-dot">.</span>
						</a>
					</div>',
					$logo_wrap_style_attr,
					esc_url( $r['logo_url'] ),
					esc_html( $brand_text )
				);
			}
		}

		// Nav Menu HTML
		$nav_menu_html = '';
		if ( ! empty( $r['menu_id'] ) ) {
			$nav_args = array(
				'menu'            => $r['menu_id'],
				'container'       => 'nav',
				'container_class' => 'df-nav-menu-container',
				'menu_class'      => 'df-nav-menu',
				'echo'            => false,
				'fallback_cb'     => false,
			);
			$nav_menu_html = wp_nav_menu( $nav_args );
		}

		// If no menu chosen and in builder preview, show placeholder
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

		// CTA Button HTML
		$cta_html        = '';
		$mobile_cta_html = '';
		if ( $r['show_cta_button'] && ! empty( $r['cta_text'] ) ) {
			$cta_icon_svg   = '';
			$has_cta_stroke = false;
			if ( ! empty( $r['cta_use_icon'] ) && 'off' !== $r['cta_use_icon'] && false !== $r['cta_use_icon'] ) {
				$icon_choice = ! empty( $r['cta_icon'] ) ? $r['cta_icon'] : 'arrow-right';
				switch ( $icon_choice ) {
					case 'chevron-right':
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>';
						$has_cta_stroke = true;
						break;
					case 'long-arrow':
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>';
						$has_cta_stroke = true;
						break;
					case 'cart':
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>';
						$has_cta_stroke = true;
						break;
					case 'phone':
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>';
						$has_cta_stroke = true;
						break;
					case 'email':
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>';
						$has_cta_stroke = true;
						break;
					case 'check':
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
						$has_cta_stroke = true;
						break;
					case 'star':
						$cta_icon_svg = '<svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>';
						break;
					case 'arrow-right':
					default:
						$cta_icon_svg   = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>';
						$has_cta_stroke = true;
						break;
				}
			}

			$cta_btn_classes = array( 'df-cta-button' );
			if ( ! empty( $cta_icon_svg ) ) {
				$placement         = ( ! empty( $r['cta_icon_placement'] ) && 'left' === $r['cta_icon_placement'] ) ? 'left' : 'right';
				$cta_btn_classes[] = 'df-btn-' . $placement;
				if ( $has_cta_stroke ) {
					$cta_btn_classes[] = 'df-btn-has-stroke';
				}
				if ( ! empty( $r['cta_icon_on_hover'] ) && 'on' === $r['cta_icon_on_hover'] ) {
					$cta_btn_classes[] = 'df-btn-hover-only';
				}
				$icon_span = '<span class="df-btn-icon">' . $cta_icon_svg . '</span>';
				if ( 'left' === $placement ) {
					$cta_inner_html = $icon_span . '<span class="df-btn-text">' . esc_html( $r['cta_text'] ) . '</span>';
				} else {
					$cta_inner_html = '<span class="df-btn-text">' . esc_html( $r['cta_text'] ) . '</span>' . $icon_span;
				}
			} else {
				$cta_inner_html = '<span class="df-btn-text">' . esc_html( $r['cta_text'] ) . '</span>';
			}

			$cta_classes_str = implode( ' ', $cta_btn_classes );

			$cta_html = sprintf(
				'<div class="df-nav-element df-cta-wrap">
					<a href="%1$s" class="%2$s" target="%3$s">%4$s</a>
				</div>',
				esc_url( $r['cta_url'] ),
				esc_attr( $cta_classes_str ),
				esc_attr( $r['cta_target'] ),
				$cta_inner_html
			);
			$mobile_cta_html = sprintf(
				'<div class="df-drawer-cta">
					<a href="%1$s" class="%2$s df-cta-fullwidth" target="%3$s">%4$s</a>
				</div>',
				esc_url( $r['cta_url'] ),
				esc_attr( $cta_classes_str ),
				esc_attr( $r['cta_target'] ),
				$cta_inner_html
			);
		}

		// Search HTML
		$search_html = '';
		if ( $r['show_search_icon'] ) {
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

		// Cart HTML
		$cart_html = '';
		if ( $r['show_cart_icon'] && class_exists( 'WooCommerce' ) && WC()->cart ) {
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

		// Hamburger Toggle Button
		$hamburger_html = '';
		if ( $r['enable_mobile_menu'] ) {
			$hamburger_html = sprintf(
				'<button type="button" class="df-mobile-toggle" aria-label="%1$s" aria-expanded="false">
					<span class="df-mobile-icon df-mobile-icon-closed" aria-hidden="true"></span>
					<span class="df-mobile-icon df-mobile-icon-open" aria-hidden="true"></span>
				</button>',
				esc_attr__( 'Toggle Mobile Navigation', 'diviflow-mega-menu-builder' )
			);
		}

		// Off-Canvas Mobile Drawer
		$drawer_html = '';
		if ( $r['enable_mobile_menu'] ) {
			$side_desktop = ! empty( $r['drawer_side'] ) ? $r['drawer_side'] : 'right';
			if ( 'center' === $side_desktop ) {
				$side_desktop = 'fullwidth';
			}
			$drawer_classes = array( 'df-mobile-drawer', 'df-drawer-' . esc_attr( $side_desktop ) );
			if ( ! empty( $r['drawer_side_tablet'] ) ) {
				$side_tab = 'center' === $r['drawer_side_tablet'] ? 'fullwidth' : $r['drawer_side_tablet'];
				$drawer_classes[] = 'df-drawer-tablet-' . esc_attr( $side_tab );
			}
			if ( ! empty( $r['drawer_side_phone'] ) ) {
				$side_ph = 'center' === $r['drawer_side_phone'] ? 'fullwidth' : $r['drawer_side_phone'];
				$drawer_classes[] = 'df-drawer-phone-' . esc_attr( $side_ph );
			}

			$drawer_html = sprintf(
				'<div class="%1$s" aria-hidden="true" role="dialog">
					<div class="df-drawer-header">
						<span class="df-drawer-title">%2$s</span>
						<button type="button" class="df-drawer-close" aria-label="%3$s"><span class="df-mobile-icon df-mobile-icon-open" aria-hidden="true"></span></button>
					</div>
					<div class="df-drawer-content">
						%4$s
						%5$s
					</div>
				</div>
				<div class="df-drawer-overlay" aria-hidden="true"></div>',
				esc_attr( implode( ' ', $drawer_classes ) ),
				esc_html( $r['drawer_title'] ),
				esc_attr__( 'Close navigation menu', 'diviflow-mega-menu-builder' ),
				$nav_menu_html,
				$mobile_cta_html
			);
		}

		// CSS variables for gap and dropdown styling
		$css_vars = array();
		if ( ! empty( $r['item_gap'] ) ) {
			$gap_val = is_numeric( $r['item_gap'] ) ? $r['item_gap'] . 'px' : $r['item_gap'];
			$css_vars[] = '--df-menu-item-gap: ' . esc_attr( $gap_val ) . ';';
		}
		if ( ! empty( $r['item_gap_tablet'] ) ) {
			$gap_val = is_numeric( $r['item_gap_tablet'] ) ? $r['item_gap_tablet'] . 'px' : $r['item_gap_tablet'];
			$css_vars[] = '--df-menu-item-gap-tablet: ' . esc_attr( $gap_val ) . ';';
		}
		if ( ! empty( $r['item_gap_phone'] ) ) {
			$gap_val = is_numeric( $r['item_gap_phone'] ) ? $r['item_gap_phone'] . 'px' : $r['item_gap_phone'];
			$css_vars[] = '--df-menu-item-gap-phone: ' . esc_attr( $gap_val ) . ';';
		}
		if ( '' !== $r['dropdown_top_offset'] && null !== $r['dropdown_top_offset'] ) {
			$val = is_numeric( $r['dropdown_top_offset'] ) ? $r['dropdown_top_offset'] . 'px' : $r['dropdown_top_offset'];
			$css_vars[] = '--df-dropdown-top-offset: ' . esc_attr( $val ) . ';';
		}
		if ( '' !== ( $r['dropdown_top_offset_tablet'] ?? '' ) && null !== ( $r['dropdown_top_offset_tablet'] ?? null ) && '' !== trim( (string) $r['dropdown_top_offset_tablet'] ) ) {
			$val = is_numeric( $r['dropdown_top_offset_tablet'] ) ? $r['dropdown_top_offset_tablet'] . 'px' : $r['dropdown_top_offset_tablet'];
			$css_vars[] = '--df-dropdown-top-offset-tablet: ' . esc_attr( $val ) . ';';
		}
		if ( '' !== ( $r['dropdown_top_offset_phone'] ?? '' ) && null !== ( $r['dropdown_top_offset_phone'] ?? null ) && '' !== trim( (string) $r['dropdown_top_offset_phone'] ) ) {
			$val = is_numeric( $r['dropdown_top_offset_phone'] ) ? $r['dropdown_top_offset_phone'] . 'px' : $r['dropdown_top_offset_phone'];
			$css_vars[] = '--df-dropdown-top-offset-phone: ' . esc_attr( $val ) . ';';
		}
		if ( ! empty( $r['dropdown_width'] ) ) {
			$val = is_numeric( $r['dropdown_width'] ) ? $r['dropdown_width'] . 'px' : $r['dropdown_width'];
			$css_vars[] = '--df-dropdown-width: ' . esc_attr( $val ) . ';';
		}
		if ( ! empty( $r['dropdown_max_width'] ) ) {
			$val = is_numeric( $r['dropdown_max_width'] ) ? $r['dropdown_max_width'] . 'px' : $r['dropdown_max_width'];
			$css_vars[] = '--df-dropdown-max-width: ' . esc_attr( $val ) . ';';
		}
		if ( ! empty( $r['dropdown_max_height'] ) ) {
			$val = is_numeric( $r['dropdown_max_height'] ) ? $r['dropdown_max_height'] . 'px' : $r['dropdown_max_height'];
			$css_vars[] = '--df-dropdown-max-height: ' . esc_attr( $val ) . ';';
		}
		if ( ! empty( $r['dropdown_text_hover_color'] ) ) {
			$css_vars[] = '--df-dropdown-text-hover-color: ' . esc_attr( $r['dropdown_text_hover_color'] ) . ';';
		}
		if ( ! empty( $r['dropdown_bg_color'] ) ) {
			$css_vars[] = '--df-dropdown-bg: ' . esc_attr( $r['dropdown_bg_color'] ) . ';';
		}
		if ( ! empty( $r['dropdown_border_radius'] ) ) {
			$val = is_numeric( $r['dropdown_border_radius'] ) ? $r['dropdown_border_radius'] . 'px' : $r['dropdown_border_radius'];
			$css_vars[] = '--df-dropdown-radius: ' . esc_attr( $val ) . ';';
		}
		if ( ! empty( $r['dropdown_border_width'] ) ) {
			$val = is_numeric( $r['dropdown_border_width'] ) ? $r['dropdown_border_width'] . 'px' : $r['dropdown_border_width'];
			$css_vars[] = '--df-dropdown-border-width: ' . esc_attr( $val ) . ';';
		}
		if ( ! empty( $r['dropdown_border_color'] ) ) {
			$css_vars[] = '--df-dropdown-border-color: ' . esc_attr( $r['dropdown_border_color'] ) . ';';
		}
		if ( ! empty( $r['dropdown_box_shadow'] ) ) {
			$shadow_map = array(
				'none'   => 'none',
				'subtle' => '0 4px 12px rgba(0, 0, 0, 0.05)',
				'medium' => '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1)',
				'large'  => '0 20px 35px -5px rgba(0, 0, 0, 0.15), 0 10px 15px -5px rgba(0, 0, 0, 0.05)',
				'strong' => '0 20px 35px -5px rgba(0, 0, 0, 0.2), 0 10px 15px -5px rgba(0, 0, 0, 0.1)',
			);
			$shadow_val = $shadow_map[ $r['dropdown_box_shadow'] ] ?? $r['dropdown_box_shadow'];
			$css_vars[] = '--df-dropdown-shadow: ' . esc_attr( $shadow_val ) . ';';
		}

		if ( ! empty( $r['dropdown_indicator_show'] ) && 'off' === $r['dropdown_indicator_show'] ) {
			$css_vars[] = '--df-dropdown-icon-display: none;';
		} else {
			$icon_raw    = ! empty( $r['dropdown_menu_icon'] ) ? $r['dropdown_menu_icon'] : ( $r['dropdown_indicator_icon'] ?? '' );
			$parsed_icon = self::parse_icon_data( $icon_raw );
			$css_vars[]  = '--df-dropdown-icon: ' . wp_json_encode( $parsed_icon['glyph'] ) . ';';
			$css_vars[]  = '--df-dropdown-icon-font: ' . esc_attr( $parsed_icon['font_family'] ) . ';';
			if ( ! empty( $r['dropdown_indicator_size'] ) ) {
				$size_val   = is_numeric( $r['dropdown_indicator_size'] ) ? $r['dropdown_indicator_size'] . 'px' : $r['dropdown_indicator_size'];
				$css_vars[] = '--df-dropdown-icon-size: ' . esc_attr( $size_val ) . ';';
			}
			if ( ! empty( $r['dropdown_indicator_color'] ) ) {
				$css_vars[] = '--df-dropdown-icon-color: ' . esc_attr( $r['dropdown_indicator_color'] ) . ';';
			}
			if ( ! empty( $r['dropdown_indicator_hover_color'] ) ) {
				$css_vars[] = '--df-dropdown-icon-hover-color: ' . esc_attr( $r['dropdown_indicator_hover_color'] ) . ';';
			}
		}

		// Dropdown Item Divider
		if ( ! empty( $r['dropdown_item_divider_show'] ) && 'off' !== $r['dropdown_item_divider_show'] && false !== $r['dropdown_item_divider_show'] ) {
			$divider_col   = ! empty( $r['dropdown_item_divider_color'] ) ? $r['dropdown_item_divider_color'] : '#f1f5f9';
			$divider_style = ! empty( $r['dropdown_item_divider_style'] ) ? $r['dropdown_item_divider_style'] : 'solid';
			$divider_w     = ! empty( $r['dropdown_item_divider_width'] ) ? ( is_numeric( $r['dropdown_item_divider_width'] ) ? $r['dropdown_item_divider_width'] . 'px' : $r['dropdown_item_divider_width'] ) : '1px';

			$css_vars[] = '--df-item-divider-color: ' . esc_attr( $divider_col ) . ';';
			$css_vars[] = '--df-item-divider-style: ' . esc_attr( $divider_style ) . ';';
			$css_vars[] = '--df-item-divider-width: ' . esc_attr( $divider_w ) . ';';
		}

		// Dropdown Item Icon
		if ( ! empty( $r['dropdown_item_icon_show'] ) && 'off' !== $r['dropdown_item_icon_show'] && false !== $r['dropdown_item_icon_show'] ) {
			$item_icon_raw    = ! empty( $r['dropdown_item_icon'] ) ? $r['dropdown_item_icon'] : '&#x35;';
			$parsed_item_icon = self::parse_icon_data( $item_icon_raw );

			$css_vars[] = '--df-item-icon-display: inline-block;';
			$css_vars[] = '--df-item-icon: ' . wp_json_encode( $parsed_item_icon['glyph'] ) . ';';
			$css_vars[] = '--df-item-icon-font: ' . esc_attr( $parsed_item_icon['font_family'] ) . ';';

			if ( ! empty( $r['dropdown_item_icon_size'] ) ) {
				$size_val   = is_numeric( $r['dropdown_item_icon_size'] ) ? $r['dropdown_item_icon_size'] . 'px' : $r['dropdown_item_icon_size'];
				$css_vars[] = '--df-item-icon-size: ' . esc_attr( $size_val ) . ';';
			}
			if ( ! empty( $r['dropdown_item_icon_color'] ) ) {
				$css_vars[] = '--df-item-icon-color: ' . esc_attr( $r['dropdown_item_icon_color'] ) . ';';
			}
			if ( ! empty( $r['dropdown_item_icon_hover_color'] ) ) {
				$css_vars[] = '--df-item-icon-hover-color: ' . esc_attr( $r['dropdown_item_icon_hover_color'] ) . ';';
			}
			if ( ! empty( $r['dropdown_item_icon_placement'] ) && 'left' === $r['dropdown_item_icon_placement'] ) {
				$wrapper_classes[] = 'df-item-icon-left';
			} else {
				$wrapper_classes[] = 'df-item-icon-right';
			}
		}

		// Dropdown Item Spacing
		if ( ! empty( $r['dropdown_item_padding'] ) ) {
			$pad_val    = is_numeric( $r['dropdown_item_padding'] ) ? $r['dropdown_item_padding'] . 'px' : $r['dropdown_item_padding'];
			$css_vars[] = '--df-item-padding: ' . esc_attr( $pad_val ) . ';';
		}

		if ( ! empty( $r['cta_icon_color'] ) ) {
			$css_vars[] = '--df-cta-icon-color: ' . esc_attr( $r['cta_icon_color'] ) . ';';
		}

		// Mobile Menu Icon (Closed & Open States)
		$mobile_icon_closed_raw = ! empty( $r['mobile_icon_closed'] ) ? $r['mobile_icon_closed'] : '&#x61;';
		$parsed_mob_closed      = self::parse_icon_data( $mobile_icon_closed_raw, '&#x61;' );
		$css_vars[]             = '--df-mobile-icon-closed: ' . wp_json_encode( $parsed_mob_closed['glyph'] ) . ';';
		$css_vars[]             = '--df-mobile-icon-closed-font: ' . esc_attr( $parsed_mob_closed['font_family'] ) . ';';

		if ( ! empty( $r['mobile_icon_closed_size'] ) ) {
			$mob_c_size = is_numeric( $r['mobile_icon_closed_size'] ) ? $r['mobile_icon_closed_size'] . 'px' : $r['mobile_icon_closed_size'];
			$css_vars[] = '--df-mobile-icon-closed-size: ' . esc_attr( $mob_c_size ) . ';';
		}
		if ( ! empty( $r['mobile_icon_closed_color'] ) ) {
			$css_vars[] = '--df-mobile-icon-closed-color: ' . esc_attr( $r['mobile_icon_closed_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_icon_closed_hover'] ) ) {
			$css_vars[] = '--df-mobile-icon-closed-hover-color: ' . esc_attr( $r['mobile_icon_closed_hover'] ) . ';';
		}

		$mobile_icon_open_raw = ! empty( $r['mobile_icon_open'] ) ? $r['mobile_icon_open'] : '&#x4d;';
		$parsed_mob_open      = self::parse_icon_data( $mobile_icon_open_raw, '&#x4d;' );
		$css_vars[]           = '--df-mobile-icon-open: ' . wp_json_encode( $parsed_mob_open['glyph'] ) . ';';
		$css_vars[]           = '--df-mobile-icon-open-font: ' . esc_attr( $parsed_mob_open['font_family'] ) . ';';

		if ( ! empty( $r['mobile_icon_open_size'] ) ) {
			$mob_o_size = is_numeric( $r['mobile_icon_open_size'] ) ? $r['mobile_icon_open_size'] . 'px' : $r['mobile_icon_open_size'];
			$css_vars[] = '--df-mobile-icon-open-size: ' . esc_attr( $mob_o_size ) . ';';
		}
		if ( ! empty( $r['mobile_icon_open_color'] ) ) {
			$css_vars[] = '--df-mobile-icon-open-color: ' . esc_attr( $r['mobile_icon_open_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_icon_open_hover'] ) ) {
			$css_vars[] = '--df-mobile-icon-open-hover-color: ' . esc_attr( $r['mobile_icon_open_hover'] ) . ';';
		}

		if ( ! empty( $r['drawer_width'] ) ) {
			$w = is_numeric( $r['drawer_width'] ) ? $r['drawer_width'] . 'px' : $r['drawer_width'];
			$css_vars[] = '--df-drawer-width: ' . esc_attr( $w ) . ';';
		}
		if ( ! empty( $r['drawer_width_tablet'] ) ) {
			$w = is_numeric( $r['drawer_width_tablet'] ) ? $r['drawer_width_tablet'] . 'px' : $r['drawer_width_tablet'];
			$css_vars[] = '--df-drawer-width-tablet: ' . esc_attr( $w ) . ';';
		}
		if ( ! empty( $r['drawer_width_phone'] ) ) {
			$w = is_numeric( $r['drawer_width_phone'] ) ? $r['drawer_width_phone'] . 'px' : $r['drawer_width_phone'];
			$css_vars[] = '--df-drawer-width-phone: ' . esc_attr( $w ) . ';';
		}
		if ( ! empty( $r['mobile_menu_bg_color'] ) ) {
			$css_vars[] = '--df-mobile-drawer-bg: ' . esc_attr( $r['mobile_menu_bg_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_menu_text_color'] ) ) {
			$css_vars[] = '--df-mobile-link-color: ' . esc_attr( $r['mobile_menu_text_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_menu_text_active_color'] ) ) {
			$css_vars[] = '--df-mobile-link-active-color: ' . esc_attr( $r['mobile_menu_text_active_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_submenu_bg_color'] ) ) {
			$css_vars[] = '--df-mobile-submenu-bg: ' . esc_attr( $r['mobile_submenu_bg_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_submenu_text_color'] ) ) {
			$css_vars[] = '--df-mobile-submenu-color: ' . esc_attr( $r['mobile_submenu_text_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_submenu_text_hover_color'] ) ) {
			$css_vars[] = '--df-mobile-submenu-hover-color: ' . esc_attr( $r['mobile_submenu_text_hover_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_drawer_title_color'] ) ) {
			$css_vars[] = '--df-mobile-drawer-title-color: ' . esc_attr( $r['mobile_drawer_title_color'] ) . ';';
		}
		if ( ! empty( $r['mobile_drawer_close_color'] ) ) {
			$css_vars[] = '--df-mobile-drawer-close-color: ' . esc_attr( $r['mobile_drawer_close_color'] ) . ';';
		}

		$inline_style = ! empty( $css_vars ) ? ' style="' . esc_attr( implode( ' ', $css_vars ) ) . '"' : '';

		// Output assembly
		return sprintf(
			'<div class="df-mega-nav-module %1$s"%12$s data-breakpoint="%2$d" data-style="%3$s" data-drawer-side="%4$s">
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
			absint( $r['mobile_breakpoint'] ),
			esc_attr( $r['mobile_style'] ),
			esc_attr( $r['drawer_side'] ),
			$logo_html,
			$nav_menu_html,
			$cta_html,
			$search_html,
			$cart_html,
			$hamburger_html,
			$drawer_html,
			$inline_style
		);
	}

	/**
	 * Parse icon data from Divi 5 icon picker or legacy options into glyph and font family.
	 *
	 * @param mixed $icon Raw icon attribute value (array, json string, unicode string, or legacy slug).
	 * @return array Decoded icon info containing 'glyph', 'font_family', and 'weight'.
	 */
	public static function parse_icon_data( $icon, $default_unicode = '&#x33;' ) {
		$unicode = '';
		$type    = 'divi';
		$weight  = '400';

		if ( is_string( $icon ) ) {
			$trimmed = trim( $icon );
			if ( 0 === strpos( $trimmed, '{' ) ) {
				$decoded = json_decode( $trimmed, true );
				if ( is_array( $decoded ) ) {
					$unicode = $decoded['unicode'] ?? '';
					$type    = $decoded['type'] ?? 'divi';
					$weight  = $decoded['weight'] ?? '400';
				}
			} else {
				$unicode = $trimmed;
			}
		} elseif ( is_array( $icon ) ) {
			if ( isset( $icon['desktop']['value'] ) ) {
				return self::parse_icon_data( $icon['desktop']['value'], $default_unicode );
			}
			$unicode = $icon['unicode'] ?? '';
			$type    = $icon['type'] ?? 'divi';
			$weight  = $icon['weight'] ?? '400';
		}

		$font_family = ( 'fa' === $type ) ? 'FontAwesome' : 'ETmodules';

		$legacy_map = array(
			'chevron' => '&#x33;',
			'caret'   => '&#x23;',
			'angle'   => '&#x3b;',
			'arrow'   => '&#x35;',
			'plus'    => '&#x4c;',
		);

		if ( isset( $legacy_map[ $unicode ] ) ) {
			$unicode     = $legacy_map[ $unicode ];
			$font_family = 'ETmodules';
		}

		if ( empty( $unicode ) ) {
			$unicode     = $default_unicode;
			$font_family = 'ETmodules';
		}

		$decoded_glyph = html_entity_decode( $unicode, ENT_QUOTES, 'UTF-8' );

		return array(
			'glyph'       => $decoded_glyph,
			'font_family' => $font_family,
			'weight'      => $weight,
		);
	}
}
