<?php
/**
 * Clean builder canvas template for Diviflow Mega Menus.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
	<style>
		body.df-mega-menu-builder-canvas {
			margin: 0;
			padding: 20px;
			background: #f8fafc;
			min-height: 100vh;
			box-sizing: border-box;
		}
		.df-canvas-outer {
			max-width: 1200px;
			margin: 0 auto;
			background: #ffffff;
			border-radius: 8px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
			min-height: 400px;
			overflow: hidden;
		}
	</style>
</head>
<body <?php body_class( 'df-mega-menu-builder-canvas et_divi_theme et_pb_pagebuilder_layout' ); ?>>
	<?php wp_body_open(); ?>
	<div id="page-container">
		<div id="main-content">
			<div class="entry-content">
				<div class="df-canvas-outer">
					<?php
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
					?>
				</div>
			</div>
		</div>
	</div>
	<?php wp_footer(); ?>
</body>
</html>
