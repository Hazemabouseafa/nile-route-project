<?php
require dirname(__DIR__).'/site/wp-load.php';
foreach (['nile-sunset-cruise-in-luxor','luxor-hot-air-balloon-ride'] as $slug) {
 $p=get_page_by_path($slug,OBJECT,'journey');
 if (!$p) { echo "MISSING {$slug}\n"; continue; }
 $thumb=get_post_thumbnail_id($p->ID);
 echo $p->post_title.' | status='.$p->post_status.' | featured='.get_post_meta($p->ID,'_nile_featured',true).' | attachment='.(int)$thumb.' | permalink='.get_permalink($p->ID)."\n";
}
