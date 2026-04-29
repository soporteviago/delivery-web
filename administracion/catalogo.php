<!DOCTYPE html>
<html>
<head>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Mi catalogo</title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="./public/css/style.css">
	<style type="text/css">
		.pusher{padding: 1rem; background-color: #E3E3E3;}
			.cards{ margin: 0 auto; }
				.card{margin:  0.3rem; background-color: #fff;}
					.card>.image{min-height: 15rem; max-height: 15rem; overflow: hidden;}

		.card .precio, .card .descripcion{width: 5rem;margin: 0px !important; padding: 3px !important;}
		.edit{border: none !important;}
		textarea{width: 100%;}

		.aTitle{font-size: 1.3rem;}
	</style>
</head>
<body>
	<?php
		include_once("header.php");
	 ?>
	<div class="pusher">
		<div class="main-content">
			<div class="ui link cards centered">
			  <div class="card" id="asd12">
			  	
			    <div class="image">
			    	<div class="ui dimmer">
        				<div class="content">
          					<div class="center">
            					<div class="ui inverted button">Cambiar imagen</div>
          					</div>
        				</div>
					</div>
			    	<img src="../../data/image/comida.jpg">
			    </div>
			    <div class="content">
			    	<div class="ui fluid input">
			  			<input class="header descripcion edit aTitle" disabled type="text" step="0.01" name="descripcion" value="Parrilada de pollo" required="">
			  		</div>
			      <div class="meta">
			      	<select class="ui dropdown edit subcategoria" name="subcategoria" >
  						<option value="3">Carnes</option>
  						<option value="1">Comida rapida chifa</option>
  						<option value="0">Pastas</option>
					</select>
			      </div>
			      <textarea rows="3" class="ui fluid input description edit " name="descripcion" disabled="true">Descripcion de mi productos detalla aspodfjspo <br> sd s fsdia nsdf jhñDS FDAKGREI  D dss <br>sd flskmdf skdm fs {asñlf p´r, }</textarea>
			    </div>
			    <div class="extra content">
			      <span class="right floated">
			      	<div class="ui input">
  						<input class="precio edit" disabled type="text" step="0.01" name="precioUnitario" value="205.00" required="">
					</div>
			        PEN
			      </span>
			      <span>
			        <i class="star icon"></i>
			         4.5
			      </span>
			    </div>
			    <div class="content">
			    	<button class="ui green basic button btnEditar"><i class="edit icon"></i>Editar</button>
			    	<button class="ui green button btnGuardar" style="display: none;">Guardar</button>
			    	<button class=" ui red icon  button btnEliminar"><i class="trash icon"></i></button>
			    </div>
			  </div>

			<script type="text/javascript">
				$(document).ready(function () {
					$(".btnEditar").on("click",function () {
						console.log("click editar");
						var card = $(this).closest(".card");
						var idCard = $(this).closest(".card").attr("id");
						var id = "div#"+idCard;
						console.log($(id + ' .edit'));
						$(id + ' .edit').each(function(i, obj){
							//$(this).prop( "disabled", false);
							$(this).css('border', '10px solid black !important');
							obj.disabled = false;
        	    			//$(obj).removeAttr("disabled","false");
        	    			//$(this).css('border', '1px solid black'); 
        				});
						//$(id + ' .edit').removeAttr("disabled");
						//$(id + ' .edit').attr("disabled","false");

						//$(id + ' .edit').css("border","solid 1px #C0C0C0");
						//$(card).children('.edit').hide();
						//$(this).children('.child').hide()//
						/*$(idCard).find(".edit").each(function (i, obj) {
							console.log($(obj).html());
						});*/
						/*$(card + " > .edit").each(function(i, obj) {
							$(obj).removeAttr("disabled");
						});*/

						console.log(idCard);
						$(".btnEditar").hide();
						$(".btnGuardar").show();
					});
					$(".btnGuardar").on("click",function () {
						var idCard = $(this).closest(".card").attr("id");
						var id = "div#"+idCard;
						console.log($(id + ' .edit'));
						$(id + ' .edit').each(function(i, obj){
							//$(this).prop( "disabled", false);
							$(this).css('border', '10px solid black !important');
							obj.disabled = true;
        	    			//$(obj).removeAttr("disabled","false");
        	    			//$(this).css('border', '1px solid black'); 
        				});
						$(".btnEditar").show();
						$(".btnGuardar").hide();
					});
					$(".btnEliminar").on("click",function () {
						$('.mini.modal').modal('show');
						/*var rpta = confirm("¿Desea Eliminar el Producto?");
						if (rpta == true) {
							alert("Eliminado");
						}*/
					});
				})
			</script>

			  <div class="card">
			  	<div class="content ui fluid input">
			  		<input class="header descripcion edit" disabled type="text" step="0.01" name="descripcion" value="Maki de salmon " required="">
			  	</div>
			    <div class="image">
			      <img src="../../data/image/oriental.jpg">
			    </div>
			    <div class="content">
			      <div class="meta">
			      	<select class="ui dropdown edit subcategoria" disabled>
  						<option selected value="">Carnes</option>
  						<option value="1">Comida rapida chifa</option>
  						<option value="0">Pastas</option>
					</select>
			        
			      </div>
			      <textarea rows="3" class="ui fluid input description edit " name="descripcion" disabled>Descripcion de mi productos detalla aspodfjspo <br> sd s fsdia nsdf jhñDS FDAKGREI  D dss <br>sd flskmdf skdm fs {asñlf p´r, }
			      </textarea>
			    </div>
			    <div class="extra content">
			      <span class="right floated">
			      	<div class="ui input">
  						<input class="precio edit" disabled type="text" step="0.01" name="precioUnitario" value="205.00" required="">
					</div>
			        PEN
			      </span>
			      <span>
			        <i class="star icon"></i>
			         4.5
			      </span>
			    </div>
			  </div>


			  <div class="card">
			  	<div class="content ui fluid input">
			  		<input class="header descripcion edit" disabled type="text" step="0.01" name="descripcion" value="Lazana napolitana con queso" required="">
			  	</div>
			    <div class="image">
			      <img src="../../data/image/pastas.png">
			    </div>
			    <div class="content">
			      <div class="meta">
			      	<select class="ui dropdown edit subcategoria" disabled>
  						<option selected value="">Pastas</option>
  						<option value="1">Comida rapida chifa</option>
  						<option value="0">Carnes</option>
					</select>
			        
			      </div>
			      <textarea rows="3" class="ui fluid input description edit " name="descripcion" disabled>Descripcion de mi productos detalla aspodfjspo <br> sd s fsdia nsdf jhñDS FDAKGREI  D dss <br>sd flskmdf skdm fs {asñlf p´r, }
			      </textarea>
			    </div>
			    <div class="extra content">
			      <span class="right floated">
			      	<div class="ui input">
  						<input class="precio edit" disabled type="text" step="0.01" name="precioUnitario" value="205.00" required="">
					</div>
			        PEN
			      </span>
			      <span>
			        <i class="star icon"></i>
			         4.5
			      </span>
			    </div>
			  </div>
			</div>
		</div>
	</div>
	<div class="hide">
		<div class="ui mini modal">
			<div class="header">Eliminar item</div>
			<div class="content">
				<p>Lazana napolitana con queso</p>
			</div>
			<div class="actions">
				<div class="ui button modalHide">Cancelar</div>
				<div class="negative ui icon button modalSuccess"><i class="trash icon"></i> Eliminar</div>
			</div>
		</div>
	</div>
	<script type="text/javascript" src="public/js/admin.js"></script>
	<script type="text/javascript">
		 $('.cards .image').dimmer({
			on: 'hover'
		})
	</script>
	<script type="text/javascript">
		$('.modalHide').on('click', function(){
			$('.mini.modal').modal('hide');
		});
	</script>
	<script type="text/javascript">
		$('.modalSuccess').on('click', function(){
			$('.mini.modal').modal('hide');
		});
	</script>
</body>
</html>