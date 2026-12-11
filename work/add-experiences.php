<?php
require dirname(__DIR__).'/site/wp-load.php';
$items = [
 ['nile-sunset-cruise-in-luxor','Nile Sunset Cruise in Luxor','Enjoy the changing colors of sunset from the Nile in Luxor, with views of the riverbanks and traditional sailboats. Confirm the boat, departure point, schedule, duration and inclusions when requesting this experience.','A relaxed Nile experience as the sun sets over Luxor.','luxor-sunset-nile-cruise.jpeg','Sunset · confirm duration when booking','Departure point and pickup arrangements are confirmed on request.'],
 ['luxor-hot-air-balloon-ride','Luxor Hot Air Balloon Ride','See Luxor from above on an early morning balloon flight, with views across the West Bank and the Nile valley. Flight schedule, pickup, availability, price and inclusions are confirmed when requesting this experience.','An early morning balloon experience above Luxor.','luxor-hot-air-balloon.jpeg','Early morning · confirm schedule when booking','Pickup timing and launch details depend on the operator; confirm them when requesting.'],
];
foreach ($items as [$slug,$title,$body,$excerpt,$filename,$duration,$pickup]) {
 $post = get_page_by_path($slug, OBJECT, 'journey');
 if ($post) { echo "Already exists: {$slug}\n"; continue; }
 $id = wp_insert_post(['post_type'=>'journey','post_status'=>'publish','post_title'=>$title,'post_name'=>$slug,'post_content'=>$body,'post_excerpt'=>$excerpt,'meta_input'=>['_nile_featured'=>'1','_nile_hero_image'=>get_template_directory_uri().'/assets/images/'.$filename,'_nile_duration'=>$duration,'_nile_pickup'=>$pickup,'_nile_whatsapp_message'=>sprintf(__('Hello Nile Route, I would like to request a quote for: %s','nile-route'),$title)]]);
 if (is_wp_error($id)) { fwrite(STDERR,$id->get_error_message()."\n"); exit(1); }
 $term=get_term_by('name','Luxor','destination'); if($term) wp_set_object_terms($id,[(int)$term->term_id],'destination');
 nile_route_attach_theme_image((int)$id,$filename);
 echo "Created: {$slug} (#{$id})\n";
}
