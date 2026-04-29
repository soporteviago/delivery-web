<?php
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]==false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesión");
}
$dataAfiliado = $_SESSION["adminData"];
$direccion = $dataAfiliado[0]["direccion"][0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Mis datos</title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">'
	<style>
	.hidden{display: none;}
	p{padding: 0.4rem;}


	
	.headerAfiliado{width: 100%;margin-top: 20px !important;}
		.afiliado{width: 100%; background-color: #fff; display: flex; flex-flow:row wrap; justify-content: center;margin-bottom: 1rem !important; overflow: hidden; padding-bottom: 1rem;position: relative; /*background-image: url("./data/image/noticia-pizzeria.png");*/}
			.afiliado>div{width: 100%; display: flex; justify-content: center; margin: 1rem;}
			.afiliado .edit{display: none; position: absolute; width: 100%; height: 100%; background-color: #000; opacity: 0.7; z-index: 5; margin: 0 !important;}
			.afiliado:hover .edit{display: block;}
			.logoAfiliado{z-index: 10; width: 14rem !important; height: 14rem !important; border-radius: 50% !important; overflow: hidden;border:solid 1px #b1b1b1}
		.datosAfiliado{z-index: 10;padding-top:3rem !important; border-radius: 0.5rem !important;background-color: rgba(200, 200, 200, 0.7) !important;}
	.dataAfiliado{margin: 0 auto !important; width: 100%;}
		.contenedorForm{width: 35rem !important; border: solid 1px #d8d8d8; padding: 0.4rem; background-color: #fff;border-radius: 0.3rem; margin: 0.3rem;padding: 0.5rem;}
			.contenedorForm .row{padding: 0px !important;}

	
	@media (max-width: 768px) {
		.dataAfiliado{padding: 1rem !important;}
			.contenedorForm{width: 100%;}
	}
	</style>
</head>
<body>
	<?php
		include_once("header.php");
	?>
	<div class="pusher">
		<div class="headerAfiliado">
			<div class="afiliado imgLiquidFill">
				<div class="edit"></div>
				<img class="" style="position:absolute; width: 100%; height: auto; margin: 0 auto" src="<?php echo constant("PATH"). "data/image/afiliados/".($dataAfiliado[0]["fondo"]);?>" alt="">
				<div class="logoAfiliado imgLiquidFill">
					<img class="image" src="<?php echo constant("PATH"). "data/image/afiliados/".($dataAfiliado[0]["img"]);?>" alt="">
				</div>
				<div class="ui grid datosAfiliado">
					<div class="row">
						<br><br><br>
						<center><h3><?php echo ($dataAfiliado[0]["nombreComercial"]);?></h3></center>
						<br><br>
					</div>
					<!-- <div class="row">
						<h4><i class="map calendar alternate outline icon"></i>Horario de atencion:  <?php echo ($dataAfiliado[0]["horarioApertura"]);?> - <?php echo ($dataAfiliado[0]["horarioApertura"]);?></h4>
					</div>
					<div class="row">
						<h4><i class="map marker alternate icon"></i>Direccion: Av Lima 6448 Jose Luis Bustamante y rivero</h4>
					</div> -->
				</div>
			</div>
		</div>
		
		<div class="dataAfiliado ui stackable centered two column grid" >
			<div class="contenedorForm column">
				<form id="formData" action="" class="ui form " style="margin: 0px !important;">
					<h3 class="ui dividing header">Mis datos</h3>
					<div class="field">
							<label for="usuario">Razon social</label>
							
							<input class="" type="text" name="razonSocial" id="razonSocial" placeholder="Razon social" autofocus required value="<?php echo ($dataAfiliado[0]["razonSocial"]);?>" readonly>
					</div>
					
					<div class="field">
							<label for="usuario">Numero documento</label>
							<input class="input" type="text" name="numeroDocumento" id="numeroDocumento" placeholder="Numero de documento" readonly value="<?php echo ($dataAfiliado[0]["ruc"]);?>">
					</div>
					<div class=" field">
						<label for="usuario">Categoria</label>
						<select name="categoria" id="categoria">
							<?php echo '<option value="'.($dataAfiliado[0]["categoria"]).'"></option>';?>
							<option value="">Cat 2</option>
						</select>
					</div>
					<div class="field">
						<div class="ui two fields">
							<div class="field">
								<label for="usuario">Horario de Apertura</label>
								<input class="text" type="text" name="apertura" id="apertura" required value="<?php echo ($dataAfiliado[0]["horarioApertura"]);?>">
							</div>
							<div class="field">
								<label for="usuario">Horario de Cierre</label>
								<input class="text" type="text" name="cierre" id="cierre" required value="<?php echo ($dataAfiliado[0]["horarioCierre"]);?>">
							</div>
						</div>
					</div>
					<div class=" field">
						<label for="usuario">Banco</label>
						<select name="categoria" id="categoria">
							<?php echo '<option value="'.($dataAfiliado[0]["banco"]).'">'.($dataAfiliado[0]["banco"]).'</option>';?>
							<option value="Interbank">Interbank</option>
							<option value="Scotiabank">Scotiabank</option>
							<option value="BBVA">BBVA</option>
							<option value="BCP">BCP</option>
						</select>
					</div>
					<div class=" field">
						<label for="usuario">Numero de cuenta</label>
						<input type="text" name="numeroCuenta" id="numeroCuenta" value="<?php echo ($dataAfiliado[0]["numeroCuenta"]);?>">
					</div>
					<div class="field">					
						<button class="ui green button btnEditar"><i class="icon edit "></i>Editar</button>
						<input type="submit" value="Actualizar información" name="actualizar">
					</div>
				</form>
			</div>
			<div class="contenedorForm column">
				<form action="" id="formDireccion" class="ui form">
					<h3 class="ui dividing header">Actualizar direccion</h3>
					<div class="field">
						<label>Name</label>
						<div class="three fields">
							<div class="field">
								<select name="departamento" id="departamento">
									<option value="04">04-Arequipa</option>
								</select>
								<!-- <input type="text" name="shipping[first-name]" placeholder="First Name"> -->
							</div>
							<div class="field">
								<select name="provincia" id="provincia" required>
									<option value="01">01-Arequipa</option>
								</select>
							</div>
							<div class="field">
							    
								<select name="distrito" id="distrito" required>
								    <?php 
								        $distritos = array("<option value='01'>01 Arequipa</option>",
								            "<option value='02'>02 Alto Selva Alegre</option>",
								            "<option value='03'>03 Cayma</option>",
        									"<option value='04'>04 Cerro Colorado</option>",
        									"<option value='07'>07 Jacobo Hunter</option>",
        									"<option value='09'>09 Mariano Melgar</option>",
        									"<option value='10'>10 Miraflores</option>",
        									"<option value='12'>12 Paucarpata</option>",
        									"<option value='17'>17 Sachaca</option>",
        									"<option value='22'>22 Socabaya</option>",
        									"<option value='23'>23 Tiabaya</option>",
        									"<option value='26'>26 Yanahuara</option>",
        									"<option value='29'>29 José Luis Bustamante Y Rivero</option>"
								            );
								        for ($i=0;$i<count($distritos);$i++){
								            $distrito = substr($direccion['ubigeo'], -2);
								            $buscar = "value='".$distrito."']";
								            if(strpos($distritos[$i], $buscar) != false){
								                
								            }
								            
								        }
								    
								    ?>
									<option value='01'>01 Arequipa</option>
									<option value='02'>02 Alto Selva Alegre</option>
									<option value='03'>03 Cayma</option>
									<option value='04'>04 Cerro Colorado</option>
									<option value='07'>07 Jacobo Hunter</option>
									<option value='09'>09 Mariano Melgar</option>
									<option value='10'>10 Miraflores</option>
									<option value='12'>12 Paucarpata</option>
									<option value='17'>17 Sachaca</option>
									<option value='22'>22 Socabaya</option>
									<option value='23'>23 Tiabaya</option>
									<option value='26'>26 Yanahuara</option>
									<option value='29'>29 José Luis Bustamante Y Rivero</option>
    
								</select>
							</div>
						</div>
					</div>
					<div class="field">
						<label>Direccion</label>
						<input type="text" name="direccion" id="direccion" required value="<?php echo $direccion['direccion']; ?>">
					</div>
					<div class="field">
						<label>Referencia</label>
						<input type="text" name="referencia" id="referencia" required value="<?php echo $direccion['referencia']; ?>">
					</div>
					<div class="field">
					    <?php if ($direccion['coordenadas'] == '' ||$direccion['coordenadas'] == null){ ?>
						<label>Ubicación</label>
						<i>Haga click sobre su direccion</i>
						<div class="map" id="map" style="width: 100%; height: 250px;">
						</div>
						<input type="hidden" name="latbox" id="latbox" required>
						<input type="hidden" name="lngbox" id="lngbox">
						<?php }else{ ?>
						    <div class="map" style="width: 100%; height: 250px;">
                                <!--<iframe src="maps.google.com/?q=-16.7857,-071.5191" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>-->
						</div>
						
						<?php } ?>
						<div class="map" style="width: 100%; height: 250px;">
                                -------------------------------------------------------------------						    
						    <iframe scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=100%25&amp;height=300&amp;hl=es&amp;q=-16.413878,-071.5566+(Mi%20nombre%20de%20egocios)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" width="100%" height="300" frameborder="0"></iframe>
                                -------------------------------------------------------------------
                               <!-- <iframe src="https://maps.google.com/?q=-16.413878,-071.5566" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>-->
						</div>
						<!-- <div class="copia" id="copia">
							<img id="copiaImg" src="" alt="" style="width: 100%;">
							maps.google.com/?q=-16.7857,-071.5191
						</div> -->
					</div>
					<div class="field">
						<?php
						//var_dump ($direccion);
						if($dataAfiliado[0]["idDireccion"] == "" || $dataAfiliado[0]["banco"] ==null){
							echo '<input class="ui red button " type="submit" name="guardarDir" id="guardarDir" value="Registrar direccion">';
						}else echo '<input type="submit" name="guardarDir" id="guardarDir" value="Actualizar direccion">';
						?>
						<!-- <input type="submit" name="guardarDir" id="guardarDir" name="Guardar direccion"> -->
						
					</div>
				</form>
				<!-- <button id="btnSave">guardar img</button> -->
			</div>
		</div>
		
	</div>

	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
	<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8"></script>
	<script type="text/javascript" src="public/js/admin.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/html2canvas.min.js"></script>
	<script>
		$('.afiliado .edit')
			.popup({
				title    : 'Editar',
				content  : 'Doble click para cambiar imagen'
  			})
		;
	</script>
	
	<script>
		var marker;
		var latlng = new google.maps.LatLng(-16.409466224575237, -71.5376489258259);
		var map = new google.maps.Map(document.getElementById('map'), {
		 	center: latlng,
		 	zoom: 15,
		 	mapTypeId: google.maps.MapTypeId.ROADMAP
		});
		google.maps.event.addListener(map, 'click', function(event) {
   			placeMarker(event.latLng);
		});
		function placeMarker(location) {
			if ( marker ) {
    			marker.setPosition(location);
  			} else {
				marker = new google.maps.Marker({
					position: location, 
					map: map
				});
			}
			document.getElementById("latbox").value = location.lat();
		 	document.getElementById("lngbox").value = location.lng();
		}
	</script>
	
	<script>
	$("#btnSave").click(function() {
		html2canvas(document.querySelector("#map")).then(canvas => {
			var img=canvas.toDataURL("image/png");
			$("#copiaImg").attr("src",img);

		});
	});
	</script>
</body>
</html>