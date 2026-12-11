<?php
require dirname(__DIR__).'/site/wp-load.php';
$published=wp_count_posts('nile_review');
$pending=wp_count_posts('nile_feedback');
echo 'custom_logo='.(int)get_theme_mod('custom_logo',0).PHP_EOL;
echo 'published_reviews='.(int)($published->publish??0).PHP_EOL;
echo 'pending_feedback='.(int)($pending->pending??0).PHP_EOL;
