<?php
/**
 * Nav Menu custom fields, modal control panel, and frontend menu integration.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles WordPress Navigation Menu integration for Diviflow.
 */
class Diviflow_MM_Nav {

	/**
	 * Meta key prefix.
	 *
	 * @var string
	 */
	const META_PREFIX = '_diviflow_mm_';

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Admin nav menu fields & modals.
		add_action( 'wp_nav_menu_item_custom_fields', array( $this, 'render_menu_item_fields' ), 10, 4 );
		add_action( 'wp_update_nav_menu_item', array( $this, 'save_menu_item_fields' ), 10, 3 );
		add_action( 'wp_update_nav_menu', array( $this, 'save_menu_level_meta' ), 10, 2 );
		add_action( 'admin_footer-nav-menus.php', array( $this, 'render_admin_modals' ) );
		add_action( 'admin_footer-nav-menus.php', array( $this, 'render_menu_settings_markup' ) );

		// AJAX endpoints.
		add_action( 'wp_ajax_diviflow_mm_get_menu_item_settings', array( $this, 'ajax_get_menu_item_settings' ) );
		add_action( 'wp_ajax_diviflow_mm_save_menu_item_settings', array( $this, 'ajax_save_menu_item_settings' ) );
		add_action( 'wp_ajax_diviflow_mm_get_or_create_layout', array( $this, 'ajax_get_or_create_layout' ) );
		add_action( 'wp_ajax_diviflow_mm_save_menu_enabled', array( $this, 'ajax_save_menu_enabled' ) );
		add_action( 'wp_ajax_diviflow_mm_get_post_details', array( $this, 'ajax_get_post_details' ) );
		add_action( 'wp_ajax_diviflow_mm_update_post_content', array( $this, 'ajax_update_post_content' ) );

