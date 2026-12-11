<?php
/** Journey editorial fields. */
if (!defined('ABSPATH')) { exit; }
function nile_route_add_journey_meta_box(): void { add_meta_box('nile-journey-details', __('Journey details','nile-route'), 'nile_route_journey_meta_box', 'journey', 'normal', 'high'); }
add_action('add_meta_boxes','nile_route_add_journey_meta_box');
function nile_route_journey_meta_box(WP_Post $post): void {
	wp_nonce_field('nile_route_save_journey','nile_route_journey_nonce');
	$fields = [
		'_nile_hero_image'=>__('Hero image URL (optional)','nile-route'), '_nile_duration'=>__('Optional duration','nile-route'), '_nile_pickup'=>__('Pickup information','nile-route'),
		'_nile_stops'=>__('Sightseeing stops (one per line)','nile-route'), '_nile_itinerary'=>__('Journey itinerary (one step per line)','nile-route'),
		'_nile_gallery'=>__('Gallery image URLs (one per line)','nile-route'), '_nile_whatsapp_message'=>__('WhatsApp inquiry message (optional)','nile-route'),
		'_nile_seo_title'=>__('SEO title (optional)','nile-route'), '_nile_seo_description'=>__('Meta description (optional)','nile-route'),
	];
	echo '<div style="display:grid;grid-template-columns:1fr 2fr;gap:12px;align-items:start">';
	foreach ($fields as $key=>$label) {
		$value = get_post_meta($post->ID,$key,true);
		$multi = in_array($key,['_nile_stops','_nile_itinerary','_nile_gallery'],true);
		printf('<label for="%1$s"><strong>%2$s</strong></label>',esc_attr($key),esc_html($label));
		if ($multi) { printf('<textarea id="%1$s" name="%1$s" rows="4" style="width:100%%">%2$s</textarea>',esc_attr($key),esc_textarea($value)); }
		else { printf('<input id="%1$s" name="%1$s" type="text" value="%2$s" style="width:100%%">',esc_attr($key),esc_attr($value)); }
	}
	echo '</div><p><label><input type="checkbox" name="_nile_featured" value="1" ' . checked(get_post_meta($post->ID,'_nile_featured',true),'1',false) . '> ' . esc_html__('Feature this journey on the homepage','nile-route') . '</label></p>';
}
function nile_route_save_journey_meta(int $post_id): void {
	if (!isset($_POST['nile_route_journey_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nile_route_journey_nonce'])),'nile_route_save_journey')) { return; }
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) { return; }
	if (!current_user_can('edit_post',$post_id) || get_post_type($post_id)!=='journey') { return; }
	$plain = ['_nile_hero_image','_nile_duration','_nile_pickup','_nile_whatsapp_message','_nile_seo_title','_nile_seo_description'];
	$multiline = ['_nile_stops','_nile_itinerary','_nile_gallery'];
	foreach ($plain as $key) { if (isset($_POST[$key])) { $value = $key==='_nile_hero_image' ? esc_url_raw(wp_unslash($_POST[$key])) : sanitize_text_field(wp_unslash($_POST[$key])); update_post_meta($post_id,$key,$value); } }
	foreach ($multiline as $key) { if (isset($_POST[$key])) { update_post_meta($post_id,$key,sanitize_textarea_field(wp_unslash($_POST[$key]))); } }
	update_post_meta($post_id,'_nile_featured',isset($_POST['_nile_featured'])?'1':'0');
}
add_action('save_post','nile_route_save_journey_meta');
