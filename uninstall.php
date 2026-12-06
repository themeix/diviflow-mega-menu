<?php
/**
 * Fired when the plugin is uninstalled (deleted from the Plugins screen).
 *
 * Removes plugin options, mega menu settings stored on nav menu items and menus,
 * and all Mega Menu layout posts.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Options.
delete_option( 'diviflow_mm_settings' );
delete_option( 'df_mega_menu_rules_flushed_version' );

// Mega menu settings on nav menu items (post meta) and nav menus (term meta).
$diviflow_mm_meta_keys = array(
	'enabled',
	'layout',
	'width',
	'custom_width',
	'align',
	'trigger',
	'animation',
	'badge_text',
	'badge_color',
	'badge_bg',
	'icon',
	'icon_color',
);
foreach ( $diviflow_mm_meta_keys as $diviflow_mm_key ) {
	delete_post_meta_by_key( '_diviflow_mm_' . $diviflow_mm_key );
}
delete_metadata( 'term', 0, '_diviflow_mm_menu_enabled', '', true );

// Mega Menu layout posts (and their meta/revisions via wp_delete_post).
$diviflow_mm_posts = get_posts(
	array(
		'post_type'      => 'df_mega_menu',
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);
foreach ( $diviflow_mm_posts as $diviflow_mm_post_id ) {
	wp_delete_post( $diviflow_mm_post_id, true );
}
