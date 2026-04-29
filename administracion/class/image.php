<?php

function loadImage($image,$ruta,$nombre=""){
    //var_dump($image);
    $response = array("error" => true, "message"=> "");
    $nombre_archivo =$image['name'];
    $tipo_archivo = $image['type'];
    $tamano_archivo = $image['size'];
    $archivo= $image['tmp_name'];
    $res = explode(".", $nombre_archivo);
    $extension = $res[count($res)-1];
    if($nombre != "") $nombre_archivo = $nombre.$extension;
    if ($extension != "jpg" && $extension != "png" && $extension != "jpeg"  && $extension != "gif"){
        $response["message"]= "Solo se permite la cargar de imagenes: JPG, PNG, GIF";
        return $response;
    } 
    if ($tamano_archivo > 722000){
        $response["message"] = "El tamaño de los archivos no es correcta. Solo se permite la carga de hasta 700kb";
        return $response;
    } 
    
    
    
    if (strlen($nombre_archivo)>80) $nombre_archivo = substr($nombre_archivo,0,77).$extension;
    $target_file = $ruta . $nombre_archivo;


    //if (file_exists($archivo)){
        //$response["message"] = "Archivo no existe: ".$tamano_archivo;
        //return $response;
    //} 
    
    
    
    if (move_uploaded_file($archivo, $target_file)){
        $response["error"] = false; 
        $response["message"] = $nombre_archivo; 
    } else $response["message"] = "Error al subir archivo";

    return $response;
}

?>