<?php
/**
 * Custom Post Type registration and Divi Builder support.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles the registration of the Mega Menu Custom Post Type.
 */
class Diviflow_MM_CPT {

	/**
	 * Post type identifier.
	 *
	 * @var string
	 */
	const POST_TYPE = 'df_mega_menu';

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_filter( 'et_builder_post_types', array( $this, 'enable_divi_builder' ) );
		add_filter( 'et_builder_always_enabled_post_types', array( $this, 'enable_divi_builder' ) );
		add_filter( 'et_builder_third_party_post_types', array( $this, 'enable_divi_builder' ) );
		add_filter( 'et_fb_post_types', array( $this, 'enable_divi_builder' ) );
		add_filter( 'et_builder_fb_enabled_for_post', array( $this, 'enable_fb_for_post' ), 10, 2 );
		add_filter( 'template_include', array( $this, 'load_builder_canvas_template' ), 99 );
		add_filter( 'manage_' . self::POST_TYPE . '_posts_columns', array( $this, 'register_columns' ), 99 );
		add_action( 'manage_' . self::POST_TYPE . '_posts_custom_column', array( $this, 'render_column_content' ), 10, 2 );

		// Page Attributes Template support and automatic Blank Page default.
		add_filter( 'theme_' . self::POST_TYPE . '_templates', array( $this, 'register_cpt_page_templates' ), 10, 4 );
		add_filter( 'get_post_metadata', array( $this, 'filter_default_page_template' ), 10, 4 );
		add_action( 'save_post_' . self::POST_TYPE, array( $this, 'save_default_page_template' ), 10, 2 );
		add_action( 'wp_insert_post', array( $this, 'set_initial_page_template' ), 10, 3 );
		add_filter( 'et_theme_builder_template_layouts', array( $this, 'suppress_tb_layouts_for_mega_menu' ) );

