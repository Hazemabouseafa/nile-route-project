<?php
require dirname(__DIR__).'/site/wp-load.php';
echo 'archive='.get_post_type_archive_link('journey')."\n";
echo 'permalink_structure='.get_option('permalink_structure')."\n";
