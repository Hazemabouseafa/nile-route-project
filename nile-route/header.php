<?php
$header_cta_label = get_theme_mod('nile_route_header_cta_label', __('Book your journey', 'nile-route'));
$header_cta_url   = nile_route_resolve_url((string) get_theme_mod('nile_route_header_cta_url', '/booking/'), '/booking/');
$header_locations = get_theme_mod('nile_route_header_locations', 'Luxor · Aswan · Hurghada');
?><!doctype html>
<html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#102D32"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e('Skip to content', 'nile-route'); ?></a>
<div class="site-shell">
<header class="site-header" id="site-header"><div class="nav-inner">
	<?php echo nile_route_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<nav class="nav-links" aria-label="<?php esc_attr_e('Main navigation', 'nile-route'); ?>">
		<?php if (has_nav_menu('primary')) { wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'items_wrap' => '%3$s', 'fallback_cb' => false]); } else { nile_route_menu_fallback(); } ?>
		<a class="nav-cta" href="<?php echo esc_url($header_cta_url); ?>"><?php echo esc_html($header_cta_label); ?> <span aria-hidden="true">↗</span></a>
	</nav>
	<button class="menu-toggle" aria-expanded="false" aria-controls="mobile-menu"><?php esc_html_e('Menu', 'nile-route'); ?> <span aria-hidden="true">＋</span></button>
</div></header>
<div class="menu-panel" id="mobile-menu" aria-hidden="true"><button class="menu-close" type="button"><?php esc_html_e('Close', 'nile-route'); ?> ×</button><nav aria-label="<?php esc_attr_e('Mobile navigation', 'nile-route'); ?>"><?php if (has_nav_menu('primary')) { wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'items_wrap' => '%3$s', 'fallback_cb' => false]); } else { nile_route_menu_fallback(); } ?><a href="<?php echo esc_url($header_cta_url); ?>"><?php echo esc_html($header_cta_label); ?> ↗</a></nav><p class="menu-contact"><a href="tel:<?php echo esc_attr(nile_route_phone()); ?>"><?php echo esc_html(nile_route_phone()); ?></a><br><?php echo esc_html($header_locations); ?></p></div>
