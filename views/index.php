<?php
$resCategorias = json_decode(file_get_contents("http://localhost/aqupeApi/v1/api/public/categorias"),true);
$categorias = "";
if($resCategorias["error"] == false){
	$categorias = $resCategorias["data"];
}
print_r($categorias);
?>
<!DOCTYPE html>
<html>
<head>

	<?php 
	include_once("head.php");
	echo head();

	 ?>
	<!-- <meta charset="utf-8">
	<meta name="viewport" content="width=device-width">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Inicio - AQUPE</title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="../public/js/all.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="../public/css/all.css"> -->


	<link rel="stylesheet" type="text/css" href="../public/css/styleWow.css" />

</head>
<body>
	<header>
		<?php
		include_once("header.php");
	?>	
	</header>
	


	<!-- <header>
		<div class="headerTop">
			<div class="ui menu">
				<ul class="ulH">
					<li><a href="#"><b>Telefono</b> 987865432</a></li>
				</ul>
				<div class="right menu">
					<ul class="ulH">
						<li><a href="#./proveedores/login/">Proveedores</a></li>
						<li><a href="#./ayuda">Ayuda</a></li>
						<li><a href="#facebook.com/aqupe"><i class="facebook square icon"></i></a></li>
						<li><a href="#facebook.com/aqupe"><i class="whatsapp square icon"></i></a></li>
					</ul>
				</div>
			</div>
		</div>
		<div class="menuPri">
			<div class="logo">
				<a class="aqupe" href="#"><img src="../public/img/icon aqupe.png"></a>
			</div>
			<div class="menuCategories">
				<div id="sidebar" class="ui top attached demo menu borderNone">
					<a class="item " style="position: static" onclick="menu();"><i class="large sidebar icon "></i></a>
				</div>
<div id="menuSidebar" class="ui left demo vertical sidebar labeled icon menu item">
	<div class="ui top attached demo menu borderNone">
					<a class="item " onclick="menu();"><i class="large sidebar icon "></i></a>
				</div>
  <a class="item">
    <i class="home icon"></i>
    Home
  </a>
  <a class="item">
    <i class="block layout icon"></i>
    Topics
  </a>
  <a class="item">
    <i class="smile icon"></i>
    Friends
  </a>
