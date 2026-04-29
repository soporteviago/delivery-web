<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
    include("config/setting.php");
    //$idProducto = trim($_GET["id"]);
    //$producto = trim($_GET["producto"]);
    //$resProveedor = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getAfiliado/1"),true);
    //$resItem = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getItemDetalle/".$idProducto),true);
    //$item = $resItem['data'];
    //$resProveedorDir = json_decode(file_get_contents(constant("PATHAPI")."v1/afiliado/direccion/".$idProveedor),true);
    //print_r($resProveedorDir);
    /*$proveedor = "";
    if($resProveedor["error"] == false){
        $proveedor = $resProveedor["data"];
    }else{
        echo constant("PATHAPI")."v1/public/getAfiliado/".$idProveedor;
    }*/
    
?>
<!DOCTYPE html>
<html lang="es-PE">
<head>
<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Libro de reclamaciones - AQUPE</title>
	<script src="<?php echo constant("PATH");?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH");?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH");?>public/css/all.css">
	
    <style>
        content{background-color:#fff;}
        content>div{width: 100%; padding: 0.5rem;}
            .list{width: 1000%; background-color: #fff; border-radius: 0.3rem; display: flex; flex-flow:row wrap;align-items:flex-start; justify-content: space-around; gap: 1rem; margin:0rem auto;}
                .preguntas-frecuentes{width: 80% !important;}
                .title{font-size:1.2rem !important;}
        .segment,.steps{width:80% !important; max-width:80% !important;}
        .segment3{min-height:500px;}
    </style>
</head>
<body>
    <?php 
        include_once("views/menuLateral.php");
    ?>
    <div class="pusher">
    <header>
        <?php
			include_once("views/header.php");
		?>
    </header>
    <content>
        <div class="list">
            
            <div class="ui three top  steps">
                <div class="active step" id="step1">
                    <i class="user outline icon"></i>
                    <div class="content">
                        <div class="title">DATOS DE RECLAMANTE</div>
                        <div class="description">Los datos ingresados serviran para comunicarnos </div>
                    </div>
                </div>
                <div class="disabled  step" id="step2">
                    <i class="payment icon"></i>
                    <div class="content">
                        <div class="title">DETALLE DEL RECLAMO</div>
                        <div class="description">Describa su reclamo</div>
                    </div>
                </div>
                <div class="disabled step" id="step3">
                    <i class="info icon"></i>
                    <div class="content">
                        <div class="title">Confirm Order</div>
                        <div class="description">Verify order details</div>
                    </div>
                </div>
            </div>
            <div class="ui attached segment segment2">
                <form class="ui form" id="formReclamo" onsubmit="return false;">
            		<div class="inline fields">
    					<label>Tipo de reclamación</label>
    					<div class="field">
    						<div class="ui radio checkbox">
    							<input type="radio" name="reclamo" required>
    							<label>Queja</label>
    						</div>
    					</div>
    					<div class="field">
    						<div class="ui radio checkbox">
    							<input type="radio" name="reclamo" required>
    							<label>Reclamo</label>
    						</div>
    					</div>
    				</div>
    				<div class="inline fields">
    					<label>Tipo de bien</label>
    					<div class="field">
    						<div class="ui radio checkbox">
    							<input type="radio" name="bien" required>
    							<label>Producto</label>
    						</div>
    					</div>
    					<div class="field">
    						<div class="ui radio checkbox">
    							<input type="radio" name="bien" required>
    							<label>Servicio</label>
    						</div>
    					</div>
    				</div>
    				<div class="field">
    					<label>Detalle de reclamación y pedido</label>
    					<textarea required name="detalle" placeholder="Maximo 500 caracteres" maxlength="500" rows="2"></textarea>
    				</div>
    				<h4 class="ui dividing header">Adjuntar video, audio, documento o imagen adicionales (opcional)</h4>
    				<div class="inline fields">
    				    <div class="five wide field">
        					
        					<input type="file" name="archivo1" id="archivo1" class="ui inverted grey button">
        				</div>
        				<div class="five wide field">
        					
        					<input type="file" name="archivo2" id="archivo2" class="ui inverted grey button">
        				</div>
        				<div class="five wide field">
        					
        					<input type="file" name="archivo3" id="archivo3" class="ui inverted grey button">
        				</div>
    				</div>
    				<i class="ui dividing ">Solo archivos JPG,PNG,PDF,MP4,MP3</i>
    				<div class="inline centered fields">
    					<div class="field">
    						<button class="ui grey  button" id="btnRetornar">Regresar</button>
    					</div>
    					<div class="field">
    						<button class="ui olive  button" id="btnFinalizar">Finalizar</button>
    					</div>
    				</div>
    			</form>
            </div>
            
            
            <div class="ui attached segment segment1">
                <form class="ui form" id="formUsuario" >
    				<div class=" fields">
    					<div class="eight wide field">
    					    <label>Nombres completos</label>
    						<input type="text" name="nombres" autocomplete="off" required placeholder="Nombres completos">
    					</div>
    					<div class="eight wide field">
    					    <label>Apellido paterno</label>
    						<input type="text" name="apellidos" autocomplete="off" required placeholder="Apellidos">
    					</div>
    				</div>
    				<div class="fields">
    					<div class="field">
    						<label>Tipo Documento</label>
    						<select name="tipoDoc" required>
    							<option value=""></option>
    							<option value="DNI">Documento Nacional de Identidad</option>
    							<option value="Pasaporte">Pasaporte</option>
    						</select>
    					</div>
    					<div class="field">
    					    <label>Numero de documento</label>
    						<input type="text" name="documento" autocomplete="off" placeholder="Numero de documento" required maxlength="15">
    					</div>
    				</div>
    				<div class="field">
    					<label>Direccion</label>
    					<input type="text" autocomplete="off" name="direccion" maxlength="60" required>
    				</div>
    				<div class="fields">
    					<div class="five widefield">
    						<label>Telefono/Celular de contacto</label>
    						<input type="text" name="telefono" required maxlength="10">
    					</div>
    					<div class="eleven wide field">
    						<label>Correo electronico</label>
    						<input type="email" autocomplete="off" name="email" placeholder="Numero de documento" required maxlength="35">
    					</div>
    				</div>
    				<div class="inline centered fields">
    					<div class="field">
    						<button class="ui grey  button">Cancelar</button>
    					</div>
    					<div class="field">
    						<button type="submit" class="ui olive  iconed button" id="btnContinuar">Continuar <i class="angle double right icon"></i></button>
    					</div>
    				</div>
    			</form>
            </div>
            
            <div class="ui attached segment segment3">
                <div class="ui active centered inline loader"></div>
            </div>
            
        </div>
    </content>
    <footer>
        <?php include_once("./views/footer.php"); ?> 
        <?php //include_once("./views/item.php"); ?> 
    </footer>
    </div>
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/semantic/semantic.min.js"></script>
	
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/all.js"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $(".segment2").hide();
            $(".segment3").hide();
        });
        $(function() {
		  $('#formUsuario').on('submit', function (event) {
   	          	event.preventDefault();
		  });
		});
		$(function() {
		  $('#formReclamo').on('submit', function (event) {
   	          	event.preventDefault();
		  });
		});
	</script>
	<script type="text/javascript">
        $(document).ready(function(){
            $("#btnContinuar").click(function(e){
                var $myForm = $('#formUsuario');
                if($myForm[0].checkValidity()){
                    $(".segment1").hide();
                    $(".segment2").show();
                    var step1 = document.getElementById("step1");
                    step1.classList.remove("active");
                    var step2 = document.getElementById("step2");
                    step2.classList.remove("disabled");
                    step2.classList.add("active");
                }
            });
        })
	</script>
	<script type="text/javascript">
        $(document).ready(function(){
            $("#btnFinalizar").click(function(e){
                var $myForm = $('#formReclamo');
                if($myForm[0].checkValidity()){
                    $(".segment1").hide();
                    $(".segment2").hide();
                    $(".segment3").show();
                    var step1 = document.getElementById("step1");
                    step1.classList.remove("active");
                    step1.classList.add("completed");
                    var step2 = document.getElementById("step2");
                    step2.classList.remove("disabled");
                    step2.classList.remove("active");
                    step2.classList.add("completed");
                    document.getElementById("step3").classList.add("active");
                    
                
                    const datosUsuario = form2Obj($('#formUsuario'));
                    const datosReclamo = form2Obj($('#formReclamo'));
                    
                    
                    //let file1 = document.querySelector('#archivo1');
                    //tBase64(file1)
                    
                    
                    /*datosUsuario = JSON.stringify( datosUsuario );
                    datosReclamo = JSON.stringify( datosReclamo );*/
                    const data = new FormData();
                    data.append('action', 'registrarReclamo');
                    data.append('usuario', datosUsuario);
                    data.append('reclamo', datosReclamo);
                    //console.log(datosUsuario);
                    //console.log(datosReclamo);
                    fetch('./src/ajax/reclamos.php', {
                      method: 'POST',
                      body: data
                    })
                    .then(response => response.text())
                    .then(function(texto) {
                        console.log(texto);
                        /*const res = JSON.parse(texto);
                        if(!res['error']){
                        
                            $('#modalRespuesta').text(res['message']);
                            $('.modalInfo').modal('show');
                        //}*/
                        //$('.mini.modal').modal('show');
                        //console.log(res['token']);
                    })
                    .catch(function(err) {
                       console.log(err);
                    });

                }
            });
        })
        /*
        

var file = document.querySelector('#files > input[type="file"]').files[0];
getBase64(file); 



	/*document.getElementById("logo").onchange = function(e) {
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
		}*/
	</script>
	
	
	<script type="text/javascript">
        $(document).ready(function(){
            $("#btnRetornar").click(function(e){
                $(".segment1").show();
                $(".segment2").hide();
                var step1 = document.getElementById("step1");
                step1.classList.add("active");
                var step2 = document.getElementById("step2");
                step2.classList.add("disabled");
                step2.classList.remove("active");
                e.preventDefault();
            });
        });
        
        /*function getFormData($form){
            var unindexed_array = $form.serializeArray();
            var indexed_array = {};
            
            $.map(unindexed_array, function(n, i){
            indexed_array[n['name']] = n['value'];
            });
            
            return indexed_array;
        }*/
        function form2Obj($form) {
            const array = $form.serializeArray(); // Encodes the set of form elements as an array of names and values.
            const json = {};
            $.each(array, function () {
                json[this.name] = this.value || "";
            });
            return JSON.stringify(json);
        }
        
        
        function getBase64(file) {
            var reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function () {
                console.log(reader.result);
            };
            reader.onerror = function (error) {
                console.log('Error: ', error);
            };
        }

	</script>
	
	<script>
		$('.iconHeadUser')
			.popup({
				popup		: $('.popupUser'),
				inline		: true,
				on			: 'hover',
				hoverable	: true,
				position	: 'bottom center',
				delay: {
					show: 300,
					hide: 700
				}
			});
	</script>
	<script>
		$('.iconHeadCart')
  			.popup({
				popup		: $('.popupCart'),
				inline		: true,
				on			: 'hover',
				hoverable	: true,
				position	: 'bottom center',
				delay: {
      				show: 300,
      				hide: 700
    			}
  			})
		;
	</script>
    
</body>
</html>