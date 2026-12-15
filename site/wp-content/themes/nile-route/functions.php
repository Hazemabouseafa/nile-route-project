<?php
/** Nile Route theme bootstrap. */
if (!defined('ABSPATH')) { exit; }

require_once get_template_directory() . '/inc/content.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/reviews-feedback.php';
require_once get_template_directory() . '/inc/admin-dashboard.php';
require_once get_template_directory() . '/inc/demo-importer.php';

function nile_route_setup(): void {
	load_theme_textdomain('nile-route', get_template_directory() . '/languages');
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('automatic-feed-links');
	add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
	add_theme_support('custom-logo', ['height'=>100,'width'=>240,'flex-height'=>true,'flex-width'=>true]);
	add_theme_support('responsive-embeds');
	register_nav_menus(['primary'=>__('Primary navigation','nile-route'),'footer'=>__('Footer navigation','nile-route')]);
	add_image_size('nile-route-card', 880, 700, true);
}
add_action('after_setup_theme', 'nile_route_setup');

function nile_route_assets(): void {
	$uri = get_template_directory_uri();
	$version = wp_get_theme()->get('Version');
	wp_enqueue_style('nile-route-style', get_stylesheet_uri(), [], $version);
	$built = get_template_directory() . '/assets/build/app.js';
	$built_css = get_template_directory() . '/assets/build/nile-route-theme.css';
	if (is_file($built_css)) { wp_enqueue_style('nile-route-motion-style', $uri . '/assets/build/nile-route-theme.css', ['nile-route-style'], $version); }
	wp_enqueue_script('nile-route-app', $uri . (is_file($built) ? '/assets/build/app.js' : '/assets/js/app.js'), [], $version, ['in_footer'=>true, 'strategy'=>'defer']);
	wp_localize_script('nile-route-app', 'NileRoute', [
		'whatsapp' => preg_replace('/\D+/', '', (string)get_theme_mod('nile_route_whatsapp','201008942985')),
	]);
	if (is_front_page()) { $image = get_theme_mod('nile_route_hero_image') ?: $uri . '/assets/images/nile-sunset-synthetic.webp'; echo '<link rel="preload" as="image" href="' . esc_url($image) . '" fetchpriority="high">'; }
	elseif (is_singular('journey') && has_post_thumbnail()) { $image = get_the_post_thumbnail_url(get_queried_object_id(), 'full'); if ($image) { echo '<link rel="preload" as="image" href="' . esc_url($image) . '" fetchpriority="high">'; } }
}
add_action('wp_enqueue_scripts', 'nile_route_assets');

function nile_route_body_classes(array $classes): array { if (is_front_page()) { $classes[] = 'is-home'; } return $classes; }
add_filter('body_class','nile_route_body_classes');

function nile_route_favicon_svg(): void { echo '<link rel="icon" type="image/svg+xml" href="' . esc_url(get_template_directory_uri() . '/assets/images/favicon.svg') . '">'; }
add_action('wp_head','nile_route_favicon_svg',2);

