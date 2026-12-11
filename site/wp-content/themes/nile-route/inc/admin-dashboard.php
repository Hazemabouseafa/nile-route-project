<?php
/** A small WordPress-native launchpad for day-to-day site editing. */
if (!defined('ABSPATH')) { exit; }
function nile_route_admin_menu(): void {
	add_menu_page(__('Nile Route dashboard','nile-route'),__('Nile Route','nile-route'),'edit_posts','nile-route-dashboard','nile_route_admin_dashboard','dashicons-location-alt',3);
}
add_action('admin_menu','nile_route_admin_menu');
function nile_route_admin_dashboard(): void {
	if (!current_user_can('edit_posts')) { return; }
	$journeys = admin_url('edit.php?post_type=journey');
	$reviews = admin_url('edit.php?post_type=nile_review');
	$feedback = admin_url('edit.php?post_type=nile_feedback');
	$destinations = admin_url('edit-tags.php?taxonomy=destination&post_type=journey');
	$pages = admin_url('edit.php?post_type=page');
	$customizer = admin_url('customize.php');
	echo '<div class="wrap"><h1>'.esc_html__('Nile Route','nile-route').'</h1><p class="description">'.esc_html__('Edit journeys and guest reviews, update photos and design, and review customer feedback from one place.','nile-route').'</p>';
	echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:16px;max-width:1100px;margin-top:24px">';
	$cards = [
		['dashicons-location-alt',__('Journeys','nile-route'),__('Add or edit routes. Each journey uses the same Nile Route page layout and can be featured on the homepage.','nile-route'),$journeys,__('Manage journeys','nile-route'),'primary'],
		['dashicons-star-filled',__('Customer reviews','nile-route'),__('Add a customer review at any time. Published reviews appear in the homepage reviews section.','nile-route'),$reviews,__('Manage reviews','nile-route'),'secondary'],
		['dashicons-format-chat',__('Private feedback','nile-route'),__('Read visitor feedback. A public review draft can only be created when the customer gave permission.','nile-route'),$feedback,__('Review feedback','nile-route'),'secondary'],
		['dashicons-category',__('Destinations','nile-route'),__('Edit destination names, descriptions and the photos used on the homepage cards.','nile-route'),$destinations,__('Manage destinations','nile-route'),'secondary'],
		['dashicons-admin-page',__('Site pages','nile-route'),__('Update standard page copy and add blocks using the WordPress editor.','nile-route'),$pages,__('Manage pages','nile-route'),'secondary'],
	];
	if (current_user_can('edit_theme_options')) { $cards[]=['dashicons-admin-appearance',__('Design & homepage','nile-route'),__('Change hero and section photos, homepage copy, site colors, typography, content width and hero height. Use Additional CSS for detailed styling.','nile-route'),$customizer,__('Customize the site','nile-route'),'secondary']; }
	foreach ($cards as [$icon,$title,$description,$url,$label,$button]) {
		echo '<section style="background:#fff;border:1px solid #dcdcde;padding:20px"><h2 style="margin-top:0"><span class="dashicons '.esc_attr($icon).'" aria-hidden="true"></span> '.esc_html($title).'</h2><p>'.esc_html($description).'</p><a class="button button-'.esc_attr($button).'" href="'.esc_url($url).'">'.esc_html($label).'</a></section>';
	}
	echo '</div><p style="max-width:1100px;margin-top:24px">'.esc_html__('For a new journey: add a title and description, upload a featured image, set the destination and itinerary, then use “Feature this journey on the homepage” if it should appear in the featured list. For a public review: use a display name, add the approved text and rating, preview, then publish.','nile-route').'</p></div>';
}