</div>
			</div>
			<div class="search">
				<div class="ui search">
					<div class="ui fluid icon input">
						<input class="" type="text" placeholder="Buscar...">
						<i class="bordered inverted green search icon"></i>
					</div>
					<div class="results"></div>
				</div>
			</div>
			<div class="icons">
				<a href="">
						<i class="circular bordered inverted large red opencart icon iconActive"></i>
						<label>Carrito</label>
				</a>
				<a href="">
						<i class="circular bordered inverted large red user icon"></i>
						<label>Usuario</label>
				</a>
			</div>
		</div>
	</header> -->
	<content>
		<div class="slider">
			<div id="wowslider-container1">
				<div class="ws_images">
					<ul>
						<li><a href="aasdd.com"><img src="../public/img/banner comida rapida.jpg" alt="20170131_075622" title="20170131_075622" id="wows1_0"/></a></li>
						<li><a href="asaf.asd"><img src="../public/img/food-or-culinary-ads-banner-template-illustration-with-realistic-burger-chilli-plate-and-cover-food-vector.jpg" alt="20170201_145828" title="20170201_145828" id="wows1_1"/></a></li>
					</ul>
				</div>
				<div class="ws_bullets">
					<div>
						<a href="#" title="banner comida rapidas"><span><img src="data1/tooltips/banner comida rapida.jpg" alt="20170131_075622"/>1</span></a>
						<a href="#" title="20170201_145828"><span><img src="data1/tooltips/20170201_145828.jpg" alt="20170201_145828"/>2</span></a>
					</div>
				</div>
				<div class="ws_shadow"></div>
			</div>
		</div>
		<!-- <div class="benefits">
			<div>
				<i class="huge cc visa icon"></i>
			</div>
			<div>
				<i class="huge cc mastercard icon"></i>
			</div>
			<div>
				<i class="huge cc handshake outline  icon"></i>
			</div>
			<div>
				<i class="huge cc home icon"></i>
			</div>
				
		</div> -->
		<div class="categories">
		<?php
		foreach ($categorias as $val) {
			echo '<div class="categorie">';
				echo '<div class="titleCat"><div class="aTitle tLeft"><h3>'.$val["categoria"].'</h3></div><div class="aTitle tRight"><a href="#categorie"><h3>Ver todo</h3></a></div></div>';
				echo '<div class="catList">';
			$proveedores = $val["proveedores"];
			foreach ($proveedores as $proveedor) {
					echo '<div class="subCat"><a href=""><div class="subCatImage"><img src="../data/image/sabrosa-pizza-pepperoni-champinones-aceitunas_79782-1976.jpg"></div>
						<div class="subCatTitle">'.$proveedor["nombreComercial"].'</div></a></div>';
			}
				echo "</div>";
			echo "</div>";
			}
			//print_r ($categorias);
		?>
			<div class="categorie">
				<div class="titleCat">
					<div class="aTitle tLeft">
						<h3>COMIDAS</h3>
					</div>
					<div class="aTitle tRight">
						<a href="#categorie"><h3>Ver todo</h3></a>	
					</div>
				</div>
				<div class="catList">
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/sabrosa-pizza-pepperoni-champinones-aceitunas_79782-1976.jpg"></div>
							<div class="subCatTitle">PIZZA AMERICANA CON DOBLE QUESO PRESTO</div>
							
						</a>
					</div>
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/como-hacer-lasana-para-que-quede-rica.jpg"></div>
							<div class="subCatTitle">LAZZANA 	PRESTO</div>
						</a>
					</div>
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src=""></div>
							<div class="subCatTitle"></div>
						</a>
					</div>
					<article>
						<a href="">
							<div class="articleImage"></div>
							<div class="articleTitle"></div>
							<div class="articlePrice"></div>
						</a>
					</article>
					<article>
						<a href="">
							<div class="articleImage"></div>
							<div class="articleTitle"></div>
							<div class="articlePrice"></div>
						</a>
					</article>
				</div>
			</div>
			<div class="categorie">
				<div class="titleCat">
					<div class="aTitle tLeft">
						<h3>COMIDAS</h3>
					</div>
					<div class="aTitle tRight">
						<a href="#categorie"><h3>Ver todo</h3></a>	
					</div>
				</div>
				<div class="catList">
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/sabrosa-pizza-pepperoni-champinones-aceitunas_79782-1976.jpg"></div>
							<div class="subCatTitle">PIZZA AMERICANA CON DOBLE QUESO PRESTO</div>
							
						</a>
					</div>
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/como-hacer-lasana-para-que-quede-rica.jpg"></div>
							<div class="subCatTitle">LAZZANA 	PRESTO</div>
						</a>
					</div>
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src=""></div>
							<div class="subCatTitle"></div>
						</a>
					</div>
					<article>
						<a href="">
							<div class="articleImage"></div>
							<div class="articleTitle"></div>
							<div class="articlePrice"></div>
						</a>
					</article>
					<article>
						<a href="">
							<div class="articleImage"></div>
							<div class="articleTitle"></div>
							<div class="articlePrice"></div>
						</a>
					</article>
				</div>
			</div>
			<div class="categorie">
				<div class="titleCat">
					<div class="aTitle tLeft">
						<h3>MERCADO</h3>
					</div>
					<div class="aTitle tRight">
						<a href="#categorie"><h3>Ver todo</h3></a>	
					</div>
				</div>
				<div class="catList">
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/zeSzeqV8PvW3o5SrrW8sgK1UVSsLGELXDYoeTxcs.png"></div>
							<div class="subCatTitle">MARKET SUPER AHORRO</div>
						</a>
					</div>
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/images.png"></div>
							<div class="subCatTitle">SUPER MERCADOS EL SUPER</div>
							
						</a>
					</div>
					<div class="subCat">
						<a href="">
							<div class="subCatImage"><img src="../data/image/7b6013108249175.Y3JvcCwxMjAwLDkzOCwwLDEzMA.png"></div>
							<div class="subCatTitle">MARKET  SAYANI</div>
						</a>
					</div>
					
					<article>
						<a href="">
							<div class="articleImage"></div>
							<div class="articleTitle"></div>
							<div class="articlePrice"></div>
						</a>
					</article>
					<article>
						<a href="">
							<div class="articleImage"></div>
							<div class="articleTitle"></div>
							<div class="artuclePrice"></div>
						</a>
					</article>
				</div>
			</div>
		</div>
		<div class="items">
			
		</div>
	</content>
	<footer>
		<?php include("views/footer.php")?>
	</footer>
	
	<script type="text/javascript">
		function menu () {
			$('.ui.labeled.icon.sidebar')
			.sidebar('toggle');
		}
	</script>
	<script type="text/javascript">
	/*	$('.ui.search')
  .search({
    source: content
  })
;*/
	</script>
	<script type="text/javascript">
		$('.ui.accordion')
  	.accordion()
;
	</script>
	<script>
		/*$('.popupUser')
  			.popup({
    			popup : $('.flowing.popup'),	
    			on    : 'click'
  			})
		;*/

	$('.popupUser').popup({
  hoverable: true,
  delay: {
    show: 100,
    hide: 500
  }
});
	</script>
	<script type="text/javascript" src="../public/js/wowslider.js"></script>
	<script type="text/javascript" src="../public/js/scriptWow.js"></script>
</body>
</html>