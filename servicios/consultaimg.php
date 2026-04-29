<?php
header("Content-type: image");
$imagen;

if (isset($_GET['tipo']) && isset($_GET['imagen'])) {
    if ($_GET['tipo'] == 'afiliado') {
        $imagen = '../data/image/afiliados/' . $_GET['imagen'];
        CheckFile($imagen);
    } else if ($_GET['tipo'] == 'producto') {
        $imagen = '../data/image/' . $_GET['imagen'];
        CheckFile($imagen);
    } else if ($_GET['tipo'] == 'categorias') {
        $imagen = '../data/image/categorias/' . $_GET['imagen'];
        CheckFile($imagen);
    } else if ($_GET['tipo'] == 'subcategorias') {
        $imagen = '../data/image/subcategorias/' . $_GET['imagen'];
        CheckFile($imagen);
    } else if ($_GET['tipo'] == 'banner') {
        $imagen = '../data/slide/' . $_GET['imagen'];
        CheckFile($imagen);
    } else if ($_GET['tipo'] == 'portada') {
        $imagen = '../public/img/' . $_GET['imagen'];
        CheckFile($imagen);
    }
}

function CheckFile($img)
{
    if (file_exists($img)) {
        $mime_type = image_type_to_mime_type(exif_imagetype($img));
        header('Content-Type: ' . $mime_type);
        //filename=$archivo");
        readfile($img);
    } else {
        //lo que debería hacer si no existe la imagen
        //se puede mostrar otra imagen, o devolver un 404
        //http_response_code(404);
        die();
    }
}
