<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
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
    $subcategoria = 	trim(strtoupper($_REQUEST["subcategoria"]));
    $idCategoria =      $_REQUEST["categoria"];
    $descripcion = 		$_REQUEST["descripcion"];
    $header = array('Content-Type: application/x-www-form-urlencoded');
    //$imagen = 		    $_REQUEST["image"];//$imagen = 		    $_REQUEST["categoria"];

    $nombre_archivo =$_FILES['image']['name'];
    $path = $_SERVER["DOCUMENT_ROOT"]."/data/image/subcategorias/";

    if ($_POST["submit"] == "Registrar") {
        if ($nombre_archivo == "") return header("location: adminSubcategorias.php?res=Error, Es necesario cargar una imagen");
        
        $resImage = loadImage($_FILES['image'],$path);
        if($resImage["error"] == true) return header("location: adminSubcategorias.php?res=Error, No se pudo cargar la imagen. ".$resImage["message"]);
        //print_r($header);
        $body = array("subcategoria"=> $subcategoria,"idCategoria"=>$idCategoria,"descripcion"=>$descripcion,"imagen"=>$resImage["message"]);
        //print_r( $body);
        $curl = new newCurl();
        $response = $curl->curlPost(constant("PATHAPI").'v1/admin/setSubcategoria/'.$_SESSION["adminToken"],$header,$body);
        //print_r($response);
        if($response["error"] == false){
            $_SESSION["adminToken"] = $response["token"];
            return header("location: adminSubcategorias.php?res=Subcategoria guardada");
        }else{
            if($response["token"] == "") return header("location: logout.php?res=Error en la autenticacion");
            else{
                $_SESSION["adminToken"] = $response["token"];
                return header("location: adminSubcategorias.php?res=Error al guardar subcategoria, intentelo nuevamente");
            }
        }
    }elseif ($_POST["submit"] == "Actualizar") {
        $idSubcategoria = 		    $_REQUEST["idSubcategoria"];
        $nombreImagen = 		$_REQUEST["nombreImagen"];
        if ($nombre_archivo != ""){
            $resImage = loadImage($_FILES['image'],$path);
            if (!$resImage["error"]) $nombreImagen = $resImage["message"];
            elseif ($resImage["error"]) return header ("location: adminSubcategorias.php?res=Error al actualizar subcategoria<br>Error No se pudo cargar la imagen. <br>".$resImage["message"]); 
        } 
        $body = array("idCategoria"=> $idCategoria,"subcategoria"=> $subcategoria,"descripcion"=>$descripcion,"imagen"=>$nombreImagen,"idSubcategoria"=>$idSubcategoria);
        $curl = new newCurl();
        $response = $curl->curlPut(constant("PATHAPI").'v1/admin/updateSubcategoria/'.$_SESSION["adminToken"],$header,$body);
        //echo $response;
        if($response["error"] == false){
            $_SESSION["adminToken"] = $response["token"];
            return header("location: adminSubcategorias.php?res=Categoria actualizada");  
        }else{
            if($response["token"] =="") return header("location: logout.php?res=Error en la autenticacion");
            else{
                $_SESSION["adminToken"] = $response["token"];
                return header("location: adminSubcategorias.php?res=Error al guardar categoria, intentelo nuevamente");
            }
        }

    }
}


    $categorias;
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getCategorias"),true);
	if($resCategorias["error"] == false){
		$categorias = $resCategorias["data"];
    }


    $categoria = (isset($_GET["categoria"]))?$_GET["categoria"]:"";
    $idCategoria = (isset($_GET["idCategoria"]))?$_GET["idCategoria"]:"";
    //$idCategoria = $_GET["idCategoria"];
    $subcategorias = array();
    $resSubcategorias;
    if ($idCategoria =="") {
        $resSubcategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getSubcategorias"),true);
    }else{
        $resSubcategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getSubcategorias/".$idCategoria),true);
    }
	
	if($resSubcategorias["error"] == false){
		$subcategorias = $resSubcategorias["data"];
    }else print_r($resSubcategorias);

    $subcategoria;
    if(isset($_GET["idSubcategoria"])){
        foreach ($subcategorias as $key => $val) {
            if ($val["idSubcategoria"]==$_GET["idSubcategoria"]) {
                $subcategoria = $val;
                break;
            }
        }
    }


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subcategorias</title>
    <script src="../public/js/jquery-3.5.1.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/datatables.min.js"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="../public/css/datatables.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">
    <style>
        .pusher{min-height: 100% !important}
        .contenedor{width: 100%; min-height: 100% !important; padding: 1rem !important; margin-top: 20px !important;}
        .contenedor>div{background-color: #fff; border-radius: 0.5rem; padding: 0.5rem;margin:0.3rem }
        .categorias{min-width: 25rem;}
        .lista{width: 100% !important;}
            #tbSubcategorias{width: 100% !important;}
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
                <form action="adminSubcategorias.php" method="POST" class="ui form" enctype="multipart/form-data">
                    <h3>Formulario de Subcategorias</h3>
                    <div class="field">
                        <label>Subcategoria</label>
                        <input type="text" name="subcategoria" id="subcategoria" required maxlength="28" autocomplete="off" value="<?php if(isset($_GET["idSubcategoria"])) echo $subcategoria["subcategoria"];?>">
                        <input type="hidden" name="idSubcategoria" value="<?php if(isset($_GET["idSubcategoria"])) echo $subcategoria["idSubcategoria"];?>">
                    </div>
                    <div class="field">
                        <label>Categoria</label>
                            <select name="categoria" id="categoria">
                            <?php
                            foreach ($categorias as $key => $val) {
                                if (isset($_GET["idSubcategoria"]) && $subcategoria["idCategoria"] == $val["idCategoria"]) {
                                    echo '<option selected value="'.$val["idCategoria"].'">'.$val["categoria"].'</option>';
                                }else echo '<option value="'.$val["idCategoria"].'">'.$val["categoria"].'</option>';
                                
                            }
                            ?>
                            </select>
                    </div>
                    <div class="field">
                        <label>Descripcion / Referencia</label>
                        <input type="text" name="descripcion" id="descripcion" maxlength="50" value="<?php if(isset($_GET["idSubcategoria"])) echo $subcategoria["descripcion"];?>">
                    </div>
                    <div class="field">
                        <label for="">Imagen</label>
                        <i style="color: grey; font-size: 0.8rem;">Cargar imagenes con ancho min: 1000px</i>
                        <input type="file" name="image" id="image" <?php if(!isset($_GET["idSubcategoria"])) echo "required";?>>
                        <input type="hidden" name="nombreImagen" value="<?php if(isset($_GET["idSubcategoria"])) echo $subcategoria["img"];?>">
                    </div>
                    <div class="field" style="min-height: 10rem;">
                        <div id="viewImg" class="imgLiquidFill" style="width: 220px; height: 200px;overflow: hidden; margin: 0 auto; border: solid 1px #c0c0c0">
                        <?php if(isset($_GET["idSubcategoria"])) echo "<img style='width:250px !important' src='".constant("PATH")."data/image/subcategorias/".$subcategoria["img"]."'>";?>
                        </div>
                    </div>
                    <div class="field">
                        <input class="ui red button" type="submit" name="submit" value="<?php if(isset($_GET["idSubcategoria"])) echo "Actualizar"; else echo "Registrar";?>">
                        <a class="ui basic button" href="adminSubcategorias.php">Cancelar</a>
                    </div>
                </form>
            </div>
            <div id="modalImage" class="ui tiny modal imgLiquidFill">
                </div>
            <div class="lista ten wide column">
                <h3> Lista de Subcategorias - <?php echo $categoria; ?> </h3>
                <!-- <div class="ui form">
                    <div class="field">
                        <label >Seleccione categoria</label>
                        <select id="listaCategorias">                        
                            <?php
                            foreach ($categorias as $key => $val) {
                                if(isset($_GET["idCategoria"]) && $val["idCategoria"]==$_GET["idCategoria"]){
                                    echo '<option selected value="'.$val["idCategoria"].'">'.$val["categoria"].'</option>';
                                }else echo '<option value="'.$val["idCategoria"].'">'.$val["categoria"].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div> -->
                
                <table id="tbSubcategorias" class="ui striped table" >
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Subcategoria</th>
                        <!-- <th>Categoria</th> -->
                        <th>Categorias</th>
                        <th>Descripcion</th>
                        <th>Ver imagen</th>
                        <th>Editar</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                        //print_r($subcategorias);
						foreach ($subcategorias as $key => $val) {
                            //<td>'.$val["descripcion"].'</td>
                            echo '<tr>
                                <td>'.$val["idSubcategoria"].'</td>
                                <td>'.$val["subcategoria"].'</td>
                                <td>'.$val["categoria"].'</td>
                                <td>'.$val["descripcion"].'</td>
                                <td><a href="#verImagen" class="verImgen" title="'.constant("PATH").'data/image/subcategorias/'.$val["img"].'">'.$val["img"].'</a></td>
                                <td><a href="adminSubcategorias.php?idSubcategoria='.$val["idSubcategoria"].'&idCategoria='.$idCategoria.'&categoria='.$categoria.'"><i class="green edit icon"></i></a></td>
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
    <script type="text/javascript" src="public/js/admin.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
	<script>
		$(document).ready(function() {
  			$(".imgLiquidFill").imgLiquid();
		});
	</script>
    <!-- <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/dataTables.semanticui.min.js"></script> -->
    
    <script>
        /*$(document).ready(function () {
            $.noConflict();
            $('#tbSubcategorias').DataTable();
        });*/
    </script>
    <script>
        $(".verImgen").click(function(){
            let title = $(this).attr('title');
            var img = document.createElement('img');
            img.src = title;
            img.style.width = "100%";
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

  // Le decimos que cuando este listo ejecute el código interno
  			reader.onload = function(){
    			let preview = document.getElementById('viewImg'),
            	image = document.createElement('img');
				/*image.style.width= "100%";*/
    			image.src = reader.result;
    			preview.innerHTML = '';
				preview.append(image);
				$(".imgLiquidFill").imgLiquid();
  			};
		}
	</script>
    <script>
        document.getElementById("listaCategorias").onchange = function(e) {
            window.location.href = "adminSubcategorias.php?idCategoria="+this.value;
        }
    </script>
    <script>
		setInterval(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);
	</script>
</body>
</html>