		// Frontend filters.
		add_filter( 'wp_nav_menu_objects', array( $this, 'modify_menu_objects' ), 10, 2 );
		add_filter( 'walker_nav_menu_start_el', array( $this, 'inject_mega_menu_html' ), 10, 4 );
		add_filter( 'nav_menu_css_class', array( $this, 'add_nav_menu_classes' ), 10, 4 );
	}

	/**
	 * Allowed values for each select-type mega menu setting (first = default).
	 *
	 * @var array
	 */
	const ALLOWED_CHOICES = array(
		'width'     => array( 'container', 'fullwidth', 'custom' ),
		'align'     => array( 'center', 'left', 'right', 'item-center', 'item-left' ),
		'trigger'   => array( 'hover', 'click' ),
		'animation' => array( 'fade', 'slide', 'zoom', 'none' ),
	);

	/**
	 * Restrict a setting to its allowed values, falling back to the default.
	 *
	 * @param string $setting Setting key (width, align, trigger, animation).
	 * @param mixed  $value   Raw value.
	 * @return string
	 */
	public static function sanitize_choice( $setting, $value ) {
		$allowed = self::ALLOWED_CHOICES[ $setting ];
		$value   = sanitize_key( (string) $value );
		return in_array( $value, $allowed, true ) ? $value : $allowed[0];
	}

	/**
	 * Sanitize a CSS width value (e.g. 850px, 80%, 60rem, 90vw). Returns '' if invalid.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function sanitize_css_width( $value ) {
		$value = trim( sanitize_text_field( (string) $value ) );
		if ( is_numeric( $value ) ) {
			return absint( $value ) . 'px';
		}
		return preg_match( '/^\d+(\.\d+)?(px|%|em|rem|vw)$/', $value ) ? $value : '';
	}

	/**
	 * Whether an ID refers to an existing nav menu item.
	 *
	 * @param int $item_id Post ID.
	 * @return bool
	 */
	private function is_valid_menu_item( $item_id ) {
		return $item_id > 0 && 'nav_menu_item' === get_post_type( $item_id );
	}

	/**
	 * Whether an ID refers to a layout post a mega menu may use.
	 *
	 * @param int $layout_id Post ID.
	 * @return bool
	 */
	private function is_valid_layout( $layout_id ) {
		return $layout_id > 0 && in_array( get_post_type( $layout_id ), Diviflow_MM_Renderer::allowed_layout_post_types(), true );
	}

	/**
	 * Whether the current user may read/write a mega menu layout post via AJAX.
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private function can_edit_mega_menu_post( $post_id ) {
		return $post_id > 0
			&& Diviflow_MM_CPT::POST_TYPE === get_post_type( $post_id )
			&& current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Whether mega menus are enabled for a whole nav menu (menu-level toggle).
	 *
	 * Menus without a stored value are treated as enabled for backwards compatibility;
	 * only an explicit '0' disables mega menus for the menu.
	 *
	 * @param int $menu_id Nav menu term ID.
	 * @return bool
	 */
	public static function is_menu_id_enabled( $menu_id ) {
		return '0' !== get_term_meta( absint( $menu_id ), self::META_PREFIX . 'menu_enabled', true );
	}

	/**
	 * Whether the menu being rendered (from wp_nav_menu() args) has mega menus enabled.
	 *
	 * @param \stdClass|array|null $args wp_nav_menu() arguments.
	 * @return bool
	 */
	private function is_menu_enabled( $args ) {
		$args = (object) $args;
		$menu = ! empty( $args->menu ) ? wp_get_nav_menu_object( $args->menu ) : false;

		if ( ! $menu && ! empty( $args->theme_location ) ) {
			$locations = get_nav_menu_locations();
			if ( ! empty( $locations[ $args->theme_location ] ) ) {
				$menu = wp_get_nav_menu_object( $locations[ $args->theme_location ] );
			}
		}

		// Unknown menu (e.g. custom walker usage): don't block rendering.
		if ( ! $menu ) {
			return true;
		}

		return self::is_menu_id_enabled( $menu->term_id );
	}

	/**
	 * Get the currently edited nav menu ID on nav-menus.php.
	 *
	 * @return int
	 */
	public function get_current_menu_id() {
		$nav_menus = wp_get_nav_menus( array( 'orderby' => 'name' ) );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$selected_id = isset( $_REQUEST['menu'] ) ? absint( $_REQUEST['menu'] ) : 0;
		if ( $selected_id > 0 && is_nav_menu( $selected_id ) ) {
			return $selected_id;
		}

		$recently_edited = absint( get_user_option( 'nav_menu_recently_edited' ) );
		if ( ! empty( $recently_edited ) && is_nav_menu( $recently_edited ) ) {
			return $recently_edited;
		}

		if ( ! empty( $nav_menus ) ) {
			return (int) $nav_menus[0]->term_id;
		}

		return 0;
	}

	/**
	 * Output menu-level settings markup for Appearance > Menus.
	 *
	 * @return void
	 */
	public function render_menu_settings_markup() {
		$menu_id = $this->get_current_menu_id();
		$enabled = self::is_menu_id_enabled( $menu_id );
		?>
		<script type="text/html" id="tmpl-diviflow-options-megamenu">
			<div class="diviflow-options-megamenu-wrap" id="diviflow-options-megamenu">
				<div class="df-menu-settings-head">
					<span class="df-badge-pill"><?php esc_html_e( 'Diviflow', 'diviflow-mega-menu-builder' ); ?></span>
					<strong><?php esc_html_e( 'Diviflow Megamenu', 'diviflow-mega-menu-builder' ); ?></strong>
				</div>
				<div class="df-menu-settings-body">
					<label for="diviflow-menu-metabox-input-is-enabled" class="df-checkbox-label">
						<input name="diviflow_menu_is_enabled" type="checkbox" <?php checked( $enabled, true ); ?> id="diviflow-menu-metabox-input-is-enabled" class="diviflow-menu-is-enabled" value="1" data-menu-id="<?php echo esc_attr( $menu_id ); ?>" />
						<span><?php esc_html_e( 'Enable this menu for Megamenu content', 'diviflow-mega-menu-builder' ); ?></span>
					</label>
					<p class="description">
						<?php esc_html_e( 'After enabling this, click the "Mega Menu" button on any menu item above to configure settings and design mega menu layouts with Divi Visual Builder.', 'diviflow-mega-menu-builder' ); ?>
					</p>
				</div>
			</div>
		</script>
		<?php
	}

	/**
	 * Output admin modals for Mega Menu item settings and Divi Builder canvas.
	 *
	 * @return void
	 */
	public function render_admin_modals() {
		?>
		<!-- Diviflow Menu Item Settings Modal -->
		<div id="diviflow-menu-control-modal" class="df-modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="df-modal-title-text">
			<div class="df-modal-box">
				<div class="df-modal-header">
					<div class="df-modal-header-title">
						<span class="df-modal-badge-icon">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
						</span>
						<h3 id="df-modal-title-text"><?php esc_html_e( 'Mega Menu Settings', 'diviflow-mega-menu-builder' ); ?>: <span id="df-current-item-name"></span></h3>
					</div>
					<button type="button" class="df-modal-close" aria-label="<?php esc_attr_e( 'Close', 'diviflow-mega-menu-builder' ); ?>">&times;</button>
				</div>

				<div class="df-modal-nav">
					<button type="button" class="df-tab-btn active" data-tab="content">
						<span class="dashicons dashicons-layout"></span> <?php esc_html_e( 'Content', 'diviflow-mega-menu-builder' ); ?>
					</button>
					<button type="button" class="df-tab-btn" data-tab="settings">
						<span class="dashicons dashicons-admin-settings"></span> <?php esc_html_e( 'Settings', 'diviflow-mega-menu-builder' ); ?>
					</button>
					<button type="button" class="df-tab-btn" data-tab="badge">
						<span class="dashicons dashicons-tag"></span> <?php esc_html_e( 'Badge', 'diviflow-mega-menu-builder' ); ?>
					</button>
					<button type="button" class="df-tab-btn" data-tab="icon">
						<span class="dashicons dashicons-star-filled"></span> <?php esc_html_e( 'Icon', 'diviflow-mega-menu-builder' ); ?>
					</button>
				</div>

				<div class="df-modal-body">
					<!-- Tab: Content -->
					<div class="df-tab-panel active" id="df-tab-content">
						<div class="df-setting-card">
							<div class="df-card-text">
								<strong><?php esc_html_e( 'Mega Menu Enabled', 'diviflow-mega-menu-builder' ); ?></strong>
								<span><?php esc_html_e( 'Show mega menu dropdown for this menu item', 'diviflow-mega-menu-builder' ); ?></span>
							</div>
							<label class="df-switch">
								<input type="checkbox" id="df-item-enabled-input" value="1" />
								<span class="df-slider"></span>
							</label>
						</div>

						<div class="df-builder-card" id="df-builder-section">
							<div class="df-builder-cta-box">
								<button type="button" id="df-trigger-divi-builder" class="df-divi-btn">
									<span class="df-divi-icon">
										<svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
									</span>
									<span class="df-divi-btn-label"><?php esc_html_e( 'Edit Mega-Menu Content with Divi Builder', 'diviflow-mega-menu-builder' ); ?></span>
									<span class="dashicons dashicons-arrow-right-alt2 df-divi-btn-arrow"></span>
								</button>
								<p class="df-builder-hint">
									<?php esc_html_e( 'Opens Divi Visual Builder in a popup to design this mega menu layout visually with sections, rows, and modules.', 'diviflow-mega-menu-builder' ); ?>
								</p>
							</div>

							<div class="df-layout-selector-row">
								<label for="df-item-layout-select">
									<strong><?php esc_html_e( 'Linked Layout:', 'diviflow-mega-menu-builder' ); ?></strong>
								</label>
								<select id="df-item-layout-select" class="df-select-field">
									<option value="0"><?php esc_html_e( '— Auto-created for this item —', 'diviflow-mega-menu-builder' ); ?></option>
								</select>
							</div>
						</div>
					</div>

					<!-- Tab: Settings -->
					<div class="df-tab-panel" id="df-tab-settings">
						<div class="df-form-group">
							<label><strong><?php esc_html_e( 'Dropdown Width', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<div class="df-radio-group" id="df-width-radio-group">
								<label class="df-radio-label">
									<input type="radio" name="df_width_opt" value="container" checked />
									<span><?php esc_html_e( 'Container Width (Default)', 'diviflow-mega-menu-builder' ); ?></span>
								</label>
								<label class="df-radio-label">
									<input type="radio" name="df_width_opt" value="fullwidth" />
									<span><?php esc_html_e( 'Full Width (100vw)', 'diviflow-mega-menu-builder' ); ?></span>
								</label>
								<label class="df-radio-label">
									<input type="radio" name="df_width_opt" value="custom" />
									<span><?php esc_html_e( 'Custom Width', 'diviflow-mega-menu-builder' ); ?></span>
								</label>
							</div>
						</div>

						<div class="df-form-group" id="df-custom-width-wrap" style="display:none;">
							<label for="df-custom-width-input"><strong><?php esc_html_e( 'Custom Width (px or %)', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<input type="text" id="df-custom-width-input" class="df-input-text" placeholder="850px" />
						</div>

						<div class="df-form-group">
							<label for="df-align-select"><strong><?php esc_html_e( 'Dropdown Position / Alignment', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<select id="df-align-select" class="df-select-field">
								<option value="center"><?php esc_html_e( 'Center to Header Container (Recommended)', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="left"><?php esc_html_e( 'Left to Header Container', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="right"><?php esc_html_e( 'Right to Header Container', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="item-center"><?php esc_html_e( 'Center to Menu Item', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="item-left"><?php esc_html_e( 'Left to Menu Item', 'diviflow-mega-menu-builder' ); ?></option>
							</select>
						</div>

						<div class="df-form-group">
							<label for="df-anim-select"><strong><?php esc_html_e( 'Animation', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<select id="df-anim-select" class="df-select-field">
								<option value="fade"><?php esc_html_e( 'Fade In', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="slide"><?php esc_html_e( 'Slide Down', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="zoom"><?php esc_html_e( 'Zoom In', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="none"><?php esc_html_e( 'None', 'diviflow-mega-menu-builder' ); ?></option>
							</select>
						</div>

						<div class="df-form-group">
							<label for="df-trigger-select"><strong><?php esc_html_e( 'Trigger Type', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<select id="df-trigger-select" class="df-select-field">
								<option value="hover"><?php esc_html_e( 'Hover', 'diviflow-mega-menu-builder' ); ?></option>
								<option value="click"><?php esc_html_e( 'Click', 'diviflow-mega-menu-builder' ); ?></option>
							</select>
						</div>
					</div>

					<!-- Tab: Badge -->
					<div class="df-tab-panel" id="df-tab-badge">
						<div class="df-form-group">
							<label for="df-badge-text-input"><strong><?php esc_html_e( 'Badge Text', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<input type="text" id="df-badge-text-input" class="df-input-text" placeholder="<?php esc_attr_e( 'e.g. HOT, NEW, SALE', 'diviflow-mega-menu-builder' ); ?>" />
						</div>

						<div class="df-color-row">
							<div class="df-color-item">
								<label for="df-badge-color-input"><strong><?php esc_html_e( 'Badge Text Color', 'diviflow-mega-menu-builder' ); ?></strong></label>
								<input type="text" id="df-badge-color-input" class="df-color-picker" value="#ffffff" />
							</div>
							<div class="df-color-item">
								<label for="df-badge-bg-input"><strong><?php esc_html_e( 'Badge Background Color', 'diviflow-mega-menu-builder' ); ?></strong></label>
								<input type="text" id="df-badge-bg-input" class="df-color-picker" value="#7e3af2" />
							</div>
						</div>
					</div>

					<!-- Tab: Icon -->
					<div class="df-tab-panel" id="df-tab-icon">
						<div class="df-form-group">
							<label for="df-icon-input"><strong><?php esc_html_e( 'Icon Class', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<input type="text" id="df-icon-input" class="df-input-text" placeholder="dashicons dashicons-star-filled" />
							<p class="description">
								<?php esc_html_e( 'Enter any Dashicon or custom font icon class (e.g. "dashicons dashicons-star-filled").', 'diviflow-mega-menu-builder' ); ?>
							</p>
						</div>

						<div class="df-form-group">
							<label for="df-icon-color-input"><strong><?php esc_html_e( 'Icon Color', 'diviflow-mega-menu-builder' ); ?></strong></label>
							<input type="text" id="df-icon-color-input" class="df-color-picker" value="" />
						</div>
					</div>
				</div>

				<div class="df-modal-footer">
					<input type="hidden" id="df-active-item-id" value="" />
					<input type="hidden" id="df-active-item-title" value="" />
					<div class="df-footer-status">
						<span class="spinner" id="df-save-spinner"></span>
						<span id="df-save-status-msg"></span>
					</div>
					<div class="df-footer-actions">
						<button type="button" class="button button-secondary df-modal-close"><?php esc_html_e( 'Close', 'diviflow-mega-menu-builder' ); ?></button>
						<button type="button" id="df-save-item-settings" class="button button-primary"><?php esc_html_e( 'Save Changes', 'diviflow-mega-menu-builder' ); ?></button>
					</div>
				</div>
			</div>
		</div>

		<!-- Diviflow Visual Builder Fullscreen Modal -->
		<div id="diviflow-builder-modal" class="df-builder-modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="df-builder-modal-title">
			<div class="df-builder-modal-container">
				<div class="df-builder-modal-header">
					<div class="df-builder-modal-title-wrap">
						<span class="df-divi-pill"><?php esc_html_e( 'Divi Builder', 'diviflow-mega-menu-builder' ); ?></span>
						<h3 id="df-builder-modal-title"><?php esc_html_e( 'Mega Menu Editor', 'diviflow-mega-menu-builder' ); ?>: <span id="df-builder-item-name"></span></h3>
					</div>
					<div class="df-builder-modal-controls">
						<a href="#" id="df-open-in-new-tab" class="button button-secondary" target="_blank">
							<span class="dashicons dashicons-external"></span> <?php esc_html_e( 'Open in New Tab', 'diviflow-mega-menu-builder' ); ?>
						</a>
						<button type="button" id="df-close-builder-modal" class="button button-primary df-builder-save-close-btn">
							<span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Done & Close', 'diviflow-mega-menu-builder' ); ?>
						</button>
					</div>
				</div>

				<div class="df-builder-modal-body">
					<div id="df-builder-iframe-loader" class="df-iframe-loader">
						<div class="df-spinner-ring"></div>
						<p><?php esc_html_e( 'Loading Divi Visual Builder...', 'diviflow-mega-menu-builder' ); ?></p>
					</div>
					<iframe id="diviflow-builder-iframe" src="about:blank" frameborder="0"></iframe>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * AJAX: Get menu item settings for the modal.
	 *
	 * @return void
	 */
	public function ajax_get_menu_item_settings() {
		check_ajax_referer( 'diviflow_mm_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		}

		$item_id = isset( $_GET['item_id'] ) ? absint( $_GET['item_id'] ) : 0;
		if ( ! $this->is_valid_menu_item( $item_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid item ID.', 'diviflow-mega-menu-builder' ) ) );
		}

		$layout_id    = absint( get_post_meta( $item_id, self::META_PREFIX . 'layout', true ) );
		$layout_title = '';
		if ( $layout_id && get_post( $layout_id ) ) {
			$layout_title = get_post_field( 'post_title', $layout_id );
		}

		$width = get_post_meta( $item_id, self::META_PREFIX . 'width', true );
		if ( empty( $width ) ) {
			$width = 'container';
		}
		$align = get_post_meta( $item_id, self::META_PREFIX . 'align', true );
		if ( empty( $align ) ) {
			$align = 'center';
		}
		$trigger = get_post_meta( $item_id, self::META_PREFIX . 'trigger', true );
		if ( empty( $trigger ) ) {
			$trigger = 'hover';
		}
		$animation = get_post_meta( $item_id, self::META_PREFIX . 'animation', true );
		if ( empty( $animation ) ) {
			$animation = 'fade';
		}

		$data = array(
			'item_id'      => $item_id,
			'enabled'      => '1' === get_post_meta( $item_id, self::META_PREFIX . 'enabled', true ),
			'layout_id'    => $layout_id,
			'layout_title' => $layout_title,
			'width'        => $width,
			'custom_width' => get_post_meta( $item_id, self::META_PREFIX . 'custom_width', true ),
			'align'        => $align,
			'trigger'      => $trigger,
			'animation'    => $animation,
			'badge_text'   => get_post_meta( $item_id, self::META_PREFIX . 'badge_text', true ),
			'badge_color'  => get_post_meta( $item_id, self::META_PREFIX . 'badge_color', true ),
			'badge_bg'     => get_post_meta( $item_id, self::META_PREFIX . 'badge_bg', true ),
			'icon'         => get_post_meta( $item_id, self::META_PREFIX . 'icon', true ),
			'icon_color'   => get_post_meta( $item_id, self::META_PREFIX . 'icon_color', true ),
			'layouts'      => $this->get_available_layouts(),
		);

		wp_send_json_success( $data );
	}

	/**
	 * AJAX: Save menu item settings from modal.
	 *
	 * @return void
	 */
	public function ajax_save_menu_item_settings() {
		check_ajax_referer( 'diviflow_mm_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		}

		$item_id = isset( $_POST['item_id'] ) ? absint( $_POST['item_id'] ) : 0;
		if ( ! $this->is_valid_menu_item( $item_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid item ID.', 'diviflow-mega-menu-builder' ) ) );
		}

		$enabled      = ! empty( $_POST['enabled'] ) ? '1' : '';
		$layout_id    = isset( $_POST['layout_id'] ) ? absint( $_POST['layout_id'] ) : 0;
		$width        = self::sanitize_choice( 'width', isset( $_POST['width'] ) ? wp_unslash( $_POST['width'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$custom_width = self::sanitize_css_width( isset( $_POST['custom_width'] ) ? wp_unslash( $_POST['custom_width'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$align        = self::sanitize_choice( 'align', isset( $_POST['align'] ) ? wp_unslash( $_POST['align'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$trigger      = self::sanitize_choice( 'trigger', isset( $_POST['trigger'] ) ? wp_unslash( $_POST['trigger'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$animation    = self::sanitize_choice( 'animation', isset( $_POST['animation'] ) ? wp_unslash( $_POST['animation'] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$badge_text   = isset( $_POST['badge_text'] ) ? sanitize_text_field( wp_unslash( $_POST['badge_text'] ) ) : '';
		$badge_color  = isset( $_POST['badge_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['badge_color'] ) ) : '';
		$badge_bg     = isset( $_POST['badge_bg'] ) ? sanitize_hex_color( wp_unslash( $_POST['badge_bg'] ) ) : '';
		$icon         = isset( $_POST['icon'] ) ? sanitize_text_field( wp_unslash( $_POST['icon'] ) ) : '';
		$icon_color   = isset( $_POST['icon_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['icon_color'] ) ) : '';

		if ( '1' === $enabled ) {
			update_post_meta( $item_id, self::META_PREFIX . 'enabled', '1' );
		} else {
			delete_post_meta( $item_id, self::META_PREFIX . 'enabled' );
		}

		if ( $this->is_valid_layout( $layout_id ) ) {
			update_post_meta( $item_id, self::META_PREFIX . 'layout', $layout_id );
		}

		update_post_meta( $item_id, self::META_PREFIX . 'width', $width );
		update_post_meta( $item_id, self::META_PREFIX . 'custom_width', $custom_width );
		update_post_meta( $item_id, self::META_PREFIX . 'align', $align );
		update_post_meta( $item_id, self::META_PREFIX . 'trigger', $trigger );
		update_post_meta( $item_id, self::META_PREFIX . 'animation', $animation );
		update_post_meta( $item_id, self::META_PREFIX . 'badge_text', $badge_text );
		update_post_meta( $item_id, self::META_PREFIX . 'badge_color', $badge_color );
		update_post_meta( $item_id, self::META_PREFIX . 'badge_bg', $badge_bg );
		update_post_meta( $item_id, self::META_PREFIX . 'icon', $icon );
		update_post_meta( $item_id, self::META_PREFIX . 'icon_color', $icon_color );

		wp_send_json_success( array( 'message' => esc_html__( 'Settings saved successfully.', 'diviflow-mega-menu-builder' ) ) );
	}

	/**
	 * AJAX: Get or auto-create a Divi Builder layout for this menu item.
	 *
	 * @return void
	 */
	public function ajax_get_or_create_layout() {
		check_ajax_referer( 'diviflow_mm_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		}

		$item_id    = isset( $_POST['item_id'] ) ? absint( $_POST['item_id'] ) : 0;
		$item_title = isset( $_POST['item_title'] ) ? sanitize_text_field( wp_unslash( $_POST['item_title'] ) ) : 'Item';
		if ( ! $this->is_valid_menu_item( $item_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid item ID.', 'diviflow-mega-menu-builder' ) ) );
		}

		$layout_id = absint( get_post_meta( $item_id, self::META_PREFIX . 'layout', true ) );

		if ( ! $this->is_valid_layout( $layout_id ) ) {
			$cpt_object = get_post_type_object( Diviflow_MM_CPT::POST_TYPE );
			if ( ! $cpt_object || ! current_user_can( $cpt_object->cap->create_posts ) ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
			}

			$post_title = sprintf(
				/* translators: %s: Menu item title */
				esc_html__( 'Mega Menu - %s', 'diviflow-mega-menu-builder' ),
				$item_title
			);

			$starter_content = $this->get_starter_layout_content( $item_title );

			$post_id = wp_insert_post(
				array(
					'post_title'   => $post_title,
					'post_type'    => Diviflow_MM_CPT::POST_TYPE,
					'post_status'  => 'publish',
					'post_content' => wp_slash( $starter_content ),
				)
			);

			if ( is_wp_error( $post_id ) ) {
				wp_send_json_error( array( 'message' => $post_id->get_error_message() ) );
			}

			update_post_meta( $post_id, '_et_pb_use_builder', 'on' );
			update_post_meta( $post_id, '_et_pb_built_for_post_type', Diviflow_MM_CPT::POST_TYPE );
			update_post_meta( $post_id, '_wp_page_template', 'page-template-blank.php' );

			$layout_id = $post_id;
			update_post_meta( $item_id, self::META_PREFIX . 'layout', $layout_id );
			update_post_meta( $item_id, self::META_PREFIX . 'enabled', '1' );
		} elseif ( ! current_user_can( 'edit_post', $layout_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		} elseif ( Diviflow_MM_CPT::POST_TYPE === get_post_type( $layout_id ) ) {
			update_post_meta( $layout_id, '_et_pb_use_builder', 'on' );
			update_post_meta( $layout_id, '_wp_page_template', 'page-template-blank.php' );
			$existing_post = get_post( $layout_id );
			if ( $existing_post && empty( trim( $existing_post->post_content ) ) ) {
				wp_update_post(
					array(
						'ID'           => $layout_id,
						'post_content' => wp_slash( $this->get_starter_layout_content( $item_title ) ),
					)
				);
			}
		}

		$builder_url = add_query_arg(
			array(
				'post_type' => get_post_type( $layout_id ),
				'p'         => $layout_id,
				'et_fb'     => '1',
				'PageSpeed' => 'off',
			),
			home_url( '/' )
		);

		wp_send_json_success(
			array(
				'layout_id'    => $layout_id,
				'layout_title' => get_post_field( 'post_title', $layout_id ),
				'builder_url'  => $builder_url,
			)
		);
	}

	/**
	 * AJAX: Save menu-level enabled status.
	 *
	 * @return void
	 */
	public function ajax_save_menu_enabled() {
		check_ajax_referer( 'diviflow_mm_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		}

		$menu_id = isset( $_POST['menu_id'] ) ? absint( $_POST['menu_id'] ) : 0;
		$enabled = ! empty( $_POST['enabled'] ) ? '1' : '0';

		if ( ! $menu_id || ! is_nav_menu( $menu_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid menu ID.', 'diviflow-mega-menu-builder' ) ) );
		}

		update_term_meta( $menu_id, self::META_PREFIX . 'menu_enabled', $enabled );

		wp_send_json_success( array( 'enabled' => $enabled ) );
	}

	/**
	 * AJAX: Get post details by ID for layout inspection.
	 *
	 * @return void
	 */
	public function ajax_get_post_details() {
		check_ajax_referer( 'diviflow_mm_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		$post    = $this->can_edit_mega_menu_post( $post_id ) ? get_post( $post_id ) : null;

		if ( ! $post ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Post not found.', 'diviflow-mega-menu-builder' ) ) );
		}

		wp_send_json_success(
			array(
				'ID'           => $post->ID,
				'post_title'   => $post->post_title,
				'post_type'    => $post->post_type,
				'post_status'  => $post->post_status,
				'post_content' => $post->post_content,
			)
		);
	}

	/**
	 * AJAX: Update post content by ID.
	 *
	 * @return void
	 */
	public function ajax_update_post_content() {
		check_ajax_referer( 'diviflow_mm_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Unauthorized.', 'diviflow-mega-menu-builder' ) ) );
		}

		$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$content = isset( $_POST['content'] ) ? wp_unslash( $_POST['content'] ) : '';

		if ( ! $this->can_edit_mega_menu_post( $post_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid post ID.', 'diviflow-mega-menu-builder' ) ) );
		}

		// wp_update_post() runs content through kses for users without unfiltered_html.
		$result = wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => wp_slash( $content ),
			)
		);

		if ( isset( $_POST['template'] ) ) {
			$template = sanitize_text_field( wp_unslash( $_POST['template'] ) );
			if ( in_array( $template, array( 'default', 'page-template-blank.php' ), true ) ) {
				update_post_meta( $post_id, '_wp_page_template', $template );
			}
		}

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'updated' => $result ) );
	}

	/**
	 * Save menu level settings when saving nav menu.
	 *
	 * @param int   $menu_id   Nav menu ID.
	 * @param array $menu_data Nav menu data.
	 * @return void
	 */
	public function save_menu_level_meta( $menu_id, $menu_data = array() ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( isset( $_POST['diviflow_menu_is_enabled'] ) ) {
			update_term_meta( $menu_id, self::META_PREFIX . 'menu_enabled', '1' );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		} elseif ( isset( $_POST['action'] ) && 'update' === $_POST['action'] ) {
			update_term_meta( $menu_id, self::META_PREFIX . 'menu_enabled', '0' );
		}
	}

	/**
	 * Generate rich starter content for newly created mega menus.
	 *
	 * @param string $title Item title.
	 * @return string Starter content.
	 */
	public function get_starter_layout_content( $title = '' ) {
		$is_divi_5 = defined( 'ET_BUILDER_PRODUCT_VERSION' ) && version_compare( ET_BUILDER_PRODUCT_VERSION, '5.0', '>=' );

		if ( $is_divi_5 ) {
			$col1_html = '<div class="df-mega-col">'
				. '<h4 style="color:#0284c7;font-size:16px;font-weight:700;margin:0 0 14px 0;display:flex;align-items:center;gap:8px;"><span style="background:#e0f2fe;color:#0284c7;width:28px;height:28px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:14px;">🧭</span> Products</h4>'
				. '<ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;">'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Featured Product</a></li>'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">New Arrivals</a></li>'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Best Sellers</a></li>'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">All Products</a></li>'
				. '</ul></div>';

			$col2_html = '<div class="df-mega-col">'
				. '<h4 style="color:#7e3af2;font-size:16px;font-weight:700;margin:0 0 14px 0;display:flex;align-items:center;gap:8px;"><span style="background:#f3e8ff;color:#7e3af2;width:28px;height:28px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:14px;">⚡</span> Resources</h4>'
				. '<ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;">'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Documentation</a></li>'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Tutorials &amp; Guides</a></li>'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Blog</a></li>'
				. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Support Center</a></li>'
				. '</ul></div>';

			$col3_html = '<div class="df-mega-col" style="background:#0284c7;padding:24px 20px;border-radius:12px;color:#fff;">'
				. '<h4 style="color:#fff;font-size:18px;font-weight:700;margin:0 0 10px 0;">Ready to Get Started?</h4>'
				. '<p style="font-size:13px;line-height:1.6;color:#e0f2fe;margin-bottom:16px;">Replace this text with a short call to action. Edit this layout in the Divi Builder to design your mega menu.</p>'
				. '<a href="#" style="display:inline-block;padding:10px 20px;background:#ffffff;color:#0284c7;font-weight:700;font-size:14px;border-radius:6px;text-decoration:none;">Contact Us &rarr;</a>'
				. '</div>';

			$version = defined( 'ET_BUILDER_PRODUCT_VERSION' ) ? ET_BUILDER_PRODUCT_VERSION : '5.4.1';

			$section_attr = array(
				'module'         => array(
					'spacing' => array(
						'desktop' => array(
							'value' => array(
								'padding'        => array(
									'top'            => '20px',
									'bottom'         => '20px',
									'left'           => '20px',
									'right'          => '20px',
									'syncVertical'   => 'on',
									'syncHorizontal' => 'on',
								),
							),
						),
					),
				),
				'meta'           => array(
					'adminLabel' => array(
						'desktop' => array(
							'value' => 'Mega Menu Section',
						),
					),
				),
				'builderVersion' => $version,
			);

			$row_attr = array(
				'module'         => array(
					'advanced'   => array(
						'columnStructure'     => array(
							'desktop' => array(
								'value' => '1_3,1_3,1_3',
							),
						),
						'flexColumnStructure' => array(
							'desktop' => array(
								'value' => 'equal-columns_3',
							),
						),
					),
					'decoration' => array(
						'sizing' => array(
							'desktop' => array(
								'value' => array(
									'width'    => '100%',
									'maxWidth' => '100%',
								),
							),
						),
					),
				),
				'meta'           => array(
					'adminLabel' => array(
						'desktop' => array(
							'value' => 'Mega Menu Row',
						),
					),
				),
				'builderVersion' => $version,
			);

			$col_attr = array(
				'module'         => array(
					'advanced'   => array(
						'type' => array(
							'desktop' => array(
								'value' => '1_3',
							),
						),
					),
					'decoration' => array(
						'sizing' => array(
							'desktop' => array(
								'value' => array( 'flexType' => '8_24' ),
							),
							'tablet'  => array(
								'value' => array( 'flexType' => '24_24' ),
							),
						),
					),
				),
				'builderVersion' => $version,
			);

			$code1 = array(
				'content'        => array(
					'innerContent' => array(
						'desktop' => array(
							'value' => $col1_html,
						),
					),
				),
				'meta'           => array(
					'adminLabel' => array(
						'desktop' => array(
							'value' => 'Hardware Column',
						),
					),
				),
				'builderVersion' => $version,
			);

			$code2 = array(
				'content'        => array(
					'innerContent' => array(
						'desktop' => array(
							'value' => $col2_html,
						),
					),
				),
				'meta'           => array(
					'adminLabel' => array(
						'desktop' => array(
							'value' => 'Software Column',
						),
					),
				),
				'builderVersion' => $version,
			);

			$code3 = array(
				'content'        => array(
					'innerContent' => array(
						'desktop' => array(
							'value' => $col3_html,
						),
					),
				),
				'meta'           => array(
					'adminLabel' => array(
						'desktop' => array(
							'value' => 'CTA Column',
						),
					),
				),
				'builderVersion' => $version,
			);

			return '<!-- wp:divi/placeholder -->' . "\n"
				. '<!-- wp:divi/section ' . wp_json_encode( $section_attr, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
				. '<!-- wp:divi/row ' . wp_json_encode( $row_attr, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
				. '<!-- wp:divi/column ' . wp_json_encode( $col_attr, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
				. '<!-- wp:divi/code ' . wp_json_encode( $code1, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' /-->' . "\n"
				. '<!-- /wp:divi/column -->' . "\n"
				. '<!-- wp:divi/column ' . wp_json_encode( $col_attr, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
				. '<!-- wp:divi/code ' . wp_json_encode( $code2, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' /-->' . "\n"
				. '<!-- /wp:divi/column -->' . "\n"
				. '<!-- wp:divi/column ' . wp_json_encode( $col_attr, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
				. '<!-- wp:divi/code ' . wp_json_encode( $code3, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' /-->' . "\n"
				. '<!-- /wp:divi/column -->' . "\n"
				. '<!-- /wp:divi/row -->' . "\n"
				. '<!-- /wp:divi/section -->' . "\n"
				. '<!-- /wp:divi/placeholder -->';
		}

		return '[et_pb_section fb_built="1" admin_label="Mega Menu Section" _builder_version="4.25.1" _module_preset="default" custom_padding="20px|20px|20px|20px|false|false"]'
			. '[et_pb_row column_structure="1_3,1_3,1_3" _builder_version="4.25.1" _module_preset="default" width="100%" max_width="100%"]'
			. '[et_pb_column type="1_3" _builder_version="4.25.1" _module_preset="default"]'
			. '[et_pb_text _builder_version="4.25.1" _module_preset="default"]'
			. '<div class="df-mega-col">'
			. '<h4 style="color:#0284c7;font-size:16px;font-weight:700;margin:0 0 14px 0;display:flex;align-items:center;gap:8px;"><span style="background:#e0f2fe;color:#0284c7;width:28px;height:28px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:14px;">🧭</span> Products</h4>'
			. '<ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;">'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Featured Product</a></li>'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">New Arrivals</a></li>'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Best Sellers</a></li>'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">All Products</a></li>'
			. '</ul></div>'
			. '[/et_pb_text]'
			. '[/et_pb_column]'
			. '[et_pb_column type="1_3" _builder_version="4.25.1" _module_preset="default"]'
			. '[et_pb_text _builder_version="4.25.1" _module_preset="default"]'
			. '<div class="df-mega-col">'
			. '<h4 style="color:#7e3af2;font-size:16px;font-weight:700;margin:0 0 14px 0;display:flex;align-items:center;gap:8px;"><span style="background:#f3e8ff;color:#7e3af2;width:28px;height:28px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;font-size:14px;">⚡</span> Resources</h4>'
			. '<ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px;">'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Documentation</a></li>'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Tutorials &amp; Guides</a></li>'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Blog</a></li>'
			. '<li><a href="#" style="color:#334155;text-decoration:none;font-size:14px;font-weight:500;display:block;padding:8px 12px;border-radius:6px;transition:all 0.2s;background:#f8fafc;">Support Center</a></li>'
			. '</ul></div>'
			. '[/et_pb_text]'
			. '[/et_pb_column]'
			. '[et_pb_column type="1_3" _builder_version="4.25.1" _module_preset="default"]'
			. '[et_pb_cta title="Ready to Get Started?" button_url="#" button_text="Contact Us" _builder_version="4.25.1" _module_preset="default" background_color="#0284c7" border_radii="on|12px|12px|12px|12px" custom_padding="24px|20px|24px|20px|false|false"]'
			. '<p style="font-size:13px;line-height:1.6;color:#e0f2fe;margin-bottom:16px;">Replace this text with a short call to action. Edit this layout in the Divi Builder to design your mega menu.</p>'
			. '[/et_pb_cta]'
			. '[/et_pb_column]'
			. '[/et_pb_row]'
			. '[/et_pb_section]';
	}

	/**
	 * Get layout options (both Diviflow Mega Menus and Divi Library layouts).
	 *
	 * @return array
	 */
	public function get_available_layouts() {
		$options = array(
			'df_mega_menu' => array(),
			'et_pb_layout' => array(),
		);

		// Diviflow Mega Menus.
		$df_posts = get_posts(
			array(
				'post_type'      => Diviflow_MM_CPT::POST_TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		if ( ! empty( $df_posts ) ) {
			foreach ( $df_posts as $p ) {
				$options['df_mega_menu'][ $p->ID ] = $p->post_title ? $p->post_title : sprintf( '#%d (No Title)', $p->ID );
			}
		}

		// Divi Library Layouts.
		$et_posts = get_posts(
			array(
				'post_type'      => 'et_pb_layout',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		if ( ! empty( $et_posts ) ) {
			foreach ( $et_posts as $p ) {
				$options['et_pb_layout'][ $p->ID ] = $p->post_title ? $p->post_title : sprintf( '#%d (No Title)', $p->ID );
			}
		}

		return $options;
	}

	/**
	 * Render custom settings inside each menu item in Appearance > Menus (fallback inline).
	 *
	 * @param int      $item_id Nav menu item ID.
	 * @param \WP_Post $item    Nav menu item object.
	 * @param int      $depth   Depth of the menu item.
	 * @param array    $args    Menu arguments.
	 * @return void
	 */
	public function render_menu_item_fields( $item_id, $item, $depth, $args ) {
		// Mega menus are only allowed on Top-Level (Tier 0 / Depth 0) menu items.
		if ( $depth > 0 ) {
			return;
		}

		$enabled      = get_post_meta( $item_id, self::META_PREFIX . 'enabled', true );
		$layout_id    = absint( get_post_meta( $item_id, self::META_PREFIX . 'layout', true ) );
		$width        = get_post_meta( $item_id, self::META_PREFIX . 'width', true );
		$custom_width = get_post_meta( $item_id, self::META_PREFIX . 'custom_width', true );
		$align        = get_post_meta( $item_id, self::META_PREFIX . 'align', true );
		$trigger      = get_post_meta( $item_id, self::META_PREFIX . 'trigger', true );
		$animation    = get_post_meta( $item_id, self::META_PREFIX . 'animation', true );
		$badge_text   = get_post_meta( $item_id, self::META_PREFIX . 'badge_text', true );
		$badge_color  = get_post_meta( $item_id, self::META_PREFIX . 'badge_color', true );

		if ( empty( $width ) ) {
			$width = 'container';
		}
		if ( empty( $align ) ) {
			$align = 'center';
		}
		if ( empty( $trigger ) ) {
			$trigger = 'hover';
		}
		if ( empty( $animation ) ) {
			$animation = 'fade';
		}

		$layouts = $this->get_available_layouts();
		wp_nonce_field( 'diviflow_mm_nav_save', 'diviflow_mm_nav_nonce_' . $item_id );
		?>
		<div class="diviflow-mm-item-settings description-wide" style="margin: 12px 0; padding: 12px; background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 6px;">
			<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
				<h4 style="margin: 0; color: #581c87; font-size: 13px; display: flex; align-items: center; gap: 6px;">
					<span class="dashicons dashicons-menu-alt3" style="color: #9333ea;"></span>
					<?php echo esc_html__( 'Diviflow Mega Menu', 'diviflow-mega-menu-builder' ); ?>
				</h4>
				<button type="button" class="button button-small diviflow-inline-open-modal" data-item-id="<?php echo esc_attr( $item_id ); ?>">
					<span class="dashicons dashicons-admin-generic" style="font-size: 14px; width: 14px; height: 14px; line-height: 18px;"></span>
					<?php echo esc_html__( 'Open Settings & Builder', 'diviflow-mega-menu-builder' ); ?>
				</button>
			</div>

			<input type="hidden" name="diviflow_mm_has_fields[<?php echo esc_attr( $item_id ); ?>]" value="1" />
			<input type="hidden" name="diviflow_mm_active[<?php echo esc_attr( $item_id ); ?>]" id="edit-menu-item-df-active-<?php echo esc_attr( $item_id ); ?>" value="<?php echo '1' === $enabled ? '1' : '0'; ?>" />

			<p class="description">
				<label for="edit-menu-item-df-enabled-<?php echo esc_attr( $item_id ); ?>">
					<input type="checkbox" id="edit-menu-item-df-enabled-<?php echo esc_attr( $item_id ); ?>" class="df-mm-toggle-field" name="diviflow_mm_enabled[<?php echo esc_attr( $item_id ); ?>]" value="1" <?php checked( $enabled, '1' ); ?> />
					<strong><?php echo esc_html__( 'Enable Mega Menu for this item', 'diviflow-mega-menu-builder' ); ?></strong>
				</label>
			</p>

			<div class="df-mm-options-group" style="<?php echo empty( $enabled ) ? 'display:none;' : ''; ?> margin-top: 10px; border-top: 1px dashed #d8b4fe; padding-top: 10px;">
				<p class="description">
					<label for="edit-menu-item-df-layout-<?php echo esc_attr( $item_id ); ?>">
						<?php echo esc_html__( 'Select Layout (Divi Builder):', 'diviflow-mega-menu-builder' ); ?><br />
						<select id="edit-menu-item-df-layout-<?php echo esc_attr( $item_id ); ?>" name="diviflow_mm_layout[<?php echo esc_attr( $item_id ); ?>]" style="width: 100%; max-width: 320px;">
							<option value="0"><?php echo esc_html__( '— Select Layout —', 'diviflow-mega-menu-builder' ); ?></option>
							<?php if ( ! empty( $layouts['df_mega_menu'] ) ) : ?>
								<optgroup label="<?php echo esc_attr__( 'Diviflow Mega Menus', 'diviflow-mega-menu-builder' ); ?>">
									<?php foreach ( $layouts['df_mega_menu'] as $id => $title ) : ?>
										<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $layout_id, $id ); ?>>
											<?php echo esc_html( $title ); ?>
										</option>
									<?php endforeach; ?>
								</optgroup>
							<?php endif; ?>
							<?php if ( ! empty( $layouts['et_pb_layout'] ) ) : ?>
								<optgroup label="<?php echo esc_attr__( 'Divi Library Layouts', 'diviflow-mega-menu-builder' ); ?>">
									<?php foreach ( $layouts['et_pb_layout'] as $id => $title ) : ?>
										<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $layout_id, $id ); ?>>
											<?php echo esc_html( $title ); ?>
										</option>
									<?php endforeach; ?>
								</optgroup>
							<?php endif; ?>
						</select>
					</label>
				</p>
			</div>
		</div>
		<?php
	}

	/**
	 * Save custom menu item fields on regular menu save.
	 *
	 * @param int   $menu_id         Nav menu ID.
	 * @param int   $menu_item_db_id Nav menu item ID.
	 * @param array $args            Menu arguments.
	 * @return void
	 */
	public function save_menu_item_fields( $menu_id, $menu_item_db_id, $args ) {
		if ( ! isset( $_POST[ 'diviflow_mm_nav_nonce_' . $menu_item_db_id ] ) ||
			! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ 'diviflow_mm_nav_nonce_' . $menu_item_db_id ] ) ), 'diviflow_mm_nav_save' ) ) {
			return;
		}

		if ( ! isset( $_POST['diviflow_mm_has_fields'][ $menu_item_db_id ] ) ) {
			return;
		}

		if ( isset( $_POST['diviflow_mm_active'][ $menu_item_db_id ] ) ) {
			if ( '1' === $_POST['diviflow_mm_active'][ $menu_item_db_id ] ) {
				update_post_meta( $menu_item_db_id, self::META_PREFIX . 'enabled', '1' );
			} else {
				delete_post_meta( $menu_item_db_id, self::META_PREFIX . 'enabled' );
			}
		} elseif ( isset( $_POST['diviflow_mm_enabled'][ $menu_item_db_id ] ) ) {
			update_post_meta( $menu_item_db_id, self::META_PREFIX . 'enabled', '1' );
		} else {
			delete_post_meta( $menu_item_db_id, self::META_PREFIX . 'enabled' );
		}

		if ( isset( $_POST['diviflow_mm_layout'][ $menu_item_db_id ] ) ) {
			$layout_id = absint( $_POST['diviflow_mm_layout'][ $menu_item_db_id ] );
			if ( $this->is_valid_layout( $layout_id ) ) {
				update_post_meta( $menu_item_db_id, self::META_PREFIX . 'layout', $layout_id );
			}
		}
	}

	/**
	 * Add custom CSS classes to nav menu items with mega menu enabled.
	 *
	 * @param array     $classes   The CSS classes applied to the menu item.
	 * @param \WP_Post  $menu_item The current menu item object.
	 * @param \stdClass $args      An object of wp_nav_menu() arguments.
	 * @param int       $depth     Depth of menu item.
	 * @return array
	 */
	public function add_nav_menu_classes( $classes, $menu_item, $args, $depth = 0 ) {
		// Mega menu classes are only applied to top-level (depth 0) menu items.
		if ( $depth > 0 ) {
			return $classes;
		}

		$enabled   = get_post_meta( $menu_item->ID, self::META_PREFIX . 'enabled', true );
		$layout_id = absint( get_post_meta( $menu_item->ID, self::META_PREFIX . 'layout', true ) );
		if ( '1' === $enabled && $layout_id && $this->is_menu_enabled( $args ) ) {
			$classes[] = 'df-mega-menu-item';
			$classes[] = 'menu-item-has-children';

			$width     = get_post_meta( $menu_item->ID, self::META_PREFIX . 'width', true );
			$align     = get_post_meta( $menu_item->ID, self::META_PREFIX . 'align', true );
			$trigger   = get_post_meta( $menu_item->ID, self::META_PREFIX . 'trigger', true );
			$animation = get_post_meta( $menu_item->ID, self::META_PREFIX . 'animation', true );

			if ( ! empty( $width ) ) {
				$classes[] = 'df-width-' . sanitize_html_class( $width );
			}
			if ( ! empty( $align ) ) {
				$classes[] = 'df-align-' . sanitize_html_class( $align );
			}
			if ( ! empty( $trigger ) ) {
				$classes[] = 'df-trigger-' . sanitize_html_class( $trigger );
			}
			if ( ! empty( $animation ) ) {
				$classes[] = 'df-anim-' . sanitize_html_class( $animation );
			}
		}
		return $classes;
	}

	/**
	 * Modify menu items before rendering to add metadata like badges and icons.
	 *
	 * @param array     $items Nav menu items.
	 * @param \stdClass $args  Nav menu arguments.
	 * @return array
	 */
	public function modify_menu_objects( $items, $args ) {
		foreach ( $items as $item ) {
			$badge_text = get_post_meta( $item->ID, self::META_PREFIX . 'badge_text', true );
			$badge_html = '';
			if ( ! empty( $badge_text ) ) {
				$badge_color = get_post_meta( $item->ID, self::META_PREFIX . 'badge_color', true );
				$badge_bg    = get_post_meta( $item->ID, self::META_PREFIX . 'badge_bg', true );
				$styles      = array();
				if ( ! empty( $badge_color ) ) {
					$styles[] = 'color:' . esc_attr( $badge_color );
				}
				if ( ! empty( $badge_bg ) ) {
					$styles[] = 'background-color:' . esc_attr( $badge_bg );
				}
				$style_attr = ! empty( $styles ) ? ' style="' . implode( ';', $styles ) . ';"' : '';
				$badge_html = '<span class="df-menu-badge"' . $style_attr . '>' . esc_html( $badge_text ) . '</span>';
			}

			$icon      = get_post_meta( $item->ID, self::META_PREFIX . 'icon', true );
			$icon_html = '';
			if ( ! empty( $icon ) ) {
				$icon_color = get_post_meta( $item->ID, self::META_PREFIX . 'icon_color', true );
				$icon_style = ! empty( $icon_color ) ? ' style="color:' . esc_attr( $icon_color ) . ';"' : '';
				$icon_html  = '<span class="df-menu-icon ' . esc_attr( $icon ) . '"' . $icon_style . '></span> ';
			}

			if ( ! empty( $icon_html ) ) {
				$item->title = $icon_html . $item->title;
			}
			if ( ! empty( $badge_html ) ) {
				$item->title .= $badge_html;
			}
		}
		return $items;
	}

	/**
	 * Inject mega menu HTML into the menu item output.
	 *
	 * @param string    $item_output The menu item's starting HTML output.
	 * @param \WP_Post  $item        Menu item data object.
	 * @param int       $depth       Depth of menu item.
	 * @param \stdClass $args        An object of wp_nav_menu() arguments.
	 * @return string
	 */
	public function inject_mega_menu_html( $item_output, $item, $depth, $args ) {
		// Mega menus are only rendered on top-level (depth 0) menu items.
		if ( $depth > 0 ) {
			return $item_output;
		}

		$enabled   = get_post_meta( $item->ID, self::META_PREFIX . 'enabled', true );
		$layout_id = absint( get_post_meta( $item->ID, self::META_PREFIX . 'layout', true ) );

		if ( '1' !== $enabled || empty( $layout_id ) || ! $this->is_menu_enabled( $args ) ) {
			return $item_output;
		}

		Diviflow_MM_Assets::enqueue_frontend();

		$width        = self::sanitize_choice( 'width', get_post_meta( $item->ID, self::META_PREFIX . 'width', true ) );
		$custom_width = self::sanitize_css_width( get_post_meta( $item->ID, self::META_PREFIX . 'custom_width', true ) );
		$align        = self::sanitize_choice( 'align', get_post_meta( $item->ID, self::META_PREFIX . 'align', true ) );
		$trigger      = self::sanitize_choice( 'trigger', get_post_meta( $item->ID, self::META_PREFIX . 'trigger', true ) );
		$animation    = self::sanitize_choice( 'animation', get_post_meta( $item->ID, self::META_PREFIX . 'animation', true ) );

		$attrs = array(
			'class'           => 'df-mega-menu-wrapper df-width-' . sanitize_html_class( $width ) . ' df-align-' . sanitize_html_class( $align ) . ' df-anim-' . sanitize_html_class( $animation ),
			'data-df-width'   => esc_attr( $width ),
			'data-df-align'   => esc_attr( $align ),
			'data-df-trigger' => esc_attr( $trigger ),
			'data-df-anim'    => esc_attr( $animation ),
		);

		$style_attr        = '';
		$custom_width_attr = '';
		if ( 'custom' === $width && ! empty( $custom_width ) ) {
			$style_attr        = ' style="--df-mega-custom-width:' . esc_attr( $custom_width ) . ';"';
			$custom_width_attr = ' data-df-custom-width="' . esc_attr( $custom_width ) . '"';
		}

		$rendered_content = Diviflow_MM_Renderer::render_layout( $layout_id );

		$mega_html  = '<div class="' . esc_attr( $attrs['class'] ) . '"' . $style_attr;
		$mega_html .= ' data-df-width="' . $attrs['data-df-width'] . '"';
		$mega_html .= $custom_width_attr;
		$mega_html .= ' data-df-align="' . $attrs['data-df-align'] . '"';
		$mega_html .= ' data-df-trigger="' . $attrs['data-df-trigger'] . '"';
		$mega_html .= ' data-df-anim="' . $attrs['data-df-anim'] . '"';
		$mega_html .= ' role="region" aria-label="' . esc_attr__( 'Mega Menu Dropdown', 'diviflow-mega-menu-builder' ) . '">';
		$mega_html .= '<div class="df-mega-menu-container">';
		$mega_html .= $rendered_content;
		$mega_html .= '</div></div>';

		return $item_output . $mega_html;
	}
}
