<?php
/** Journeys and destination taxonomy. */
if (!defined('ABSPATH')) { exit; }
function nile_route_register_content(): void {
	register_post_type('journey', [
		'labels'=>['name'=>__('Journeys','nile-route'),'singular_name'=>__('Journey','nile-route'),'add_new_item'=>__('Add journey','nile-route'),'edit_item'=>__('Edit journey','nile-route')],
		'public'=>true,'has_archive'=>'journeys','rewrite'=>['slug'=>'journeys','with_front'=>false],'menu_icon'=>'dashicons-location-alt','show_in_rest'=>true,
		'supports'=>['title','editor','excerpt','thumbnail','revisions','custom-fields'],'taxonomies'=>['destination'],
	]);
	register_taxonomy('destination',['journey'],[
		'labels'=>['name'=>__('Destinations','nile-route'),'singular_name'=>__('Destination','nile-route')],
		'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,'rewrite'=>['slug'=>'destinations'],
	]);
}
add_action('init','nile_route_register_content');
function nile_route_flush_rewrite_on_switch(): void { nile_route_register_content(); flush_rewrite_rules(); }
add_action('after_switch_theme','nile_route_flush_rewrite_on_switch');

function nile_route_destination_add_field(): void {
	echo '<div class="form-field"><label for="nile-destination-image">'.esc_html__('Destination image URL','nile-route').'</label><input type="url" id="nile-destination-image" name="nile_destination_image" value=""><p class="description">'.esc_html__('Use an owner-provided or licensed image from the WordPress media library.','nile-route').'</p></div>';
	wp_nonce_field('nile_route_destination_meta','nile_route_destination_nonce');
}
add_action('destination_add_form_fields','nile_route_destination_add_field');
function nile_route_destination_edit_field(WP_Term $term): void {
	$value = get_term_meta($term->term_id,'_nile_destination_image',true);
	echo '<tr class="form-field"><th scope="row"><label for="nile-destination-image">'.esc_html__('Destination image URL','nile-route').'</label></th><td><input type="url" id="nile-destination-image" name="nile_destination_image" value="'.esc_attr($value).'" class="regular-text"><p class="description">'.esc_html__('Use an owner-provided or licensed image from the WordPress media library.','nile-route').'</p></td></tr>';
	wp_nonce_field('nile_route_destination_meta','nile_route_destination_nonce');
}
add_action('destination_edit_form_fields','nile_route_destination_edit_field');
function nile_route_save_destination_image(int $term_id): void {
	if (!isset($_POST['nile_route_destination_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nile_route_destination_nonce'])),'nile_route_destination_meta') || !current_user_can('edit_term',$term_id) || !isset($_POST['nile_destination_image'])) { return; }
	update_term_meta($term_id,'_nile_destination_image',esc_url_raw(wp_unslash($_POST['nile_destination_image'])));
}
add_action('created_destination','nile_route_save_destination_image');
add_action('edited_destination','nile_route_save_destination_image');
