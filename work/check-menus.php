<?php
require dirname(__DIR__).'/site/wp-load.php';
$locations=get_nav_menu_locations();
foreach($locations as $location=>$menu_id){$menu=wp_get_nav_menu_object($menu_id);echo "MENU {$location}: ".($menu?$menu->name:'')."\n";foreach(wp_get_nav_menu_items($menu_id)?:[] as $item)echo $item->title.' | '.$item->url."\n";}
