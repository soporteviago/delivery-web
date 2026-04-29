<?php
$path;

if (isset($_GET['name'])) {
    if ($_GET['name'] == 'login') {
        $path = '../iniciar sesion';
        CheckFile($path);
    } else if ($_GET['name'] == 'producto') {
        $path = '../data/image/' . $_GET['imagen'];
        CheckFile($path);
    } else if ($_GET['name'] == 'categorias') {
        $path = '../data/image/categorias/' . $_GET['imagen'];
        CheckFile($path);
    } else if ($_GET['name'] == 'subcategorias') {
        $path = '../data/image/subcategorias/' . $_GET['imagen'];
        CheckFile($path);
    } else if ($_GET['name'] == 'banner') {
        $path = '../data/slide/' . $_GET['imagen'];
        CheckFile($path);
    } else if ($_GET['name'] == 'portada') {
        $path = '../public/img/' . $_GET['imagen'];
        CheckFile($path);
    }
}

function CheckFile($pth)
{
    if (file_exists($pth)) {
        readfile($pth);
    } else {
        //lo que debería hacer si no existe la path
        //se puede mostrar otra path, o devolver un 404
        //http_response_code(404);
        die();
    }
}