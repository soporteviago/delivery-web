<?php

function loadDocs($doc,$ruta,$nombre){
    //var_dump($doc);
    $response = array("error" => true, "message"=> "");
    $nombre_archivo =$doc['name'];
    $tipo_archivo = $doc['type'];
    $tamano_archivo = $doc['size'];
    $archivo= $doc['tmp_name'];
    $res = explode(".", $nombre_archivo);
    $extension = $res[count($res)-1];
    
    
    // validar tamaño max 2mb
    if($doc['type']=='application/pdf' || $doc['type']=='application/msword' || $doc['type']=='application/vnd.openxmlformats-officedocument.wordprocessingml.document'){
        if($doc['size']>2097152){
            $response["message"]= "Solo documentos con un tamaño maximo de 2Mb";
            return $response;
        }
        
    
        //if (strlen($nombre_archivo)>50) $nombre_archivo = trim(substr($nombre_archivo,0,50)).".".$extension;
        $target_file = $ruta . $nombre.".".$extension;
    
        if (move_uploaded_file($archivo, $target_file)){
            $response["error"] = false; 
            $response["message"] = $nombre.".".$extension;
        }else $response["message"] = "No se cargo el  archivo:".$nombre.".".$extension;
    
        return $response;
    }else{
        $response["message"]= "Solo se permite la cargar de documentos: *.pdf, *.docx y *.doc";
        return $response;
    }
    
}

function loadFiles($doc,$ruta,$nombre){
    $response = array("error" => true, "message"=> "");
    $nombre_archivo =$doc['name'];
    $tipo_archivo = $doc['type'];
    $tamano_archivo = $doc['size'];
    $archivo= $doc['tmp_name'];
    $res = explode(".", $nombre_archivo);
    $extension = $res[count($res)-1];
    
    // validar tamaño max 2mb
    if($doc['size'] > 2097152){
        $response["message"]= "Solo documentos con un tamaño maximo de 2Mb";
        return $response;
    }
    $target_file = $ruta . $nombre.".".$extension;
    if (move_uploaded_file($archivo, $target_file)){
        $response["error"] = false; 
        $response["message"] = $nombre.".".$extension;
    }else $response["message"] = "No se cargo el  archivo:".$nombre.".".$extension;
    return $response;
}






?>