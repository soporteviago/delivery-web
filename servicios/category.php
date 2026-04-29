<?php
header("Content-type: image");
//echo strlen($_GET['image']);
if (isset($_GET['image']) && strlen($_GET['image']) > 0) {
    $imagen = '../data/image/categorias/' . $_GET['image'];
    //echo $imagen;
    if (file_exists($imagen)) {
        $mime_type = image_type_to_mime_type(exif_imagetype($imagen));
        header('Content-Type: ' . $mime_type);
        readfile($imagen);
        //echo $imagen;
    } else {
        //echo "errerer";
        //lo que debería hacer si no existe la imagen
        //se puede mostrar otra imagen, o devolver un 404
        //http_response_code(404);
        die();
    }
} else {
    echo "asdasd";
}