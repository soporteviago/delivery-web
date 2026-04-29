<?php
//error_reporting('E_ALL');
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]==false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesión");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "2"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}

$dataAfiliado = $_SESSION["adminData"];
$idAfiliado = $dataAfiliado[0]["idProveedor"];
$items;
$response = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getItemsByAfiliado/".$idAfiliado.'/'.$_SESSION["adminToken"]),true);

	/*if($resCategorias["error"] == false){
		$items = $resCategorias["data"];
    }*/
$items  = array();
	if (!$response["error"]) {
		$items = $response["data"];
		$_SESSION["adminToken"] = $response["token"];
	}else{
		if($response["token"] =="") header("location: logout.php?res=Error en la autenticacion&return=afiliadoItem.php");
		else $_SESSION["adminToken"] = $response["token"]; 
	}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Lista</title>
	<script src="<?php echo constant("PATH");?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">'
	<style>


	/*.pusher{margin-left: 210px !important; padding-top:20px !important; background-color: #ebebeb !important;}*/
		#tbProductos {font-size: .9rem !important;}
		#tbProductos td{padding: 0.3rem !important;}
		.contentLista{background-color: #fff; border: .4rem; padding: 0.5rem; margin: 1rem 1rem; }
		.accesoRapido{padding: 1rem;}
	</style>
</head>
<body>
	<?php
		include_once("header.php");
	?>
	<div class="pusher">
		<?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
		<div class="contentLista">
			<div class="accesoRapido">
			    <?php echo 'token:'. $_SESSION["adminToken"];
			    //print_r($_SESSION);
			    ?>
			    
				<a href="afiliadoItem.php" class="ui blue button">Registrar producto</a>
			</div>
			<div>
				<table id="tbProductos" class="ui striped table">
					<thead>
					<tr>
						<th>Codigo</th>
						<th>U.M.</th>
						<th>Nombre</th>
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
								
								echo '<tr id='.$row["idProducto"].' ><td>'.$row["codigo"].'</td><td>'.$row["codigoUM"].'</td><td>'.$row["titulo"].'</td><td>'.$row["descripcion"].'</td><td>'.$row["categoria"]."/<br>".$row["subcategoria"].'</td><td>'.$row["marca"].'</td><td>'.$row["modelo"].'</td><td>'.number_format($row["precioUnitario"],2).'</td><td>'.$row["stock"].'</td><td>'.$row["tiempoPreparado"].'</td><td><a><i class="blue image icon"></i></a></td><td><a href="afiliadoItem.php?id='.$row["idProducto"].'&data='."".'"><i class="green edit icon"></i></a></td><td><a class="eliminarItem" href="#eliminar"><i class="red archive icon"></i></a></td></tr>';
							}
						?>
					</tbody>
				</table>
			</div>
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
</body>
</html>