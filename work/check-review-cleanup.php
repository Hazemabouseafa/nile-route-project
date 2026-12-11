<?php
require dirname(__DIR__).'/site/wp-load.php';
global $wpdb;
$count=(int)$wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type IN ('nile_review','nile_feedback') AND post_title LIKE 'Nile Route TEST Review %'");
echo "Remaining test records: {$count}\n";
