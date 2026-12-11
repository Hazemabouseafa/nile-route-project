<?php
require dirname(__DIR__).'/site/wp-load.php';
$cruise=get_page_by_path('nile-sunset-cruise-in-luxor',OBJECT,'journey');
$balloon=get_page_by_path('luxor-hot-air-balloon-ride',OBJECT,'journey');
if($cruise && $balloon){$ts=time();foreach([[$balloon,$ts],[$cruise,$ts+1]] as [$p,$time]){$date=date('Y-m-d H:i:s',$time);wp_update_post(['ID'=>$p->ID,'post_date'=>$date,'post_date_gmt'=>get_gmt_from_date($date)]);}}