		// SEO, Sitemaps, and Search Engine Indexing exclusions.
		$this->setup_seo_exclusions();
	}

	/**
	 * Register the df_mega_menu custom post type.
	 *
	 * @return void
	 */
	public function register_post_type() {
		$labels = array(
			'name'               => esc_html__( 'Mega Menus', 'diviflow-mega-menu-builder' ),
			'singular_name'      => esc_html__( 'Mega Menu', 'diviflow-mega-menu-builder' ),
			'add_new'            => esc_html__( 'Add New Mega Menu', 'diviflow-mega-menu-builder' ),
			'add_new_item'       => esc_html__( 'Add New Mega Menu', 'diviflow-mega-menu-builder' ),
			'edit_item'          => esc_html__( 'Edit Mega Menu', 'diviflow-mega-menu-builder' ),
			'new_item'           => esc_html__( 'New Mega Menu', 'diviflow-mega-menu-builder' ),
			'view_item'          => esc_html__( 'View Mega Menu', 'diviflow-mega-menu-builder' ),
			'search_items'       => esc_html__( 'Search Mega Menus', 'diviflow-mega-menu-builder' ),
			'not_found'          => esc_html__( 'No Mega Menus found', 'diviflow-mega-menu-builder' ),
			'not_found_in_trash' => esc_html__( 'No Mega Menus found in Trash', 'diviflow-mega-menu-builder' ),
			'menu_name'          => esc_html__( 'Mega Menus', 'diviflow-mega-menu-builder' ),
		);

		$args = array(
			'labels'              => $labels,
			'public'              => false,            // Internal layout post type, NOT a public blog post.
			'publicly_queryable'  => true,             // Required for Divi Visual Builder preview iframe.
			'show_ui'             => true,             // Show WP Admin edit screens.
			'show_in_menu'        => false,            // Handled by our custom menu.
			'show_in_nav_menus'   => false,            // Exclude from Appearance > Menus picker.
			'show_in_admin_bar'   => false,            // Exclude from Admin Bar (+ New).
			'exclude_from_search' => true,             // Exclude from WordPress site search (?s=...).
			'query_var'           => true,
			'rewrite'             => array(
				'slug'       => 'df-mega-menu',
				'with_front' => false,
			),
			'capability_type'     => 'post',
			// Same capability as the plugin's admin menu: only users who can manage menus edit mega menus.
			'capabilities'        => array(
				'edit_posts'             => 'edit_theme_options',
				'edit_others_posts'      => 'edit_theme_options',
				'edit_private_posts'     => 'edit_theme_options',
				'edit_published_posts'   => 'edit_theme_options',
				'publish_posts'          => 'edit_theme_options',
				'read_private_posts'     => 'edit_theme_options',
				'delete_posts'           => 'edit_theme_options',
				'delete_others_posts'    => 'edit_theme_options',
				'delete_private_posts'   => 'edit_theme_options',
				'delete_published_posts' => 'edit_theme_options',
				'create_posts'           => 'edit_theme_options',
			),
			'map_meta_cap'        => true,
			'has_archive'         => false,
			'hierarchical'        => false,
			'menu_position'       => 28,
			'menu_icon'           => 'dashicons-menu-alt3',
			'supports'            => array( 'title', 'editor', 'revisions', 'page-attributes' ),
			'show_in_rest'        => true,
		);

		register_post_type( self::POST_TYPE, $args );

		// Auto-flush rewrite rules once if not flushed for current version
		$flushed_version = get_option( 'df_mega_menu_rules_flushed_version' );
		if ( $flushed_version !== DIVIFLOW_MM_VERSION ) {
			flush_rewrite_rules( false );
			update_option( 'df_mega_menu_rules_flushed_version', DIVIFLOW_MM_VERSION );
		}
	}

	/**
	 * Add post type to Divi Builder supported post types.
	 *
	 * @param array $post_types Array of supported post types.
	 * @return array
	 */
	public function enable_divi_builder( $post_types ) {
		if ( ! is_array( $post_types ) ) {
			$post_types = array();
		}
		if ( ! in_array( self::POST_TYPE, $post_types, true ) ) {
			$post_types[] = self::POST_TYPE;
		}
		return $post_types;
	}

	/**
	 * Force enable Visual Builder for df_mega_menu posts.
	 *
	 * @param bool $enabled Current enabled state.
	 * @param int  $post_id Post ID.
	 * @return bool
	 */
	public function enable_fb_for_post( $enabled, $post_id ) {
		if ( self::POST_TYPE === get_post_type( $post_id ) ) {
			return true;
		}
		return $enabled;
	}

	/**
	 * Load blank canvas template for frontend previews and visual builder.
	 *
	 * @param string $template Current template.
	 * @return string
	 */
	public function load_builder_canvas_template( $template ) {
		$post_id   = get_the_ID();
		$post_type = $post_id ? get_post_type( $post_id ) : get_query_var( 'post_type' );

		if ( is_singular( self::POST_TYPE ) || self::POST_TYPE === $post_type ) {
			$divi_blank = get_template_directory() . '/page-template-blank.php';
			if ( file_exists( $divi_blank ) ) {
				return $divi_blank;
			}
			$canvas_template = DIVIFLOW_MM_DIR . 'templates/blank-builder-canvas.php';
			if ( file_exists( $canvas_template ) ) {
				return $canvas_template;
			}
		}
		return $template;
	}

	/**
	 * Register Blank Page template option for Mega Menus in Page Attributes.
	 *
	 * @param array    $post_templates Existing templates.
	 * @param WP_Theme $theme          Current theme.
	 * @param WP_Post  $post           Current post object.
	 * @param string   $post_type      Current post type.
	 * @return array
	 */
	public function register_cpt_page_templates( $post_templates, $theme, $post, $post_type ) {
		if ( ! is_array( $post_templates ) ) {
			$post_templates = array();
		}
		$divi_blank = get_template_directory() . '/page-template-blank.php';
		if ( file_exists( $divi_blank ) ) {
			$post_templates['page-template-blank.php'] = esc_html__( 'Blank Page', 'diviflow-mega-menu-builder' );
		}
		return $post_templates;
	}

	/**
	 * Filter post meta to ensure _wp_page_template defaults to page-template-blank.php for df_mega_menu.
	 *
	 * @param mixed  $value     Original value.
	 * @param int    $object_id Post ID.
	 * @param string $meta_key  Meta key.
	 * @param bool   $single    Whether to return a single value.
	 * @return mixed
	 */
	public function filter_default_page_template( $value, $object_id, $meta_key, $single ) {
		if ( '_wp_page_template' === $meta_key && $object_id ) {
			if ( self::POST_TYPE === get_post_type( $object_id ) ) {
				remove_filter( 'get_post_metadata', array( $this, 'filter_default_page_template' ), 10 );
				$saved = get_post_meta( $object_id, '_wp_page_template', true );
				add_filter( 'get_post_metadata', array( $this, 'filter_default_page_template' ), 10, 4 );

				if ( empty( $saved ) || 'default' === $saved ) {
					return $single ? 'page-template-blank.php' : array( 'page-template-blank.php' );
				}
			}
		}
		return $value;
	}

	/**
	 * Automatically ensure saved df_mega_menu posts have page-template-blank.php if not explicitly changed.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @return void
	 */
	public function save_default_page_template( $post_id, $post ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		// If template is empty or 'default', save it as page-template-blank.php
		remove_filter( 'get_post_metadata', array( $this, 'filter_default_page_template' ), 10 );
		$template = get_post_meta( $post_id, '_wp_page_template', true );
		add_filter( 'get_post_metadata', array( $this, 'filter_default_page_template' ), 10, 4 );

		if ( empty( $template ) || 'default' === $template ) {
			update_post_meta( $post_id, '_wp_page_template', 'page-template-blank.php' );
		}
	}

	/**
	 * Set page-template-blank.php on newly created df_mega_menu draft posts.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 * @param bool    $update  Whether this is an existing post update.
	 * @return void
	 */
	public function set_initial_page_template( $post_id, $post, $update ) {
		if ( ! $update && ! empty( $post->post_type ) && self::POST_TYPE === $post->post_type ) {
			update_post_meta( $post_id, '_wp_page_template', 'page-template-blank.php' );
		}
	}

	/**
	 * Suppress Theme Builder global header and footer injection for df_mega_menu requests.
	 *
	 * @param array $layouts Theme builder layouts array.
	 * @return array
	 */
	public function suppress_tb_layouts_for_mega_menu( $layouts ) {
		if ( is_singular( self::POST_TYPE ) || get_query_var( 'post_type' ) === self::POST_TYPE ) {
			return array();
		}
		return $layouts;
	}

	/**
	 * Register custom admin columns.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	public function register_columns( $columns ) {
		// Strip SEO columns if any SEO plugin tried to inject them into our Mega Menus list table.
		unset(
			$columns['rank_math_seo_details'],
			$columns['rank_math_title'],
			$columns['rank_math_desc'],
			$columns['wpseo-score'],
			$columns['wpseo-score-readability'],
			$columns['wpseo-title'],
			$columns['wpseo-metadesc'],
			$columns['wpseo-focuskw'],
			$columns['wpseo-links'],
			$columns['aioseo-details'],
			$columns['seopress_analysis']
		);

		$new_columns = array();
		foreach ( $columns as $key => $title ) {
			$new_columns[ $key ] = $title;
			if ( 'title' === $key ) {
				$new_columns['df_shortcode'] = esc_html__( 'Shortcode', 'diviflow-mega-menu-builder' );
				$new_columns['df_trigger']   = esc_html__( 'Trigger Class & Attribute', 'diviflow-mega-menu-builder' );
			}
		}
		return $new_columns;
	}

	/**
	 * Render custom column content.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 * @return void
	 */
	public function render_column_content( $column, $post_id ) {
		if ( 'df_shortcode' === $column ) {
			$shortcode = sprintf( '[diviflow_mega_menu id="%d"]', absint( $post_id ) );
			echo '<code>' . esc_html( $shortcode ) . '</code>';
		} elseif ( 'df_trigger' === $column ) {
			$class_attr = sprintf( 'class="df-mega-trigger" data-df-mega-id="%d"', absint( $post_id ) );
			echo '<code>' . esc_html( $class_attr ) . '</code>';
		}
	}

	/**
	 * Setup hooks to completely exclude df_mega_menu from SEO plugins, sitemaps, and web indexers.
	 *
	 * @return void
	 */
	private function setup_seo_exclusions() {
		// WordPress Core Sitemaps (WP 5.5+).
		add_filter( 'wp_sitemaps_post_types', array( $this, 'exclude_from_core_sitemaps' ) );

		// Rank Math SEO.
		add_filter( 'rank_math/metabox/post_type', array( $this, 'rank_math_exclude_metabox' ) );
		add_filter( 'rank_math/sitemap/exclude_post_type', array( $this, 'rank_math_exclude_sitemap' ), 10, 2 );
		add_filter( 'rank_math/excluded_post_types', array( $this, 'rank_math_excluded_post_types' ) );
		add_filter( 'rank_math/frontend/robots', array( $this, 'rank_math_robots_noindex' ) );

		// Yoast SEO.
		add_filter( 'wpseo_sitemap_exclude_post_type', array( $this, 'yoast_exclude_sitemap' ), 10, 2 );
		add_filter( 'wpseo_robots', array( $this, 'yoast_robots_noindex' ) );

		// All in One SEO (AIOSEO).
		add_filter( 'aioseo_sitemap_post_types', array( $this, 'aioseo_exclude_sitemap' ) );

		// SEOPress.
		add_filter( 'seopress_sitemaps_post_types', array( $this, 'seopress_exclude_sitemap' ) );

		// Remove SEO metaboxes from editor screen.
		add_action( 'add_meta_boxes', array( $this, 'remove_seo_metaboxes' ), 999 );

		// Global Robots Meta & HTTP headers (noindex, nofollow, noarchive).
		add_filter( 'wp_robots', array( $this, 'filter_wp_robots' ) );
		// template_redirect runs after the main query, so is_singular() is reliable here (unlike send_headers).
		add_action( 'template_redirect', array( $this, 'send_noindex_headers' ) );
	}

	/**
	 * Exclude post type from WordPress Core XML Sitemaps.
	 *
	 * @param array $post_types Sitemaps post types.
	 * @return array
	 */
	public function exclude_from_core_sitemaps( $post_types ) {
		if ( is_array( $post_types ) ) {
			unset( $post_types[ self::POST_TYPE ] );
		}
		return $post_types;
	}

	/**
	 * Remove Rank Math SEO metabox from df_mega_menu editor.
	 *
	 * @param array $post_types Post types supporting Rank Math metabox.
	 * @return array
	 */
	public function rank_math_exclude_metabox( $post_types ) {
		if ( is_array( $post_types ) ) {
			unset( $post_types[ self::POST_TYPE ] );
		}
		return $post_types;
	}

	/**
	 * Exclude df_mega_menu from Rank Math XML Sitemap.
	 *
	 * @param bool   $exclude Whether to exclude.
	 * @param string $type    Post type.
	 * @return bool
	 */
	public function rank_math_exclude_sitemap( $exclude, $type ) {
		if ( self::POST_TYPE === $type ) {
			return true;
		}
		return $exclude;
	}

	/**
	 * Exclude df_mega_menu from Rank Math analyzed post types.
	 *
	 * @param array $post_types Array of post types.
	 * @return array
	 */
	public function rank_math_excluded_post_types( $post_types ) {
		if ( is_array( $post_types ) && ! in_array( self::POST_TYPE, $post_types, true ) ) {
			$post_types[] = self::POST_TYPE;
		}
		return $post_types;
	}

	/**
	 * Force Rank Math robots to noindex, nofollow, noarchive.
	 *
	 * @param array $robots Current robots array.
	 * @return array
	 */
	public function rank_math_robots_noindex( $robots ) {
		if ( is_singular( self::POST_TYPE ) || get_query_var( 'post_type' ) === self::POST_TYPE ) {
			return array(
				'noindex'   => 'noindex',
				'nofollow'  => 'nofollow',
				'noarchive' => 'noarchive',
			);
		}
		return $robots;
	}

	/**
	 * Exclude df_mega_menu from Yoast SEO XML Sitemap.
	 *
	 * @param bool   $exclude   Whether to exclude.
	 * @param string $post_type Post type.
	 * @return bool
	 */
	public function yoast_exclude_sitemap( $exclude, $post_type ) {
		if ( self::POST_TYPE === $post_type ) {
			return true;
		}
		return $exclude;
	}

	/**
	 * Force Yoast robots to noindex, nofollow, noarchive.
	 *
	 * @param string $robots Robots string.
	 * @return string
	 */
	public function yoast_robots_noindex( $robots ) {
		if ( is_singular( self::POST_TYPE ) || get_query_var( 'post_type' ) === self::POST_TYPE ) {
			return 'noindex,nofollow,noarchive';
		}
		return $robots;
	}

	/**
	 * Exclude df_mega_menu from All in One SEO XML Sitemap.
	 *
	 * @param array $post_types Post types.
	 * @return array
	 */
	public function aioseo_exclude_sitemap( $post_types ) {
		if ( is_array( $post_types ) ) {
			return array_values( array_diff( $post_types, array( self::POST_TYPE ) ) );
		}
		return $post_types;
	}

	/**
	 * Exclude df_mega_menu from SEOPress XML Sitemap.
	 *
	 * @param array $post_types Post types.
	 * @return array
	 */
	public function seopress_exclude_sitemap( $post_types ) {
		if ( is_array( $post_types ) ) {
			unset( $post_types[ self::POST_TYPE ] );
		}
		return $post_types;
	}

	/**
	 * Remove SEO metaboxes from editor screen.
	 *
	 * @return void
	 */
	public function remove_seo_metaboxes() {
		// Rank Math
		remove_meta_box( 'rank_math_metabox', self::POST_TYPE, 'normal' );
		remove_meta_box( 'rank_math_metabox', self::POST_TYPE, 'side' );
		remove_meta_box( 'rank_math_metabox', self::POST_TYPE, 'advanced' );

		// Yoast SEO
		remove_meta_box( 'wpseo_meta', self::POST_TYPE, 'normal' );
		remove_meta_box( 'wpseo_meta', self::POST_TYPE, 'side' );
		remove_meta_box( 'wpseo_meta', self::POST_TYPE, 'advanced' );

		// All in One SEO
		remove_meta_box( 'aioseo-settings', self::POST_TYPE, 'normal' );
		remove_meta_box( 'aioseo-settings', self::POST_TYPE, 'side' );

		// SEOPress
		remove_meta_box( 'seopress_cpt', self::POST_TYPE, 'normal' );

		// The SEO Framework
		remove_meta_box( 'theseoframework-inpost-box', self::POST_TYPE, 'normal' );
		remove_meta_box( 'theseoframework-inpost-box', self::POST_TYPE, 'side' );
	}

	/**
	 * Filter WordPress core robots to enforce noindex, nofollow, noarchive.
	 *
	 * @param array $robots Robots directive array.
	 * @return array
	 */
	public function filter_wp_robots( $robots ) {
		if ( is_singular( self::POST_TYPE ) || get_query_var( 'post_type' ) === self::POST_TYPE ) {
			$robots['noindex']   = true;
			$robots['nofollow']  = true;
			$robots['noarchive'] = true;
		}
		return $robots;
	}

	/**
	 * Send HTTP X-Robots-Tag header.
	 *
	 * @return void
	 */
	public function send_noindex_headers() {
		if ( headers_sent() ) {
			return;
		}
		if ( is_singular( self::POST_TYPE ) || get_query_var( 'post_type' ) === self::POST_TYPE ) {
			header( 'X-Robots-Tag: noindex, nofollow, noarchive', true );
		}
	}
}
