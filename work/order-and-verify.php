<?php
require dirname(__DIR__).'/site/wp-load.php';
$cruise=get_page_by_path('nile-sunset-cruise-in-luxor',OBJECT,'journey');
$balloon=get_page_by_path('luxor-hot-air-balloon-ride',OBJECT,'journey');
if($cruise && $balloon){$date=current_time('mysql');$ts=strtotime($date);wp_update_post(['ID'=>$cruise->ID,'post_date'=>date('Y-m-d H:i:s',$ts),'post_date_gmt'=>get_gmt_from_date(date('Y-m-d H:i:s',$ts))]);wp_update_post(['ID'=>$balloon->ID,'post_date'=>date('Y-m-d H:i:s',$ts+1),'post_date_gmt'=>get_gmt_from_date(date('Y-m-d H:i:s',$ts+1))]);}
foreach(['nile-sunset-cruise-in-luxor','luxor-hot-air-balloon-ride'] as $slug){$p=get_page_by_path($slug,OBJECT,'journey');echo $p->post_title.' | '.get_the_post_thumbnail_url($p->ID,'full')."\n";}
