<div class="ui sidebar inverted vertical menu sidebar-menu" id="sidebar">
			<div class="item">
				<div class="header">General</div>
				<div class="menu">
					<a class="item" href="index.php">
						<div>
							<i class="icon tachometer alternate"></i>
							Inicio
						</div>
					</a>
				</div>
			</div>
			<?php 
			if (isset($_SESSION['adminRol']) && $_SESSION['adminRol']=="1") {
			 ?>
			<div class="item">
				<div class="header">
					ADMINISTRACION
				</div>
				<div class="menu" >
					<a class="item" href="adm_generar_recibos.php">
						<div><i class="cogs icon"></i>Recibos</div>
					</a>
					<a class="item" href="adm_dashboard.php">
						<div><i class="cogs icon"></i>Dashboard</div>
					</a>
					<a class="item" href="adm_contacto.php">
						<div><i class="cogs icon"></i>Contacto</div>
					</a>
					<a class="item" href="adm_reclamo.php">
						<div><i class="cogs icon"></i>Reclamos</div>
					</a>
					<a class="item">
						<div><i class="cogs icon"></i>Settings</div>
					</a>
				</div>
			</div>
			<div class="item">
			    <div class="header">
				    <i class="calendar check icon"></i>Pedidos<i class="spinner loading icon"></i>
				    <div class="ui red left pointing label">1</div></i>
				</div>
				<div class="menu">
					<a class="item" href="adminConfirmaPago.php">
						<div><i class="cogs icon"></i>Por confirmar pago</div>
					</a>
					<a class="item" href="adminPedidos por notificar.php">
						<div><i class="cogs icon"></i>Por Notificar Afiliado/Repartidor</div>
					</a>
					
					<a class="item" hewf="adm_buscar_pedido.php">
						<div><i class="users icon"></i>Buscar pedido</div>
					</a>
				</div>
			</div>
			<div class="item">
			    <div class="header">
				    <i class="motorcycle icon"></i>Repartidor<i class="spinner loading icon"></i>
				    <div class="ui orange left pointing label">1</div></i>
				</div>
				<div class="menu">
					<a class="item" href="adm_solicitud_repartidor.php">
						<div><i class="tasks icon"></i>Solicitudes</div>
					</a>
					<a class="item" href="adm_repartidor.php">
						<div><i class="list ul icon"></i></i>Repartidores</div>
					</a>
					
					<a class="item" href="adm_asignar_repartidor.php">
						<div><i class="shipping fast icon"></i>Asignar pedido</div>
					</a>
				</div>
			</div>
			<div class="item">
			    <div class="header">
				    <i class="building icon"></i>Afiliado<i class="spinner loading icon"></i>
				    <div class="ui orange left pointing label">1</div></i>
				</div>
				<div class="menu">
					<a class="item" href="adminSolicitudes.php">
						<div><i class="tasks icon"></i>Solicitudes</div>
					</a>
					<a class="item" href="adminAfiliados.php">
						<div><i class="list ul icon"></i></i>Afiliados</div>
					</a>
					
					<a class="item" href="adm_notificar_pedidos.php">
						<div><i class="bell icon"></i>Notificar pedido</div>
					</a>
					<a class="item" href="adminPrincipales.php">
						<div><i class="bell icon"></i>Principales afliados Inicio</div>
					</a>
				</div>
			</div>
			<div class="item">
			    <div class="header">
				    <i class="cube icon"></i>Productos
				    <div class="ui green  label">. </div></i>
				</div>
			    
				<div class="menu">
					<a class="item" href="adminItems.php">
						<div><i class="th list icon"></i>Lista</div>
					</a>
					<a class="item" href="adminPrincipales.php">
        				<div>
        					<i class="th list icon"></i>
        					Mejor valorados
        				</div>
        			</a>
        			<a class="item" href="adminCategorias.php">
        				<div>
        					<i class="sitemap icon"></i>
        					Categorias
        				</div>
        			</a>
        			<a class="item" href="adminSubcategorias.php">
        				<div>
        					<i class="sitemap icon"></i>
        					Subcategorias
        				</div>
        			</a>
				</div>
			</div>
			<a class="item" href="adminPersonal2.php">
				<div>
					<i class="sticky note icon"></i>
					Solicitudes simplificadas
				</div>
			</a>
			<a class="item" href="adminPersonal3.php">
				<div>
					<i class="sticky note icon"></i>
					Solicitudes Taxistas
				</div>
			</a>
			<a class="item" href="adminPersonal.php">
				<div>
					<i class="sticky note icon"></i>
					Solicitudes de personal
				</div>
			</a>
			
			<a class="item" href="adminItem.php">
				<div>
					<i class="cart plus icon"></i>
					Agregar producto
				</div>
			</a>
			
			
			<a class="item" href="banners.php">
				<div>
					<i class="th list icon"></i>
					Banners de portada
				</div>
			</a>
			
			
			<?php 
				}
			 ?>
			 <?php 
			if (isset($_SESSION['adminRol']) && $_SESSION['adminRol']=="2") {
			 ?>
			<div class="item">
				<div class="header">
					AFILIADO
				</div>
			</div>
			<a class="item">
				<i class="calendar check icon"></i>Pedidos<i class="spinner loading icon"></i>
				<div class="ui green left pointing label">1</div></i>
			</a>
			<a href="afiliadoDatos.php" class="item">
				<div>
					<i class="building outline icon"></i>
					Mis datos
				</div>
			</a>
			<a class="item" href="afiliadoItem.php">
				<div>
					<i class="edit alternate icon"></i>
					Registro de productos
				</div>
			</a>
			<a class="item" href="afiliadoListaItem.php">
				<div>
					<i class="table icon"></i>
					Lista de productos
				</div>
			</a>
			<a class="item">
				<div>
					<i class="chart bar icon"></i>
					Mis Ventas
				</div>
			</a>
			<?php 
				}
			 ?>
			<!-- <div class="item">
				<div class="header">OTROS</div>
				<div class="menu">
					<a href="#" class="item">
						<div>
							<i class="icon envelope"></i>
							Messages
						</div>
					</a>

					<a href="#" class="item">
						<div>
							<i class="icon calendar alternate"></i>
							Calendar
						</div>
					</a>
				</div>
			</div>

			<div class="item">
				<form action="#">
					<div class="ui mini action input">
						<input type="text" placeholder="Search..." />
						<button class="ui mini icon button">
							<i class=" search icon"></i>
						</button>
					</div>
				</form>
			</div>
			<div class="ui segment inverted">
				<div class="ui tiny olive inverted progress">
					<div class="bar" style="width: 54%"></div>
					<div class="label">Monthly Bandwidth</div>
				</div>

				<div class="ui tiny teal inverted progress">
					<div class="bar" style="width:78%"></div>
					<div class="label">Disk Usage</div>
				</div>
			</div> -->
		</div>

		<!-- sidebar -->
		<!-- top nav -->

		<nav class="ui top fixed inverted menu">
			<div class="left menu">
				<a href="#" class="sidebar-menu-toggler item" data-target="#sidebar">
					<i class="sidebar icon"></i>
				</a>
				<a href="#" class="header item">
					Inicio - Panel de administracion
				</a>
			</div>

			<div class="right menu">
				<a href="#" class="item">
					<i class="bell icon"></i>
				</a>
				<div class="ui dropdown item">
					<i class="user cirlce icon"></i>
					<div class="menu">
						<a href="afiliadoDatos.php" class="item">
							<i class="info circle icon"></i> Profile</a
						>
						<a href="#" class="item">
							<i class="wrench icon"></i>
							Settings</a
						>
						<a href="logout.php" class="item">
							<i class="sign-out icon"></i>
							Cerrar Sesion
						</a>
					</div>
				</div>
			</div>
		</nav>