<?php

define('PAGES_FOLDER', __DIR__ . "/../resources/pages");

function view(string $name, $data = [])
{
    extract($data);

    ob_start();

    $page = PAGES_FOLDER."/$name.php";

    if (file_exists($page)) {
        include $page;
    } else {
        ob_end_clean();
        throw new Exception("View {$name} não encontrada!");
    }

    return ob_get_clean();
}
