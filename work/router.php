<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/') {
    readfile(__DIR__ . '/preview.html');
    return true;
}
return false;