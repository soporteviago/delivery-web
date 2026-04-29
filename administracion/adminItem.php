<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]===false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesi贸n");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}

$unidadesMedida;
	$resUM = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getUnidadesMedidas"),true);
	if($resUM["error"] == false){
		$unidadesMedida = $resUM["data"];
	}

if(isset($_POST["submit"])){
    $idProveedor = 		$_REQUEST["afiliado"];//$_SESSION["adminData"][0]["idProveedor"];
	$token = 			$_SESSION["adminToken"];
	$server = 			$_SERVER["SERVER_NAME"];
	$titulo = 			strtoupper($_REQUEST["producto"]);
	$descripcion = 		$_REQUEST["descripcion"];
	$codigo = 			strtoupper($_REQUEST["codigo"]);
	$idUnidadMedida = 	$_REQUEST["unidadMedida"];
	$marca = 			strtoupper($_REQUEST["marca"]);
	$modelo = 			strtoupper($_REQUEST["modelo"]);
	$idCategoria = 		$_REQUEST["categoria"];
	$idSubcategoria = 	$_REQUEST["subcategoria"];
	$img = 				$_REQUEST["producto"];
	$tiempoPreparado =	$_REQUEST["tiempoPreparado"];
	$precioUnitario = 	number_format($_REQUEST["precioVenta"],2,".","");
	$stock = 			$_REQUEST["stock"];
	
	$nombre_archivo =$_FILES['image']['name'];
    $path = $_SERVER["DOCUMENT_ROOT"]."/data/image/";
	if ($_POST["submit"] == "Registrar") {
	    if ($nombre_archivo == "") return header("location: adminItem.php?res=Es necesario cargar una imagen");
	    $nombreImagen = 'aqupe-'.$titulo.'-'.rand(5,6);
	    $resImage = loadImage($_FILES['image'],$path,$nombreImagen,$_FILES["image"]["tmp_name"]);
        if($resImage["error"] == true) return header("location: adminItem.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
	    
		$header = array('Content-Type: application/x-www-form-urlencoded');
		$body = array("titulo"=> $titulo,"codigo"=>$codigo,"descripcion"=>$descripcion,"modelo"=>$modelo,"marca"=>$marca,"img"=>$resImage["message"],"precioUnitario"=>$precioUnitario,"stock"=>$stock,"idUnidadMedida"=>$idUnidadMedida,"idProveedor"=>$idProveedor,"idCategoria"=>$idCategoria,"idSubcategoria"=>$idSubcategoria,"tiempoPreparado"=>$tiempoPreparado);
		$curl = new newCurl();
		$response=$curl->curlPost(constant("PATHAPI").'v1/admin/setItemW/'.$token,$header,$body);
		//print_r($body);
		if($response["error"] === false){
            $_SESSION["adminToken"] = $response["token"];
            return header("location: adminItem.php?res=Producto a帽adido");
        }else{
            if($response["token"] == "") return header("location: logout.php?res=Error en la autenticacion");
            else{
                //$_SESSION["adminToken"] = $response["token"];
                return header("location: adminItem.php?res=Error al guardar producto, intentelo nuevamente");
            }
        }
    }elseif ($_POST["submit"] == "Actualizar") {
        $idProducto = 	$_REQUEST["idProducto"];
		$nombreImagen = 		$_REQUEST["nombreImagen"];
		$header = array('Content-Type: application/x-www-form-urlencoded');
		
		if ($nombre_archivo != ""){
		    $resImage = loadImage($_FILES['image'],$path);
		    if (!$resImage["error"]) $nombreImagen = $resImage["message"];
		    elseif ($resImage["error"]) return header("location: adminItem.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
		    
		}
        
		$body = array("titulo"=> $titulo,"codigo"=>$codigo,"descripcion"=>$descripcion,"modelo"=>$modelo,"marca"=>$marca,"img"=>$nombreImagen,"precioUnitario"=>$precioUnitario,"stock"=>$stock,"idUnidadMedida"=>$idUnidadMedida,"idProveedor"=>$idProveedor,"idCategoria"=>$idCategoria,"idSubcategoria"=>$idSubcategoria,"tiempoPreparado"=>$tiempoPreparado,"idProducto"=>$idProducto);
		$curl = new newCurl();
		$res=$curl->curlPut(constant("PATHAPI").'v1/admin/updateItem/'.$token,$header,$body);
		//print_r ($res);
		if($res["error"] === false){
			//$_SESSION["adminToken"] = $res["token"];
			header("location: adminItems.php?res=Producto actualizado");
		}else{
			if($res["token"] =="") header("location: logout.php?res=Error en la autenticacion&return=afiliadoItem.php");
			else{
				//$_SESSION["adminToken"] = $res["token"];
				header("location: adminItems.php?res=No se pudo actualizar el producto");
			} 
		}

    }
}

    $categorias;
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getCategorias"),true);
	if($resCategorias["error"] == false){
		$categorias = $resCategorias["data"];
    }
    
    
    $afiliados;
	$res = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getAfiliadosMin/".$_SESSION["adminToken"]),true);
	if($res["error"] == false){
		$afiliados = $res["data"];
    }
    //print_r($categorias);
    
$categoria;
if(isset($_GET["id"]) && is_numeric($_GET["id"])){
    foreach ($categorias as $key => $val) {
        if ($val["idCategoria"] == $_GET["id"]) {
            $categoria = $val;
        }
    }
}

$item = array();
	if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
		
		$resItem = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getItem/".$_GET["id"]),true);
		if($resItem["error"] == false){
			$item = $resItem["data"];
		}//else  print_r($resItem);
	}
    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro nuevo producto - admin</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">
    <style>
        .pusher{min-height: 100% !important}
        .contentForm{width: 100%;  border-radius: 0.4rem; margin: 0 auto !important; padding: 1rem;}
        #formItem{ padding: 1rem;background-color: #fff; margin: 1rem; border-radius: 0.5rem; max-width: 60rem !important;}
        /*form{max-width:900px !important; }*/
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
        
        <div class="contentForm  ui stackable centered one column grid">
			<form id="formItem" class="column ui form" action="adminItem.php" method="POST" enctype="multipart/form-data">
				<h3>Formulario de registro Producto/Item</h3>
				<?php //echo $resCurl. "<br><br>"; 
				//print_r($item); 
				//echo "token:".$_SESSION["adminToken"];
				?>
				
				<?php if(count($item)>0){
				    echo '<input type="hidden" value="'.$_GET['afiliado'].'" name="afiliado"/>';
				}else{?>
				<div class="field">
					<label for="">Seleccion afiliado</label>
					<select name="afiliado" id="afiliado" required >
					    <option>Seleccione...</option>
					    <?php 
					    foreach ($afiliados as $key => $val) {
									echo '<option value="'.$val["idAfiliado"].'">'.$val["nombreComercial"]."-".$val["nombreComercial"].'</option>';
								}
					    ?>
					</select>
					
				</div>
				<?php } ?>
				<div class="field">
					<div class="ui two fields">
						<div class="field">
							<label>Categoria</label>
							<select name="categoria" id="categoria" required >
								<?php if(count($item)>0) echo '<option value="'.$item[0]["idCategoria"].'">'.$item[0]["categoria"].'</option>';?>
								<option>Seleccione...</option>
								<?php 
								foreach ($categorias as $key => $val) {
									echo '<option value="'.$val["idCategoria"].'">'.$val["categoria"].'</option>';
								}
								?>
							</select>
						</div>
						<div class="field required">
							<label>Subcategoria</label>
							<select name="subcategoria" id="subcategoria" required>
								<?php if(count($item)>0) echo '<option value="'.$item[0]["idSubcategoria"].'">'.$item[0]["subcategoria"].'</option>';?>
								<option value="">Seleccione...</option>
							</select>
						</div>
					</div>
				</div>
				<div class="field">
					<div class="ui two fields">
						<div class="field">
							<label>Codigo</label>
							<input type="text" name="codigo" id="codigo" placeholder="" maxlength="18" value="<?php if(count($item)>0) echo $item[0]["codigo"];?>">
						</div>
						<div class="field">
							<label>Unidad Medida</label>
							<select name="unidadMedida" id="unidadMedida">
							<?php 
								$um;
								if (count($item)>0) $um=$item[0]["idUnidadMedida"];
								foreach ($unidadesMedida as $key => $val) {
									if ($val["idUnidadMedida"]==$um) echo'<option selected value="'.$val["idUnidadMedida"].'">'.$val["codigo"]."-".$val["unidadMedida"].'</option>';
									else echo '<option value="'.$val["idUnidadMedida"].'">'.$val["codigo"]."-".$val["unidadMedida"].'</option>';
								}
								?>
							</select>
						</div>
					</div>
				</div>
				<div class="field">
					<label for="">Nombre</label>
					<input type="text" name="producto" id="producto" placeholder="Ejm: PIZZA AMERICANA FAMILIAR" required maxlength="48" value="<?php if(count($item)>0) echo $item[0]["titulo"];?>">
					<input type="hidden" name="idProducto" id="idProducto" value="<?php if(count($item)>0) echo $item[0]["idProducto"];?>">
				</div>
				<div class="field required">
					<label for="">Descripcion detallada</label>
					<textarea name="descripcion" id="descripcion" cols="30" rows="3" required maxlength="230"><?php if(count($item)>0) echo $item[0]["descripcion"];?></textarea>
				</div>
				<div class="field">
					<div class="ui two fields">
						<div class="field">
							<label>Marca</label>
							<input type="text" name="marca" id="marca" placeholder="" value="<?php if(count($item)>0) echo $item[0]["marca"];?>">
						</div>
						<div class="field">
							<label>Modelo</label>
							<input type="text" name="modelo" id="modelo" placeholder="" value="<?php if(count($item)>0) echo $item[0]["modelo"];?>">
						</div>
					</div>
				</div>
				<div class="field">
					<div class="ui two fields">
						<div class="field">
							<label for="">Imagen</label>
							<input type="file" value="<?php if(count($item)>0) echo $item[0]["img"];?>" name="image" id="image">
							<input type="hidden" name="nombreImagen" value="<?php if(count($item)>0) echo $item[0]["img"];?>">
						</div>
						<div class="field">
							<div id="viewImg" class="imgLiquidFill" style="width: 100px; height: 90px;overflow: hidden;">
							<?php if(count($item)>0) echo "<img src='".constant("PATH")."data/image/".$item[0]["img"]."'>";?>
							</div>
						</div>
					</div>
				</div>
				<div class="field">
					<div class="ui three fields">
						<div class="field">
							<label>Precio Venta</label>
							<input type="number" min="1" step="0.01" name="precioVenta" id="precioVenta" placeholder="0.00" required value="<?php if(count($item)>0) echo $item[0]["precioUnitario"];?>">
						</div>
						<div class="field">
							<label for="">Tiempo Preparado</label>
							<div class="ui right labeled input">
  								<input type="number" min="0" max="60" step="1"  name="tiempoPreparado" id="tiempoPreparado" placeholder="Ingrese el tiempo promedio" value="<?php if(count($item)>0) echo $item[0]["tiempoPreparado"];?>">
  								<div class="ui basic label">
    								Min
  								</div>
							</div>

							<!-- <input type="text" name="tiempoPreparado" id="tiempoPreparado" placeholder="20 min" required> -->
						</div>
						<div class="field">
							<label>Stock</label>
							<input type="text" name="stock" id="stock" placeholder="" value="<?php if(count($item)>0) echo $item[0]["stock"];?>" >
						</div>
					</div>
				</div>
				
				<div class="field">
					<input class="ui red button " type="submit" value="<?php if(count($item)>0) echo "Actualizar"; else echo "Registrar"; ?>" name="submit">
				</div>
			</form>
		</div>
    </div>
    <script type="text/javascript" src="public/js/admin.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
	
	<script>
        let rptaDis = $("#respuesta").is(":visible");
	    if(rptaDis == true){
	        setInterval(function(){
		        document.getElementById("respuesta").style.display = "none";
	        }, 4000);
	    }
	</script>
	<script>
	 	const selectCat = document.getElementById('categoria');
		selectCat.addEventListener('change', (event) => {
			let idCategoria = event.target.value;
			url = 'https://api.aqupe.com/v1/admin/getSubcategorias/'+idCategoria;
			fetch(url)
  			.then(response => {
    			if (response.ok) return response.text()
    			else throw new Error(response.status);
  			})
  			.then(res => {
				let dataRes = JSON.parse(res);
				let data = dataRes["data"];
				let select = document.getElementById("subcategoria");
				select.innerText = null
				data.forEach(val => {
					var opt = document.createElement('option');
    				opt.value = val["idSubcategoria"];
    				opt.innerHTML = val["subcategoria"];
    				select.appendChild(opt);
				});
  			})
  			.catch(err => {
    			console.error("ERROR: ", err.message)
  			});
		});
	</script>
	
	<script>
		$(document).ready(function() {
  $(".imgLiquidFill").imgLiquid();
});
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