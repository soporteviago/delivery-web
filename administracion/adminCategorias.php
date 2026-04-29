<?php
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]==false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesión");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}

if(isset($_POST["submit"])){
    $token = 			$_SESSION["adminToken"];
    $server = 			$_SERVER["SERVER_NAME"];
    $categoria = 		trim(strtoupper($_REQUEST["categoria"]));
    $descripcion = 		($_REQUEST["descripcion"]);
    $header = array('Content-Type: application/x-www-form-urlencoded');
    
    $nombre_archivo =$_FILES['image']['name'];
    $path = $_SERVER["DOCUMENT_ROOT"]."/data/image/categorias/";

    if ($_POST["submit"] == "Registrar") {
        if ($nombre_archivo == "") return header("location: adminCategorias.php?res=Es necesario cargar una imagen");
        
        $resImage = loadImage($_FILES['image'],$path);
        if($resImage["error"] == true) return header("location: adminCategorias.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
        $body = array("categoria"=> $categoria,"descripcion"=>$descripcion,"imagen"=>$resImage["message"]);
        $curl = new newCurl();
        $response = $curl->curlPost(constant("PATHAPI").'v1/admin/setCategoria/'.$_SESSION["adminToken"],$header,$body);
        //print_r($response);
        if($response["error"] == false){
            $_SESSION["adminToken"] = $response["token"];
            return header("location: adminCategorias.php?res=Categoria guardada");
        }else{
            if($response["token"] == "") return header("location: logout.php?res=Error en la autenticacion");
            else{
                $_SESSION["adminToken"] = $response["token"];
                header("location: adminCategorias.php?res=Error al guardar categoria, intentelo nuevamente");
            }
        }
    }elseif ($_POST["submit"] == "Actualizar") {
        $idCategoria = 		    $_REQUEST["idCategoria"];
        $nombreImagen = 		$_REQUEST["nombreImagen"];
        if ($nombre_archivo != ""){
            $resImage = loadImage($_FILES['image'],$path);
            if (!$resImage["error"]) $nombreImagen = $resImage["message"];
            elseif ($resImage["error"]) return header ("location: adminCategorias.php?res=Error al actualizar categoria<br>Error No se pudo cargar la imagen. <br>".$resImage["message"]); 
            //

        } 
        $body = array("idCategoria"=> $idCategoria,"categoria"=> $categoria,"descripcion"=>$descripcion,"imagen"=>$nombreImagen);
        $curl = new newCurl();
        $response = $curl->curlPut(constant("PATHAPI").'v1/admin/updateCategoria/'.$_SESSION["adminToken"],$header,$body);
        echo "--------------------------------";
        var_dump($response);
        
        /*if($response["error"] == false){
            $_SESSION["adminToken"] = $response["token"];
            return header("location: adminCategorias.php?res=Categoria actualizada");  
        }else{
            if($response["token"] =="") return header("location: logout.php?res=Error en la autenticacion");
            else{
                $_SESSION["adminToken"] = $response["token"];
                return header("location: adminCategorias.php?res=Error al actualizar categoria, intentelo nuevamente");
            }
        }*/

    }
}

    $categorias;
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getCategorias"),true);
	if($resCategorias["error"] == false){
		$categorias = $resCategorias["data"];
    }
    
$categoria;
if(isset($_GET["id"]) && is_numeric($_GET["id"])){
    foreach ($categorias as $key => $val) {
        if ($val["idCategoria"] == $_GET["id"]) {
            $categoria = $val;
        }
    }
}


    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">
    <style>
        .pusher{min-height: 100% !important}
        .contenedor{width: 100%; min-height: 100% !important; padding: 1rem !important; margin-top: 20px !important;}
        .contenedor>div{background-color: #fff; border-radius: 0.5rem; padding: 0.5rem;margin:0.3rem }
        .categorias{min-width: 25rem;}
    </style>
</head>
<body>
    <?php
		include_once("header.php");
	?>
	<div class="pusher">
    <?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
        
        
        <div class="contenedor ui column centered grid">
        <?php //echo $_SESSION["adminToken"];?>    
            <div class="categorias five wide column">
                <form action="adminCategorias.php" method="POST" class="ui form" enctype="multipart/form-data">
                    <h3>Formulario de categorias</h3>
                    <div class="field">
                        <label>Categoria</label>
                        <input type="text" name="categoria" id="categoria" required maxlength="28" autocomplete="off" value="<?php if(isset($_GET["id"])) echo $categoria["categoria"];?>">
                        <input type="hidden" name="idCategoria" value="<?php if(isset($_GET["id"])) echo $categoria["idCategoria"];?>">
                    </div>
                    <div class="field">
                        <label>Descripcion / Referencia</label>
                        <input type="text" name="descripcion" id="descripcion" maxlength="50" value="<?php if(isset($_GET["id"])) echo $categoria["descripcion"];?>">
                    </div>
                    <div class="field">
                        <label for="">Imagen</label>
                        <i style="color: grey; font-size: 0.8rem;">Cargar imagenes con ancho min: 1000px</i>
                        <input type="file" name="image" id="image" <?php if(!isset($_GET["id"])) echo "required";?>>
                        <input type="hidden" name="nombreImagen" value="<?php if(isset($_GET["id"])) echo $categoria["img"];?>">
                    </div>
                    <div class="field" style="min-height: 10rem;">
                        <div id="viewImg" class="imgLiquidFill" style="width: 220px; height: 200px;overflow: hidden; margin: 0 auto; border: solid 1px #c0c0c0">
                        <?php if(isset($_GET["id"])) echo "<img style='width:250px !important' src='".constant("PATH")."data/image/categorias/".$categoria["img"]."'>";?>
                        </div>
                    </div>
                    <div class="field">
                        <input class="ui red button" type="submit" name="submit" value="<?php if(isset($_GET["id"])) echo "Actualizar"; else echo "Registrar";?>">
                        <a class="ui basic button" href="adminCategorias.php">Cancelar</a>
                    </div>
                </form>
            </div>
            <div class="lista ten wide column">
                <table class="ui striped table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Categoria</th>
                        <th>Descripcion</th>
                        <th>Ver imagen</th>
                        <th>Editar</th>
                        <th>Subcategorias</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
						foreach ($categorias as $key => $val) {
                            echo '<tr>
                                <td>'.$val["idCategoria"].'</td>
                                <td>'.$val["categoria"].'</td>
                                <td>'.$val["descripcion"].'</td>
                                <td><a href="#verImagen" class="verImgen" title="'.constant("PATH").'data/image/categorias/'.$val["img"].'">'.$val["img"].'</a></td>
                                <td><a href="adminCategorias.php?id='.$val["idCategoria"].'"><i class="green edit icon"></i></a></td>
                                <td><a href="adminSubcategorias.php?idCategoria='.$val["idCategoria"].'&categoria='.$val["categoria"].'"><i class="green list icon"></i></a></td>
                            <tr>';
						}
					?>
                    </tbody>
                    <tr>
                        <td></td>
                    </tr>
                </table>
                <div id="modalImage" class="ui tiny modal imgLiquidFill">
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="public/js/admin.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
    <script>
        $(".verImgen").click(function(){
            let title = $(this).attr('title');
            var img = document.createElement('img');
            img.src = title;
            img.style.width = "100%";
            //$("#image").attr('src',title);

            //$("#descripcion").html(title);
            $("#modalImage").html(img);
            $('.ui.modal')
                .modal('show')
            ;
        })
    </script>
    <script>
		document.getElementById("image").onchange = function(e) {
  			let reader = new FileReader();
  			reader.readAsDataURL(e.target.files[0]);
  			reader.onload = function(){
    			let preview = document.getElementById('viewImg'),
            	image = document.createElement('img');
    			image.src = reader.result;
    			preview.innerHTML = '';
				preview.append(image);
				$(".imgLiquidFill").imgLiquid();
  			};
		}
	</script>
    <script>
		setInterval(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>