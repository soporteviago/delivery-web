<!DOCTYPE html>
<html>
<head>
	<?php 
	include_once("head.php");
	echo head("Registro de nuevo usuario");
		?>
	<link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">
</head>
<body>
	<header>
		<?php include_once("header.php"); ?>
	</header>
	<content>
		<div class="categories">
			<div class="ui grid pointing secondary menu centered">
				<a class="eight wide item aTitle "  data-tab="first">INICIAR SESION</a>
				<a class="eight wide item aTitle active" data-tab="second">REGISTRARSE</a>
			</div>
			<div class="ui tab segment" data-tab="first">
				<form class="ui form">
					<div class="required field">
						<label>Correo o Celular</label>
						<input type="text" placeholder="Correo o numero celular">
					</div>
					<div class="required field">
						<label>Contraseña</label>
						<input type="text" placeholder="">
					</div>
					<div class="ui grid centered field">
						<button class="ui red button">Iniciar sesion</button>	

					</div>
				</form>
			</div>
			<div class="ui tab segment active" data-tab="second">
				<form class="ui form">
					<div class="required field">
						<label>Nombres</label>
						<input type="text" placeholder="Nombre Completo">
					</div>
					<div class="required field">
						<label>Apellidos</label>
						<input type="text" placeholder="Apellidos Completo">
					</div>
					<div class="required field">
						<label>Tipo Documento</label>
						<div class="ui selection dropdown field">
							<input type="hidden" name="gender">
							<i class="dropdown icon"></i>
							<div class="default text">Tipo</div>
							<div class="menu">
								<div class="item" data-value="1">DNI</div>
								<div class="item" data-value="0">Carnet Extranjeria</div>
							</div>
						</div>
					</div>
					<div class="required field">
						<label>Numero Documento</label>
						<input type="text" placeholder="Numero documento">
					</div>
					<div class="required field">
						<label>Contraseña</label>
						<input type="text" placeholder="Contraseña">
					</div>
					<div class="required field">
						<label>Repita Contraseña</label>
						<input type="text" placeholder="Repita contraseña">
					</div>
					
					<div class="ui grid centered field">
						<div class="inline field">	
							<div class="ui toggle checkbox">
								<input type="checkbox" tabindex="0" class="hidden">
								<label>Acepto los <a href="#terminos">Terminos</a> y <a href="#condiciones">Condiciones</a></label>
							</div>
						</div>
						<br>
						<button class="ui red button">Registrarse</button>	

					</div>
				</form>
			</div>
		</div>
	</content>
	<footer>
		
	</footer>
	<script type="text/javascript">
		function menu () {
			$('.ui.labeled.icon.sidebar')
			.sidebar('toggle');
			
		}
	</script>
	<script type="text/javascript">
		$('.ui .dropdown')
		.dropdown()
;
$('.ui.checkbox')
  .checkbox()
;
	</script>
	<script type="text/javascript">
		$('.menu .item')
  .tab()
;
	</script>
</body>
</html>