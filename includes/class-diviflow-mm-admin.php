<?php
/**
 * Admin menus and documentation guide management.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles WordPress admin menus and user guide pages.
 */
class Diviflow_MM_Admin {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_admin_menus' ) );
	}

	/**
	 * Register Admin Menus.
	 *
	 * @return void
	 */
	public function register_admin_menus() {
		// Main Menu: Mega Menu (directly links to CPT list).
		add_menu_page(
			esc_html__( 'Mega Menus', 'diviflow-mega-menu-builder' ),
			esc_html__( 'Mega Menu', 'diviflow-mega-menu-builder' ),
			'edit_theme_options',
			'edit.php?post_type=' . Diviflow_MM_CPT::POST_TYPE,
			'',
			'dashicons-menu-alt3',
			29
		);

		// Submenu: All Mega Menus.
		add_submenu_page(
			'edit.php?post_type=' . Diviflow_MM_CPT::POST_TYPE,
			esc_html__( 'All Mega Menus', 'diviflow-mega-menu-builder' ),
			esc_html__( 'All Mega Menus', 'diviflow-mega-menu-builder' ),
			'edit_theme_options',
			'edit.php?post_type=' . Diviflow_MM_CPT::POST_TYPE
		);

		// Submenu: Add New.
		add_submenu_page(
			'edit.php?post_type=' . Diviflow_MM_CPT::POST_TYPE,
			esc_html__( 'Add New Mega Menu', 'diviflow-mega-menu-builder' ),
			esc_html__( 'Add New', 'diviflow-mega-menu-builder' ),
			'edit_theme_options',
			'post-new.php?post_type=' . Diviflow_MM_CPT::POST_TYPE
		);

		// Submenu: User Guide.
		add_submenu_page(
			'edit.php?post_type=' . Diviflow_MM_CPT::POST_TYPE,
			esc_html__( 'Mega Menu Guide', 'diviflow-mega-menu-builder' ),
			esc_html__( 'Guide', 'diviflow-mega-menu-builder' ),
			'edit_theme_options',
			'diviflow-guide',
			array( $this, 'render_guide_page' )
		);
	}

	/**
	 * Render the Clean Instructions & Documentation Guide page.
	 *
	 * @return void
	 */
	public function render_guide_page() {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		global $wpdb;
		$wp_version  = get_bloginfo( 'version' );
		$php_version = PHP_VERSION;
		$db_version  = ! empty( $wpdb ) && method_exists( $wpdb, 'db_version' ) ? $wpdb->db_version() : 'Unknown';

		$divi_version = defined( 'ET_BUILDER_PRODUCT_VERSION' ) ? ET_BUILDER_PRODUCT_VERSION : '';
		if ( empty( $divi_version ) && function_exists( 'wp_get_theme' ) ) {
			$theme = wp_get_theme( 'Divi' );
			if ( $theme->exists() ) {
				$divi_version = $theme->get( 'Version' );
			} else {
				$active_theme = wp_get_theme();
				$divi_version = $active_theme->get( 'Version' );
			}
		}
		$divi_active = Diviflow_MM_Core::get_instance()->is_divi_active();
		$divi_5      = function_exists( 'et_builder_d5_enabled' ) && et_builder_d5_enabled();
		if ( ! $divi_active ) {
			$divi_version = __( 'Not detected', 'diviflow-mega-menu-builder' );
		} elseif ( empty( $divi_version ) ) {
			$divi_version = __( 'Unknown', 'diviflow-mega-menu-builder' );
		}

		if ( ! $divi_active ) {
			$status_color = '#dc2626';
			$status_text  = __( 'Divi not active', 'diviflow-mega-menu-builder' );
		} elseif ( $divi_5 ) {
			$status_color = '#10b981';
			$status_text  = __( 'Divi 5 module active', 'diviflow-mega-menu-builder' );
		} else {
			$status_color = '#d97706';
			$status_text  = __( 'Divi 4 (legacy) module active', 'diviflow-mega-menu-builder' );
		}
		?>
		<div class="wrap diviflow-admin-wrap" style="max-width: 1560px; margin-right: 20px;">
			<div style="background: #ffffff; padding: 22px 28px; border-radius: 10px; border: 1px solid #e2e8f0; margin-bottom: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
				<h1 style="display: flex; align-items: center; gap: 12px; margin: 0 0 6px 0; font-size: 24px; color: #0f172a; font-weight: 700;">
					<span class="dashicons dashicons-menu-alt3" style="color: #6366f1; font-size: 32px; width: 32px; height: 32px;"></span>
					<?php echo esc_html__( 'Mega Menu Builder for Divi', 'diviflow-mega-menu-builder' ); ?>
				</h1>
				<p class="description" style="font-size: 14.5px; margin: 0; color: #64748b;">
					<?php echo esc_html__( 'Design and manage interactive, responsive mega menus built natively with the Divi Visual Builder.', 'diviflow-mega-menu-builder' ); ?>
				</p>
			</div>

			<div style="display: grid; grid-template-columns: minmax(0, 1fr) 380px; gap: 24px; align-items: start;">
				<div>
					<!-- How To Build Mega Menus (Prominently at the top) -->
					<div class="card" style="padding: 28px; max-width: none; margin: 0; border-radius: 10px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
						<div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 24px;">
							<h2 style="margin: 0; font-size: 19px; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 10px;">
								<span class="dashicons dashicons-book-alt" style="color: #4f46e5; font-size: 22px;"></span>
								<?php echo esc_html__( 'How To Build Mega Menus', 'diviflow-mega-menu-builder' ); ?>
							</h2>
							<span style="font-size: 12.5px; background: #e0e7ff; color: #4338ca; padding: 4px 12px; border-radius: 9999px; font-weight: 600;">
								<?php echo esc_html__( 'Getting Started Guide', 'diviflow-mega-menu-builder' ); ?>
							</span>
						</div>

						<!-- Method 1 -->
						<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; margin-bottom: 22px;">
							<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
								<span style="background: #4f46e5; color: #ffffff; width: 26px; height: 26px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">1</span>
								<h3 style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 600;">
									<?php echo esc_html__( 'Method 1: Standard Navigation Menu Integration', 'diviflow-mega-menu-builder' ); ?>
								</h3>
							</div>
							<p style="margin: 0 0 14px 0; color: #475569; font-size: 13.5px;">
								<?php echo esc_html__( 'Recommended for standard header navigation using WordPress Appearance > Menus.', 'diviflow-mega-menu-builder' ); ?>
							</p>
							<ol style="line-height: 1.85; padding-left: 20px; margin: 0; color: #334155; font-size: 13.5px;">
								<li><?php echo esc_html__( 'Navigate to Mega Menu > Add New and click "Use Divi Builder" to design your mega menu layout visually.', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'Go to Appearance > Menus in your WordPress dashboard.', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'Click to expand any top-level menu item.', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'Check "Enable Mega Menu for this item" and select your newly created Divi layout.', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'Choose Width (Full Width, Container Width, or Custom) and Trigger (Hover or Click).', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'Click Save Menu. Your mega menu is live and responsive!', 'diviflow-mega-menu-builder' ); ?></li>
							</ol>
						</div>

						<!-- Method 2 -->
						<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px; margin-bottom: 22px;">
							<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
								<span style="background: #4f46e5; color: #ffffff; width: 26px; height: 26px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">2</span>
								<h3 style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 600;">
									<?php echo esc_html__( 'Method 2: Direct Element Trigger in Divi Theme Builder', 'diviflow-mega-menu-builder' ); ?>
								</h3>
							</div>
							<p style="margin: 0 0 14px 0; color: #475569; font-size: 13.5px;">
								<?php echo esc_html__( 'Ideal if you are designing a custom header with Divi Theme Builder modules (such as Text, Blurb, or Button modules):', 'diviflow-mega-menu-builder' ); ?>
							</p>
							<ol style="line-height: 1.85; padding-left: 20px; margin: 0; color: #334155; font-size: 13.5px;">
								<li><?php echo esc_html__( 'Add the CSS class "df-mega-trigger" to your Divi module in Advanced > CSS ID & Classes.', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'Add the custom attribute data-df-mega-id="[LAYOUT_ID]" to the module in Advanced > Attributes.', 'diviflow-mega-menu-builder' ); ?></li>
								<li><?php echo esc_html__( 'The mega menu automatically binds hover and click triggers and opens directly underneath that element!', 'diviflow-mega-menu-builder' ); ?></li>
							</ol>
						</div>

						<!-- Method 3 -->
						<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 22px;">
							<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
								<span style="background: #4f46e5; color: #ffffff; width: 26px; height: 26px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;">3</span>
								<h3 style="margin: 0; color: #1e293b; font-size: 16px; font-weight: 600;">
									<?php echo esc_html__( 'Method 3: Shortcode Embed', 'diviflow-mega-menu-builder' ); ?>
								</h3>
							</div>
							<p style="margin: 0 0 12px 0; color: #475569; font-size: 13.5px;">
								<?php echo esc_html__( 'You can embed any mega menu layout inside any page, template, or code block using the shortcode:', 'diviflow-mega-menu-builder' ); ?>
							</p>
							<code style="display: block; padding: 12px 16px; background: #0f172a; color: #93c5fd; border-radius: 6px; font-size: 13px; font-family: monospace;">
								[diviflow_mega_menu id="123" width="container" align="center"]
							</code>
						</div>
					</div>
				</div>

				<!-- Right Column: System Status, Quick Links & Plugin Info -->
				<div>
					<!-- Divi 5 Native Engine & System Check Status -->
					<div class="card" style="padding: 22px; max-width: none; margin: 0 0 24px 0; border-radius: 10px; border: 1px solid #e2e8f0; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
							<span class="dashicons dashicons-superhero" style="color: #6366f1; font-size: 20px;"></span>
							<h3 style="margin: 0; font-size: 15px; color: #0f172a; font-weight: 600;">
								<?php echo esc_html__( 'System Status', 'diviflow-mega-menu-builder' ); ?>
							</h3>
						</div>

						<div style="display: flex; flex-direction: column; gap: 10px;">
							<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px dashed #f1f5f9;">
								<span style="color: #64748b; font-weight: 500;"><?php echo esc_html__( 'Engine Status:', 'diviflow-mega-menu-builder' ); ?></span>
								<span style="color: <?php echo esc_attr( $status_color ); ?>; font-weight: 600; display: flex; align-items: center; gap: 4px;">
									<span style="width: 7px; height: 7px; background: <?php echo esc_attr( $status_color ); ?>; border-radius: 50%; display: inline-block;"></span>
									<?php echo esc_html( $status_text ); ?>
								</span>
							</div>
							<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px dashed #f1f5f9;">
								<span style="color: #64748b; font-weight: 500;"><?php echo esc_html__( 'Divi Version:', 'diviflow-mega-menu-builder' ); ?></span>
								<span style="font-weight: 600; color: #0f172a; background: #f1f5f9; padding: 2px 8px; border-radius: 4px;"><?php echo esc_html( $divi_version ); ?></span>
							</div>
							<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px dashed #f1f5f9;">
								<span style="color: #64748b; font-weight: 500;"><?php echo esc_html__( 'WordPress Version:', 'diviflow-mega-menu-builder' ); ?></span>
								<span style="font-weight: 600; color: #0f172a; background: #f1f5f9; padding: 2px 8px; border-radius: 4px;"><?php echo esc_html( $wp_version ); ?></span>
							</div>
							<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px dashed #f1f5f9;">
								<span style="color: #64748b; font-weight: 500;"><?php echo esc_html__( 'Plugin Version:', 'diviflow-mega-menu-builder' ); ?></span>
								<span style="font-weight: 600; color: #4338ca; background: #e0e7ff; padding: 2px 8px; border-radius: 4px;"><?php echo esc_html( DIVIFLOW_MM_VERSION ); ?></span>
							</div>
							<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px dashed #f1f5f9;">
								<span style="color: #64748b; font-weight: 500;"><?php echo esc_html__( 'PHP Version:', 'diviflow-mega-menu-builder' ); ?></span>
								<span style="font-weight: 600; color: #0f172a;"><?php echo esc_html( $php_version ); ?></span>
							</div>
							<div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
								<span style="color: #64748b; font-weight: 500;"><?php echo esc_html__( 'Database Version:', 'diviflow-mega-menu-builder' ); ?></span>
								<span style="font-weight: 600; color: #0f172a;"><?php echo esc_html( $db_version ); ?></span>
							</div>
						</div>
					</div>

					<!-- Quick Links -->
					<div class="card" style="padding: 22px; max-width: none; margin: 0 0 24px 0; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
						<div style="display: flex; align-items: center; gap: 8px; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
							<span class="dashicons dashicons-external" style="color: #6366f1; font-size: 18px;"></span>
							<h3 style="margin: 0; font-size: 15px; color: #0f172a; font-weight: 600;">
								<?php echo esc_html__( 'Quick Links', 'diviflow-mega-menu-builder' ); ?>
							</h3>
						</div>
						<ul style="line-height: 2.2; padding-left: 15px; margin: 0; font-size: 13.5px;">
							<li><a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=' . Diviflow_MM_CPT::POST_TYPE ) ); ?>">+ <?php echo esc_html__( 'Create New Mega Menu', 'diviflow-mega-menu-builder' ); ?></a></li>
							<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=' . Diviflow_MM_CPT::POST_TYPE ) ); ?>"><?php echo esc_html__( 'View All Mega Menus', 'diviflow-mega-menu-builder' ); ?></a></li>
							<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php echo esc_html__( 'Manage WordPress Menus', 'diviflow-mega-menu-builder' ); ?></a></li>
							<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=et_theme_builder' ) ); ?>"><?php echo esc_html__( 'Divi Theme Builder', 'diviflow-mega-menu-builder' ); ?></a></li>
						</ul>
					</div>

					<!-- Plugin Info -->
					<div class="card" style="padding: 22px; max-width: none; margin: 0; border-left: 4px solid #6366f1; border-radius: 10px; border: 1px solid #e2e8f0; border-left-width: 4px; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
						<h3 style="margin-top: 0; color: #1e293b; font-size: 15px; margin-bottom: 12px; font-weight: 600;">
							<?php echo esc_html__( 'Plugin Info', 'diviflow-mega-menu-builder' ); ?>
						</h3>
						<p style="margin: 0 0 8px 0; font-size: 13px;"><strong><?php echo esc_html__( 'Plugin:', 'diviflow-mega-menu-builder' ); ?></strong> <?php echo esc_html__( 'Mega Menu Builder', 'diviflow-mega-menu-builder' ); ?></p>
						<p style="margin: 0; font-size: 13px;"><strong><?php echo esc_html__( 'Compatibility:', 'diviflow-mega-menu-builder' ); ?></strong> <?php echo esc_html__( 'Divi 5 (native module), Divi 4 (legacy module)', 'diviflow-mega-menu-builder' ); ?></p>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
