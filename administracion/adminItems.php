<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || !$_SESSION["adminState"] ||  $_SESSION["adminState"]===null){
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




    $items  = array();
    $response = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/items/".$_SESSION["adminToken"]),true);
	if (!$response["error"]) {
		$items = $response["data"];
		//$_SESSION["adminToken"] = $response["token"];
	}else{
		if($response["token"] =="") header("location: logout.php?res=Error en la autenticacion&return=afiliadoItem.php");
		//else $_SESSION["adminToken"] = $response["token"]; 
	}
	
    
    $afiliados;
	$res = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getAfiliadosMin/".$_SESSION["adminToken"]),true);
	if($res["error"] == false){
		$afiliados = $res["data"];
    }

    /*$item = array();
	if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
		
		$resItem = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getItem/".$_GET["id"]),true);
		if($resItem["error"] == false){
			$item = $resItem["data"];
		}//else  print_r($resItem);
	}*/
    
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
        
        #tbProductos {font-size: .9rem !important;}
		#tbProductos td{padding: 0.3rem !important;}
        
        
    </style>
</head>
<body>
    <?php
		include_once("header.php");
	?>
	<div class="pusher">
    <?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
        <br><br>
        
        <div class="contentForm  ui stackable centered one column grid">
            <div class="column">
					<label for="">Filtrar por afiliado</label>
					<select name="afiliado" id="afiliado" required onchange="afiliado(this)">
					    <option>Seleccione...</option>
					    <?php 
					    foreach ($afiliados as $key => $val) {
							echo '<option value="aff-'.$val["idAfiliado"].'">'.$val["nombreComercial"].'</option>';
						}
					        
					    ?>
					</select>
					<script>
					function afiliado(obj){
					    let className = obj.value;
					    //alert('.'+className);
					    $('.tr').hide();
					    $('.'+className).show();
					    //document.querySelector("."+className).css.display = block;
					    
					}
					</script>
			</div>
            <div class="column">
                <table id="tbProductos" class="ui striped table">
					<thead>
					<tr>
					    <th>Afiliado</th>
						<th>Codigo</th>
						<th>Nombre producto</th>
						<th>Descripcion</th>
						<th>Categoria/<br>Subcategoria</th>
						<th>Marca</th>
						<th>Modelo</th>
						<th>Precio Venta</th>
						<th>Stock</th>
						<th>Tiempo Prepa.</th>
						<th></th>
						<th></th>
						<th></th>
					</tr>
					</thead>
					<tbody>
						
						<?php
						//print_r($list);
							foreach ($items as $key => $row) {
								if (strlen($row["descripcion"])>=25) {
									$row["descripcion"] = substr($row["descripcion"],0,30)."...";
								}
								
								echo '<tr id='.$row["idProducto"].' class="tr aff-'.$row["idProveedor"].'"><td><b>'.$row["nombreComercial"].'</b></td><td>'.$row["codigo"].'</td><td>'.$row["titulo"].'</td><td>'.$row["descripcion"].'</td><td>'.$row["categoria"]."/<br>".$row["subcategoria"].'</td><td>'.$row["marca"].'</td><td>'.$row["modelo"].'</td><td>'.number_format($row["precioUnitario"],2).'</td><td>'.$row["stock"].'</td><td>'.$row["tiempoPreparado"].'</td><td><a><i class="blue image icon"></i></a></td><td><a href="adminItem.php?id='.$row["idProducto"].'&afiliado='.$row["idProveedor"].'&data='."".'"><i class="green edit icon"></i></a></td><td><a class="eliminarItem" href="#eliminar"><i class="red archive icon"></i></a></td></tr>';
							}
						?>
					</tbody>
				</table>    
            </div>
		
		</div>
    </div>
    <script type="text/javascript" src="public/js/admin.js"></script>
	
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
		setTimeout(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>