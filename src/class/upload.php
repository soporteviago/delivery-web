<?php


function uploadFile($file64, $fileName, $dir=""){
    $imagen64 = explode(',',$file64);
    $data = $imagen64[1];
    $data = str_replace(' ', '+', $data);
    $data = base64_decode($data);
    $file;
    if($dir==""){
        $file = $_SERVER["DOCUMENT_ROOT"].'/data/'.$fileName;
    }else $file = $dir.$fileName;
    
    $res = file_put_contents($file, $data);
    if (!$res) return false;
    else return true;
}

if(isset($_POST['token']) && isset($_POST['usuario']) && isset($_POST['nombre']) && isset($_POST['data'])){
    $imagen64 = explode(',',$_POST['data']);
    
    $data = $imagen64[1];
    
    $data = str_replace(' ', '+', $data);
    
    $data = base64_decode($data);
    
    $file = $_SERVER["DOCUMENT_ROOT"].'/data/'.$_POST['nombre'];
    
    $success = file_put_contents($file, $data);

    
   
   /*$filename = $_FILES['file']['name'];

   
   $location = $path = $_SERVER["DOCUMENT_ROOT"]."/data/image/".$filename;//"data/image/".$filename;
   $imageFileType = pathinfo($location,PATHINFO_EXTENSION);
   $imageFileType = strtolower($imageFileType);

   
   $valid_extensions = array("jpg","jpeg","png");

   $response = 0;
   
   if(in_array(strtolower($imageFileType), $valid_extensions)) {
      
      if(move_uploaded_file($_FILES['file']['tmp_name'],$location)){
         $response = $location;
      }
   }

   echo $response;
   exit;*/
}

?>