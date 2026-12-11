<?php
/** Safe, optional first-run content creation. Existing slugs are never overwritten. */
if (!defined('ABSPATH')) { exit; }
function nile_route_register_importer(): void { add_management_page(__('Nile Route setup','nile-route'),__('Nile Route setup','nile-route'),'manage_options','nile-route-setup','nile_route_importer_page'); }
add_action('admin_menu','nile_route_register_importer');
function nile_route_importer_page(): void {
	if (!current_user_can('manage_options')) { return; }
	$done = false;
	if (isset($_POST['nile_route_import']) && check_admin_referer('nile_route_import_pages','nile_route_import_nonce')) { $done = nile_route_run_demo_import(); }
	echo '<div class="wrap"><h1>'.esc_html__('Nile Route starter content','nile-route').'</h1><p>'.esc_html__('Create the core editable pages and route categories required by this theme. Existing pages with the same slugs are left untouched. This is optional and can be run again safely.','nile-route').'</p>';
	if ($done) { echo '<div class="notice notice-success"><p>'.esc_html__('Starter pages and destination terms are ready. Review the content and assign a homepage under Settings → Reading.','nile-route').'</p></div>'; }
	echo '<form method="post">'; wp_nonce_field('nile_route_import_pages','nile_route_import_nonce'); submit_button(__('Create missing pages and destinations','nile-route'),'primary','nile_route_import'); echo '</form></div>';
}
function nile_route_run_demo_import(): bool {
	if (!current_user_can('manage_options')) { return false; }
	$pages = [
		'home'=>['Home',''], 'luxor'=>['Luxor',''], 'aswan'=>['Aswan',''], 'private-transfers'=>['Private Transfers',''],
		'about'=>['About Us',''], 'contact'=>['Contact',''], 'booking'=>['Booking Inquiry',''], 'faq'=>['FAQ',''], 'privacy-policy'=>['Privacy Policy',''],
	];
	foreach ($pages as $slug=>[$title,$content]) {
		if (!get_page_by_path($slug, OBJECT, 'page')) { wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>$content,'meta_input'=>['_nile_seo_description'=>wp_strip_all_tags($title.' · Nile Route Transfers. Request a quote for private transportation through Egypt.')]]); }
	}
	$terms = ['Luxor','Luxor to Aswan','Aswan','Luxor to Hurghada'];
	foreach ($terms as $term) { if (!term_exists($term,'destination')) { wp_insert_term($term,'destination',['slug'=>sanitize_title($term)]); } }
	$journeys = [
		'luxor-east-and-west-bank'=>['Luxor East & West Bank','Sightseeing transportation for Luxor’s East Bank landmarks—Luxor Temple and Karnak Temple—and West Bank sites including the Valley of the Kings, Temple of Hatshepsut, Medinet Habu and the Colossi of Memnon.','Luxor','Luxor Temple; Karnak Temple; Valley of the Kings; Temple of Hatshepsut; Medinet Habu; Colossi of Memnon'],
		'luxor-to-aswan-via-edfu-kom-ombo'=>['Luxor to Aswan via Edfu and Kom Ombo','A private intercity journey between Luxor and Aswan. Esna, Edfu and Kom Ombo can be requested as optional sightseeing stops.','Luxor to Aswan','Esna; Edfu; Kom Ombo'],
		'aswan-and-abu-simbel'=>['Aswan and Abu Simbel','Private sightseeing transportation in Aswan, with journeys to Philae Temple and the Abu Simbel Temples.','Aswan','Philae Temple; Abu Simbel Temples'],
		'luxor-to-hurghada'=>['Luxor to Hurghada','A private intercity journey from Luxor to Hurghada, with an optional visit to Dendera Temple.','Luxor to Hurghada','Dendera Temple'],
	];
	foreach ($journeys as $slug=>[$title,$content,$destination,$stops]) {
		if (!get_page_by_path($slug, OBJECT, 'journey')) {
			$id = wp_insert_post(['post_type'=>'journey','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>$content,'post_excerpt'=>$content,'meta_input'=>['_nile_featured'=>'1','_nile_stops'=>str_replace('; ',"\n",$stops),'_nile_whatsapp_message'=>sprintf(__('Hello Nile Route, I would like to request a quote for: %s','nile-route'),$title)]]);
			$term = get_term_by('name',$destination,'destination'); if ($id && $term) { wp_set_object_terms($id,[(int)$term->term_id],'destination'); }
		}
	}
	$experiences = [
		'nile-sunset-cruise-in-luxor'=>[
			'Nile Sunset Cruise in Luxor',
			'Enjoy the changing colors of sunset from the Nile in Luxor, with views of the riverbanks and traditional sailboats. Confirm the boat, departure point, schedule, duration and inclusions when requesting this experience.',
			'A relaxed Nile experience as the sun sets over Luxor.',
			'luxor-sunset-nile-cruise.jpeg',
			'Sunset · confirm duration when booking',
			'Departure point and pickup arrangements are confirmed on request.',
		],
		'luxor-hot-air-balloon-ride'=>[
			'Luxor Hot Air Balloon Ride',
			'See Luxor from above on an early morning balloon flight, with views across the West Bank and the Nile valley. Flight schedule, pickup, availability, price and inclusions are confirmed when requesting this experience.',
			'An early morning balloon experience above Luxor.',
			'luxor-hot-air-balloon.jpeg',
			'Early morning · confirm schedule when booking',
			'Pickup timing and launch details depend on the operator; confirm them when requesting.',
		],
	];
	foreach ($experiences as $slug=>[$title,$content,$excerpt,$image,$duration,$pickup]) {
		if (get_page_by_path($slug,OBJECT,'journey')) { continue; }
		$image_url = get_template_directory_uri().'/assets/images/'.$image;
		$id = wp_insert_post(['post_type'=>'journey','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>$content,'post_excerpt'=>$excerpt,'meta_input'=>[
			'_nile_featured'=>'1','_nile_hero_image'=>$image_url,'_nile_duration'=>$duration,'_nile_pickup'=>$pickup,
			'_nile_whatsapp_message'=>sprintf(__('Hello Nile Route, I would like to request a quote for: %s','nile-route'),$title),
		]]);
		$term = get_term_by('name','Luxor','destination');
		if ($id && $term) { wp_set_object_terms($id,[(int)$term->term_id],'destination'); }
		if ($id && !is_wp_error($id)) { nile_route_attach_theme_image((int)$id,$image); }
	}
	flush_rewrite_rules();
	return true;
}
function nile_route_attach_theme_image(int $post_id,string $filename): void {
	$existing = get_posts(['post_type'=>'attachment','post_status'=>'inherit','meta_key'=>'_nile_theme_asset','meta_value'=>$filename,'numberposts'=>1]);
	if ($existing) { set_post_thumbnail($post_id,$existing[0]->ID); return; }
	$source = get_template_directory().'/assets/images/'.$filename;
	if (!is_readable($source)) { return; }
	$upload = wp_upload_bits($filename,null,file_get_contents($source));
	if (!empty($upload['error'])) { return; }
	$type = wp_check_filetype($filename,null);
	$attachment_id = wp_insert_attachment(['post_mime_type'=>$type['type'],'post_title'=>sanitize_text_field(pathinfo($filename,PATHINFO_FILENAME)),'post_status'=>'inherit'],$upload['file'],$post_id,true);
	if (!$attachment_id || is_wp_error($attachment_id)) { return; }
	update_post_meta($attachment_id,'_nile_theme_asset',$filename);
	require_once ABSPATH.'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata($attachment_id,$upload['file']);
	if ($metadata) { wp_update_attachment_metadata($attachment_id,$metadata); }
	set_post_thumbnail($post_id,$attachment_id);
}
