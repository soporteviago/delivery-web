<?php 
	

 ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pedidos por atender</title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="./public/css/style.css">
	<style type="text/css">

		.detallePedido{display: flex; flex-flow: row nowrap;}
	</style>


</head>
<body>
	<?php
		include_once("header.php");
	 ?>
	<div class="pusher">

		<div class="main-content">
			<div class="ui top attached tabular menu">
				<a class="item " data-tab="first">EN ESPERA</a>
				<a class="item" data-tab="second">PROCESADAS</a>
				<a class="item " data-tab="third">CANCELADAS</a>
			</div>
			<div class="ui bottom attached tab segment active" data-tab="first">
				 <div>
				 	<table class="ui celled table">
					  <thead>
					    <tr>
					      <th><b># PEDIDOS</b></th>
					      <th>Detalle</th>
					      <th>Fecha Hora</th>
					      <th>Tiempo Transcurrido</th>
					      <th>Observaciones</th>
					      <th>Monto</th>
					      <th>Estado</th>
					    </tr>
					  </thead>
					  <tbody>
					    <tr>
					      <td>652345</td>
					      <td>
					      	<div class="detallePedido">
					      		<div class="cantidad">
					      			2
					      		</div>
					      		<div class="descripcion">
					      			Torta granda selva negra
					      		</div>
					      		<div class="estado">
					      			<div class="ui  toggle checkbox">
  											<input type="checkbox" name="public">
  											<label></label>
										</div>
					      		</div>
					      	</div>
					      	<div class="detallePedido">
					      		<div class="cantidad">
					      			5
					      		</div>
					      		<div class="descripcion">
					      			Porcion de Torta de cafe
					      		</div>
					      		<div class="estado">
					      			<div class="ui toggle checkbox">
  											<input type="checkbox" name="public">
  											<label>Subscribe to weekly newsletter</label>
										</div>
					      		</div>
					      	</div>
					      </td>
					      <td class="negative">None</td>
					    </tr>
					    <tr class="positive">
					      <td>Jimmy</td>
					      <td><i class="icon checkmark"></i> Approved</td>
					      <td>None</td>
					    </tr>
					    <tr>
					      <td>Jamie</td>
					      <td>Unknown</td>
					      <td class="positive"><i class="icon close"></i> Requires call</td>
					    </tr>
					    <tr class="negative">
					      <td>Jill</td>
					      <td>Unknown</td>
					      <td>None</td>
					    </tr>
					  </tbody>
					</table>
				 </div>
			</div>
			<div class="ui bottom attached tab segment" data-tab="second">
				 <div class="filtroFecha">
				 	
				 </div>
			</div>
			<div class="ui bottom attached tab segment" data-tab="third">
				 <div class="filtroFecha">
				 	
				 </div>
			</div>
		</div>
	</div>
</body>
</html>