<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION)) session_start();

if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]==false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesión");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "2"){
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
/*$curl = new newCurl();
$resCurl = $curl->curl('PUT','http://localhost/aqupeApi/v1/api/admin/putItem',array(
    'token: eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2MzY2ODQzNjEsImF1ZCI6ImZmODZlNDk1OGZmMWI5Zjg4NzkxM2I5MDkyNTk1NTcyYzMxZDQ0ZjgiLCJkYXRhIjp7ImlkVXN1YXJpbyI6MSwidXN1YXJpbyI6Im1hckBnbWFpbC5jb20iLCJpZEFmaWxpYWRvIjoxLCJhZmlsaWFkbyI6IjMyMTY1NDQ1NjgiLCJzZXJ2ZXIiOiJsb2NhbGhvc3QifX0.CAswqA-11uGz7HI2hciOHZ2UrfL7vjVz34j_XhRsIP4',
    'server: localhost'
  ),array());
*/
	$categorias;
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getCategorias"),true);
	if($resCategorias["error"] == false){
		$categorias = $resCategorias["data"];
	}

	$unidadesMedida;
	$resUM = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getUnidadesMedidas"),true);
	if($resUM["error"] == false){
		$unidadesMedida = $resUM["data"];
	}

	if(isset($_POST["submit"])){
		$idProveedor = 		$_SESSION["adminData"][0]["idProveedor"];
		$afiliado = 		$_SESSION["adminData"][0]["nombreComercial"];
		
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
		
		
		$nombre_archivo = substr($titulo,0,25).'-'.substr($afiliado,0,25).'-'.rand(10000,99999).'.';
        $path = $_SERVER["DOCUMENT_ROOT"]."/data/image/";
		if ($_POST["submit"] == "Registrar") {
		    /*if ($_FILES['image']['name'] == "") return header("location: adminItem.php?res=Es necesario cargar una imagen");
	        //$nombreImagen = 'aqupe-'.$titulo.'-'.rand(5,6);
	        $resImage = loadImage($_FILES['image'],$path,$nombre_archivo);
            if($resImage["error"] === true) return header("location: adminItem.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
            */
            
        
		    if ($_FILES['image']['name'] == "" || $_FILES['image']['size']>1048576) return header("location: afiliadoItem.php?res=Es necesario cargar una imagen");
		    else{
		        //$resImage = loadImage($_FILES['image'],$path,$nombre_archivo);
		        $resImage = loadImage($_FILES['image'],$path,$nombre_archivo);//,$_FILES["image"]["tmp_name"]
		        if (isset($resImage["error"]) && $resImage["error"]) return header("location: afiliadoItem.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
		        else{
		            //$nombre_archivo = 
		            $header = array('Content-Type: application/x-www-form-urlencoded');
		            $body = array("titulo"=> $titulo,"codigo"=>$codigo,"descripcion"=>$descripcion,"modelo"=>$modelo,"marca"=>$marca,"img"=>$resImage["message"],"precioUnitario"=>$precioUnitario,"stock"=>$stock,"idUnidadMedida"=>$idUnidadMedida,"idProveedor"=>$idProveedor,"idCategoria"=>$idCategoria,"idSubcategoria"=>$idSubcategoria,"tiempoPreparado"=>$tiempoPreparado);
        			$curl = new newCurl();
        			$response=$curl->curlPost(constant("PATHAPI").'v1/admin/setItemW/'.$token,$header,$body);
        			//print_r($body);
        			if(!$response["error"]){
                        $_SESSION["adminToken"] = $response["token"];
                        return header("location: afiliadoItem.php?res=Producto añadido");
                    }else{
                        if($response["token"] == "") return header("location: logout.php?res=Error en la autenticacion");
                        else{
                            $_SESSION["adminToken"] = $response["token"];
                            header("location: afiliadoItem.php?res=Error al guardar producto, intentelo nuevamente");
                        }
                    }
		        } 
			    
			    
		        /*
                if($resImage["error"]) return header("location: afiliadoItem.php?res=No se pudo cargar la imagen. ".$resImage["message"]);*/
		    }
		    //var_dump($_FILES['image']);
            //else{ $_FILES['image']['name'];}
		    //else var_dump($_FILES['image']);
			
			
			
		}elseif ($_POST["submit"] == "Actualizar") {
			$idProducto = 	$_REQUEST["idProducto"];
			$nombreImagen = 		$_REQUEST["nombreImagen"];
			$header = array('Content-Type: application/x-www-form-urlencoded');
			
			if ($_FILES['image']['name'] != ""){
			    $resImage = loadImage($_FILES['image'],$path,$nombreImagen);
			    if (!$resImage["error"]) $nombreImagen = $resImage["message"];
			    elseif ($resImage["error"]) return header("location: afiliadoItem.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
			    
			}
            
			$body = array("titulo"=> $titulo,"codigo"=>$codigo,"descripcion"=>$descripcion,"modelo"=>$modelo,"marca"=>$marca,"img"=>$nombreImagen,"precioUnitario"=>$precioUnitario,"stock"=>$stock,"idUnidadMedida"=>$idUnidadMedida,"idProveedor"=>$idProveedor,"idCategoria"=>$idCategoria,"idSubcategoria"=>$idSubcategoria,"tiempoPreparado"=>$tiempoPreparado,"idProducto"=>$idProducto);
			$curl = new newCurl();
			$res=$curl->curlPut(constant("PATHAPI").'v1/admin/updateItem/'.$token,$header,$body);
			//print_r ($res);
			if($res["error"] === false){
				$_SESSION["adminToken"] = $res["token"];
				header("location: afiliadoListaItem.php?res=Producto actualizado");
			}else{
			    if(isset($response["token"]) && $response["token"] =="") header("location: logout.php?res=Error en la autenticacion&return=afiliadoItem.php");
	            else{
					$_SESSION["adminToken"] = $res["token"];
					header("location: afiliadoListaItem.php?res=No se pudo actualizar el producto");
				}
				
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

	//print_r($_SESSION["adminData"]);
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Añadir</title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">'
	<style>
	/*.pusher{margin-left: 210px !important; padding-top:20px !important; background-color: #ebebeb !important;}*/
		.contentForm{width: 100%;  border-radius: 0.4rem; margin: 0 auto !important; padding: 1rem;}
			#formItem{ padding: 1rem;background-color: #fff; margin: 1rem; border-radius: 0.5rem; max-width: 60rem !important;}
			.accesoRapido{padding: 1rem;}
		
	</style>
</head>
<body>
	<?php
		include_once("header.php");
	?>
	
	<div class="pusher">
	<?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
		<div class="accesoRapido">
			<a href="afiliadoListaItem.php" class="ui blue button">Lista de Productos</a>
			
		</div>
		<div class="contentForm  ui stackable centered one column grid">
			
			<form id="formItem" class="column ui form" action="afiliadoItem.php" method="POST" enctype="multipart/form-data">
				<h3>Formulario de registro Producto/Item</h3>
				<?php //echo $resCurl. "<br><br>"; 
				//print_r($item); 
				echo "token:".$_SESSION["adminToken"];
				?>
				<div class="field">
					<div class="ui two fields">
						<div class="field required">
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
							<?php //if(count($item)>0) echo '<option value="'.$item[0]["idUnidadMedida"].'">'.$item[0]["codigo"]."-".$item[0]["unidadMedida"].'</option>';?>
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
				<div class="field required">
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
						<div class="field required">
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
						<div class="field required">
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
		document.getElementById("image").onchange = function(e) {
  // Creamos el objeto de la clase FileReader
  			let reader = new FileReader();

  // Leemos el archivo subido y se lo pasamos a nuestro fileReader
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
		$(document).ready(function() {
  $(".imgLiquidFill").imgLiquid();
});
	</script>
</body>
</html>