function nile_route_meta_description(): void {
	if (is_admin() || (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION'))) { return; }
	if (is_singular()) { $description = get_post_meta(get_queried_object_id(), '_nile_seo_description', true); if (!$description) { $description = get_the_excerpt(get_queried_object_id()); } }
	elseif (is_tax('destination')) { $description = term_description(); }
	else { $description = get_bloginfo('description'); }
	if ($description) { echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags($description)) . '">' . "\n"; }
}
add_action('wp_head','nile_route_meta_description',3);

function nile_route_social_meta(): void {
	if (is_admin() || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')) { return; }
	$title = is_singular() ? (get_post_meta(get_queried_object_id(),'_nile_seo_title',true) ?: wp_get_document_title()) : wp_get_document_title();
	$url = is_singular() ? get_permalink() : home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
	$image = is_singular() && has_post_thumbnail(get_queried_object_id()) ? get_the_post_thumbnail_url(get_queried_object_id(),'large') : get_template_directory_uri().'/assets/images/nile-sunset-synthetic.webp';
	echo '<meta property="og:type" content="website"><meta property="og:title" content="'.esc_attr($title).'">';
	if (is_singular() && has_excerpt(get_queried_object_id())) { echo '<meta property="og:description" content="'.esc_attr(wp_strip_all_tags(get_the_excerpt(get_queried_object_id()))).'">'; }
	echo '<meta property="og:url" content="'.esc_url($url).'"><meta property="og:image" content="'.esc_url($image).'">' . "\n";
}
add_action('wp_head','nile_route_social_meta',4);
function nile_route_document_title(string $title): string { if (is_singular() && !defined('WPSEO_VERSION') && !defined('RANK_MATH_VERSION') && !defined('SEOPRESS_VERSION')) { return (string)(get_post_meta(get_queried_object_id(),'_nile_seo_title',true) ?: $title); } return $title; }
add_filter('pre_get_document_title','nile_route_document_title');

function nile_route_resolve_url(string $path_or_url, string $fallback = '/'): string {
	$raw = trim($path_or_url);
	if ('' === $raw) {
		$raw = $fallback;
	}
	if (str_starts_with($raw, '#') || preg_match('#^(?:https?:|mailto:|tel:)#i', $raw)) {
		return $raw;
	}
	return home_url('/' . ltrim($raw, '/'));
}

function nile_route_multiline_items(string $raw): array {
	$lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
	return array_values(array_filter(array_map('trim', $lines), static fn(string $line): bool => '' !== $line));
}

function nile_route_phone(): string { return (string)get_theme_mod('nile_route_phone', '+201008942985'); }
function nile_route_whatsapp_url(string $message = ''): string { $number = preg_replace('/\D+/', '', (string)get_theme_mod('nile_route_whatsapp','201008942985')); return 'https://wa.me/' . rawurlencode($number) . ($message !== '' ? '?text=' . rawurlencode($message) : ''); }
function nile_route_about_whatsapp_url(): string { return nile_route_whatsapp_url(__('Hello Nile Route, I would like to know more about private transfers and your services.','nile-route')); }
function nile_route_logo(string $class = 'brand'): string {
	if (has_custom_logo()) { return (string)get_custom_logo(); }
	$mark = '<svg class="nile-mark" viewBox="0 0 72 72" aria-hidden="true"><path d="M36 6 58 19v34L36 66 14 53V19Z" fill="none" stroke="#C9A45C" stroke-width="1.5"/><path d="M25 50V22l22 28V22" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="square" stroke-linejoin="miter"/><path d="M46 22c-11 4-3 9-11 13s1 10-9 15" fill="none" stroke="#C9A45C" stroke-width="1.8" stroke-linecap="round"/><circle cx="46" cy="22" r="2.2" fill="#C9A45C"/><circle cx="26" cy="50" r="2.2" fill="#C9A45C"/></svg>';
	return '<a class="' . esc_attr($class) . '" href="' . esc_url(home_url('/')) . '" aria-label="Nile Route — home">' . $mark . '<span>NILE ROUTE</span></a>';
}
function nile_route_menu_fallback(): void {
	$links = [['url'=>home_url('/'),'label'=>__('Home','nile-route')],['url'=>home_url('/destinations/'),'label'=>__('Destinations','nile-route')],['url'=>nile_route_about_whatsapp_url(),'label'=>__('Private Transfers','nile-route'),'external'=>true],['url'=>nile_route_about_whatsapp_url(),'label'=>__('About','nile-route'),'external'=>true],['url'=>home_url('/contact/'),'label'=>__('Contact','nile-route')]];
	foreach ($links as $item) { printf('<a href="%s"%s>%s</a>', esc_url($item['url']), !empty($item['external']) ? ' target="_blank" rel="noopener noreferrer"' : '', esc_html($item['label'])); }
}
function nile_route_redirect_about_menu_items(array $atts, WP_Post $item, $args, int $depth): array {
	$path = (string)parse_url($item->url, PHP_URL_PATH);
	$title = sanitize_title(wp_strip_all_tags($item->title));
	if (preg_match('#/(?:about|private-transfers)(?:/|$)#i',$path) || in_array($title,['about','about-us','private-transfers'],true)) {
		$atts['href'] = nile_route_about_whatsapp_url();
		$atts['target'] = '_blank';
		$atts['rel'] = 'noopener noreferrer';
	}
	return $atts;
}
add_filter('nav_menu_link_attributes','nile_route_redirect_about_menu_items',10,4);

function nile_route_business_schema(): void {
	if (is_admin() || defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')) { return; }
	$schema = ['@context'=>'https://schema.org','@type'=>'LocalBusiness','name'=>'Nile Route Transfers','url'=>home_url('/'),'telephone'=>nile_route_phone(),'areaServed'=>['Luxor','Aswan','Hurghada'],'description'=>get_bloginfo('description')];
	echo '<script type="application/ld+json">'.wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).'</script>' . "\n";
}
add_action('wp_head','nile_route_business_schema',5);

/** Output the client's theme settings as design tokens used by the entire site. */
function nile_route_custom_design_tokens(): void {
	$tokens = [
		'--nile' => sanitize_hex_color(get_theme_mod('nile_route_color_nile', '#102d32')) ?: '#102d32',
		'--gold' => sanitize_hex_color(get_theme_mod('nile_route_color_gold', '#c9a45c')) ?: '#c9a45c',
		'--sand' => sanitize_hex_color(get_theme_mod('nile_route_color_sand', '#d8c3a5')) ?: '#d8c3a5',
		'--ivory' => sanitize_hex_color(get_theme_mod('nile_route_color_ivory', '#f7f3ea')) ?: '#f7f3ea',
	];
	$fonts = [
		'editorial' => ['--display'=>'"Cormorant Garamond",Georgia,serif','--accent'=>'Cinzel,Georgia,serif','--body'=>'Manrope,"Segoe UI",Arial,sans-serif'],
		'classic' => ['--display'=>'Georgia,"Times New Roman",serif','--accent'=>'Georgia,"Times New Roman",serif','--body'=>'Arial,"Segoe UI",sans-serif'],
		'clean' => ['--display'=>'"Manrope","Segoe UI",Arial,sans-serif','--accent'=>'"Manrope","Segoe UI",Arial,sans-serif','--body'=>'"Manrope","Segoe UI",Arial,sans-serif'],
	];
	$design = $tokens + ($fonts[get_theme_mod('nile_route_font_pair','editorial')] ?? $fonts['editorial']);
	$width = absint(get_theme_mod('nile_route_content_width',1360));
	if (!in_array($width,[1120,1240,1360,1480],true)) { $width = 1360; }
	$css = ':root{';
	foreach ($design as $property=>$value) { $css .= $property.':'.$value.';'; }
	$hero_height = get_theme_mod('nile_route_hero_height','920px');
	if (!in_array($hero_height,['760px','840px','920px'],true)) { $hero_height='920px'; }
	$hero_shade = get_theme_mod('nile_route_hero_shade','medium');
	$shades = ['soft'=>'.72','medium'=>'.88','dramatic'=>'1'];
	if (!isset($shades[$hero_shade])) { $hero_shade='medium'; }
	$css .= '--wrap:min('.$width.'px,calc(100vw - 9vw));--hero-height:'.$hero_height.';--hero-shade:'.$shades[$hero_shade].'}';
	echo '<style id="nile-route-design-tokens">'.$css.'</style>';
}
add_action('wp_head','nile_route_custom_design_tokens',20);
