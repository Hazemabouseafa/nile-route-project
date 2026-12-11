<?php
require dirname(__DIR__) . '/site/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/theme.php';
$theme = wp_get_theme('nile-route');
if (!$theme->exists()) { fwrite(STDERR, "Nile Route theme is missing.\n"); exit(1); }
switch_theme('nile-route');
if (function_exists('nile_route_register_content')) { nile_route_register_content(); }
$pages = [
 'home'=>['Home',''], 'luxor'=>['Luxor',''], 'aswan'=>['Aswan',''], 'private-transfers'=>['Private Transfers',''],
 'about'=>['About Us',''], 'contact'=>['Contact',''], 'booking'=>['Booking Inquiry',''], 'faq'=>['FAQ',''], 'privacy-policy'=>['Privacy Policy',''],
];
foreach ($pages as $slug=>$item) {
 if (!get_page_by_path($slug, OBJECT, 'page')) {
  wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_title'=>$item[0],'post_name'=>$slug,'post_content'=>$item[1]]);
 }
}
$home=get_page_by_path('home',OBJECT,'page');
if ($home) { update_option('show_on_front','page'); update_option('page_on_front',(int)$home->ID); update_option('page_for_posts',0); }
foreach (['Luxor','Luxor to Aswan','Aswan','Luxor to Hurghada'] as $term) {
 if (!term_exists($term,'destination')) { wp_insert_term($term,'destination',['slug'=>sanitize_title($term)]); }
}
$journeys = [
 'luxor-east-and-west-bank'=>['Luxor East & West Bank','Sightseeing transportation for Luxor’s East Bank landmarks—Luxor Temple and Karnak Temple—and West Bank sites including the Valley of the Kings, Temple of Hatshepsut, Medinet Habu and the Colossi of Memnon.','Luxor','Luxor Temple; Karnak Temple; Valley of the Kings; Temple of Hatshepsut; Medinet Habu; Colossi of Memnon'],
 'luxor-to-aswan-via-edfu-kom-ombo'=>['Luxor to Aswan via Edfu and Kom Ombo','A private intercity journey between Luxor and Aswan. Esna, Edfu and Kom Ombo can be requested as optional sightseeing stops.','Luxor to Aswan','Esna; Edfu; Kom Ombo'],
 'aswan-and-abu-simbel'=>['Aswan and Abu Simbel','Private sightseeing transportation in Aswan, with journeys to Philae Temple and the Abu Simbel Temples.','Aswan','Philae Temple; Abu Simbel Temples'],
 'luxor-to-hurghada'=>['Luxor to Hurghada','A private intercity journey from Luxor to Hurghada, with an optional visit to Dendera Temple.','Luxor to Hurghada','Dendera Temple'],
];
foreach ($journeys as $slug=>$item) {
 if (get_page_by_path($slug,OBJECT,'journey')) { continue; }
 [$title,$body,$destination,$stops]=$item;
 $id=wp_insert_post(['post_type'=>'journey','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>$body,'post_excerpt'=>$body,'meta_input'=>['_nile_featured'=>'1','_nile_stops'=>str_replace('; ',"\n",$stops),'_nile_whatsapp_message'=>sprintf(__('Hello Nile Route, I would like to request a quote for: %s','nile-route'),$title)]]);
 $term=get_term_by('name',$destination,'destination'); if ($id && $term) { wp_set_object_terms($id,[(int)$term->term_id],'destination'); }
}
flush_rewrite_rules(false);
echo "Theme active. Homepage set. Starter pages, routes, and destinations created if missing.\n";