<?php
require dirname(__DIR__).'/site/wp-load.php';
$q=new WP_Query(['post_type'=>'journey','posts_per_page'=>10,'meta_key'=>'_nile_featured','meta_value'=>'1']);
foreach($q->posts as $p) echo $p->ID.' | '.$p->post_date.' | '.get_post_meta($p->ID,'_nile_featured',true).' | '.$p->post_title."\n";
