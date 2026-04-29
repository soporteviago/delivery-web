<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]===false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesi贸n");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}


$portada = [];

	$resPortada = json_decode(file_get_contents(constant("PATHAPI")."v1/public/portada"),true);
	if($resPortada["error"] === false && is_array($resPortada["data"])){
		$portada = array_reverse($resPortada["data"]);
		//define("MASVENDIDOS",$masVendidos);
	}


if(isset($_POST["submit"])){
    
	$titulo = 			strtoupper($_REQUEST["nombre"]);
	$url = 				$_REQUEST["url"];
	$img = 				$_FILES["image"];
	
	$nombre_archivo =$_FILES['image']['name'];
    $path = $_SERVER["DOCUMENT_ROOT"]."/public/img/";
	if ($_POST["submit"] == "Agregar") {
	    if ($nombre_archivo == "") return header("location: banners.php?res=Es necesario cargar una imagen");
	    $nombreImagen = 'aqupe-'.$titulo.'-'.rand(5,6).'.';
	    //$path = $_SERVER["DOCUMENT_ROOT"]."/data/image/afiliados/";

	    $resImage = loadImage($_FILES['image'],$path,$nombreImagen,$_FILES["image"]["tmp_name"]);
        if($resImage["error"] === true) return header("location: banners.php?res=No se pudo cargar la imagen. ".$resImage["message"]);
	    
		$header = array('Content-Type: application/x-www-form-urlencoded');
		//var_dump($resImage);
		$portada[] = ['titulo'=>$titulo,'url'=>$url,'imagen'=>$resImage["message"]];
		//array_unshift($portada,['titulo'=>$titulo,'url'=>$url,'imagen'=>$nombreImagen]);
		$body = ['portada'=>json_encode($portada)];
		$curl = new newCurl();
		$response=$curl->curlPost(constant("PATHAPI").'v1/admin/setBanner/'.$_SESSION["adminToken"],$header,$body);
		//print_r($body);
		if($response["error"] === false){
            $_SESSION["adminToken"] = $response["token"];
            return header("location: banners.php?res=Agregado");
        }else{
            if($response["token"] == "" || !$response["token"]) return header("location: logout.php?res=Error en la autenticacion");
            else{

            	 var_dump($response);
                //$_SESSION["adminToken"] = $response["token"];
                return header("location: banners.php?res=Error al agregar, intentelo nuevamente");
            }
        }
    }else return header("location: banners.php?res=+++++++++++++++++++++++++++++++++++++");
}//else return header("location: banners.php?res=9666666666666666666");


    
   
    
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
        #formItem{ padding: 1rem;background-color: #fff; margin: 1rem; border-radius: 0.5rem; max-width: 60rem !important;}
        /*form{max-width:900px !important; }*/
        .contenedor{width: 100%; min-height: 100% !important; padding: 1rem !important; margin-top: 20px !important;}
        .contenedor>div{background-color: #fff; border-radius: 0.5rem; padding: 0.5rem;margin:0.3rem }
        .categorias{min-width: 25rem;}
    </style>
</head>
<body>
    <?php
		include_once("header.php");
		
	?>
	<div class="pusher">
    <?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
        
        <div class="contentForm  ui stackable centered two column grid" style="padding-top:2rem">
			<div class="column ui" style="padding-top:1rem; background-color: white ; padding:2rem; margin:1rem">
				<h4>Agregar nuevo banner principal</h4>
				<form action="banners.php" class="ui form" method="POST" enctype="multipart/form-data">
					<div class="field">
						<label>Nombre imagen</label>
						<input type="text" name="nombre" id="nombre" required>
					</div>
					<div class="field">
						<label>Url</label>
						<input type="text" name="url" id="url" required>
					</div>
					<div class="field">
						<label>Cargar imagen</label>
						<i>Medidas referenciales: 2000 * 1000px</i>
						<input type="file" name="image" id="image">
					</div>
					<div class="field view viewImg" id="viewImg">
						
					</div>
					<div class="field">
						<input class="ui button green" type="submit" name="submit" value="Agregar">
						
					</div>
				</form>
			</div>
			<div class="column" style="padding-top:1rem">

				<table id="tbBanner" class="ui table">
					<thead>
						<th>Nombre</th>
						<th>url</th>
						<th>imagen</th>
						<th colspan="3">Acciones</th>
					</thead>
					<tbody>
						<?php 
						if (is_array($portada) && count($portada)>0) {
							
							
							foreach (array_reverse($portada) as $key => $val) {
								echo "<tr>";
								echo "<td>".$val['titulo']."</td>";
								echo "<td>".$val['url']."</td>";
								echo "<td>".$val['imagen']."</td>";
								echo '<td onClick="up(this);"><a class="ui blue icon  button up"><i class="angle up icon"></i></a></td>';
	                            echo '<td onCLick="down(this)"><a class="ui blue icon  button down"><i class="angle down icon"></i></td>';
	                            echo '<td><a onCLick="remove(this)" class="ui red icon  button remove-tr"><i class="trash icon remove-tr"></i></a></td>';
								echo "</tr>";
							}
						}
						 ?>
					</tbody>
				</table>
				<div class="row">
					<button class="ui button green btnGuardar" onclick="guardar()">Actualizar lista</button>
				</div>	
			</div>
		</div>
    </div>
    <script type="text/javascript" src="public/js/admin.js"></script>
	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
	<script type="text/javascript">
        function guardar(){
            const tb = document.getElementById("tbBanner");
            let items = [];
            for (var r = 1, n = tb.rows.length; r < n; r++) {
                let item = {'titulo': tb.rows[r].cells[0].innerHTML, 'url':tb.rows[r].cells[1].innerHTML, 'imagen':tb.rows[r].cells[2].innerHTML}
                //console.log(item);
                items.push(item); 
            }
            console.log(items);
            
            const dataJson = JSON.stringify(items);
            //console.log(JSON.parse(dataJson));
            var urlencoded = new URLSearchParams();
            urlencoded.append("data", dataJson);
            urlencoded.append("action", 'banner');
            

            var requestOptions = {
            method: 'POST',
            body: urlencoded,
            redirect: 'follow'
            };

            fetch("./ajax/adicionales.php", requestOptions)
            .then(response => response.text())
            .then(function(result){
                var response = JSON.parse(result);
                //console.log(response.message)
                if(response.error === false){
                    //console.log(response)
                    $(".btnGuardar").html('Guardado  <i class="check icon"></i>');
                    setTimeout(
                        function(){
                            $(".btnGuardar").html('Actualizar lista');
                        },5000)
                }
                    //$(".tbItemsBody").prepend(result);    
                
                //alert("Lista guardada");
                //let id = document.getElementById("producto").value="";
                /*if(response["error"] == false){
                    tr.remove();
                    $(this).html("Activo");
                    $(this).attr("style","background-color:green");
                }else{
                    alert(response["message"]);
                }*/
            })
            .catch(error => console.log('error', error));

        }

    </script>
	<script type="text/javascript">
        function up(obj){
            let tr = obj.closest("tr");
            let index = tr.rowIndex;
            console.log(tr.rowIndex);
            upNdown("up",index);
            //console.log(tr);
        }
        
        function down(obj){
            let tr = obj.closest("tr");
            let index = tr.rowIndex;
            console.log(tr.rowIndex);
            upNdown("down",index);
            //console.log(tr);
        }
        
         function upNdown(direction,index){
            var rows = document.getElementById("tbBanner").rows,
                parent = rows[index].parentNode;
                if(direction === "up"){
                 if(index > 1){
                    parent.insertBefore(rows[index],rows[index - 1]);
                    // when the row go up the index will be equal to index - 1
                    index--;
                }
             }
             
            if(direction === "down"){
                 if(index < rows.length -1){
                    parent.insertBefore(rows[index + 1],rows[index]);
                    // when the row go down the index will be equal to index + 1
                    index++;
                }
             }
            }
            
    </script>
    <script type="text/javascript"> 
        function remove(obj){
            $(obj).closest("tr").remove();
        }
    </script>
	<script>
        let rptaDis = $("#respuesta").is(":visible");
	    if(rptaDis == true){
	        setTimeout(function(){
		        document.getElementById("respuesta").style.display = "none";
	        }, 4000);
	    }
	</script>

	
	<script>
		$(document).ready(function() {
  $(".imgLiquidFill").imgLiquid();
});
	</script>
	

    <script>
		document.getElementById("image").onchange = function(e) {
  			let reader = new FileReader();
  			reader.readAsDataURL(e.target.files[0]);
  			reader.onload = function(){
    			let preview = document.getElementById('viewImg'),
            	image = document.createElement('img');
            	image.style.width = '300px';
    			image.src = reader.result;
    			preview.innerHTML = '';
				preview.append(image);
				$(".imgLiquidFill").imgLiquid();
  			};
		}
	</script>
    <script>
		setInterval(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>