<?php

if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || !$_SESSION["adminState"] ||  $_SESSION["adminState"]===null){
	session_destroy();
	return header("location: sign.php?res=No tiene los privilegios, inicie sesi贸n");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}

    $personal  = [];

    $url = constant("PATHAPI")."v1/admin/solicitudesPersonal3/".$_SESSION["adminToken"];
    $curl = new newCurl();
    $solicitudes = $curl->curlGet($url);

    //print_r($solicitudes);

	if (is_array($solicitudes) && !$solicitudes["error"]) {
		$personal = $solicitudes["data"];
		$_SESSION["adminToken"] = $solicitudes["token"];
		
	}else{
		//if(isset($solicitudes["token"]) && $solicitudes["token"] == "") header("location: logout.php?res=Error en la autenticacion&return=afiliadoItem.php");
		//else $_SESSION["adminToken"] = $response["token"]; 
	}

    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes personal</title>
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
            <input type="hidden" value="<?php echo $_SESSION["adminToken"];?>" id="token">
            <div class="column">
					<label for="">Filtrar por Puesto Lab.</label>
					<select name="afiliado" id="afiliado" required onchange="afiliado(this)">
					    <option value="">Todos</option>
					    <?php 
					    foreach ($personal as $key => $val) {
					        
					        $puesto = str_replace(' ', '', $val["puesto"]);
							echo '<option value="puesto-'.$puesto.'">'.$val["puesto"].'</option>';
						}
					  
					    ?>
					</select>
					<script>
					function afiliado(obj){
					    let className = obj.value;
					    //alert('.'+className);
					    if(className == '') $('.tr').show();
					    else{
					        $('.tr').hide();
					        $('.'+className).show();
					    }
					    
					    //document.querySelector("."+className).css.display = block;
					    
					}
					</script>
					
					<!--<label for="">Filtrar por Puesto Lab.</label>
					<select name="afiliado" id="afiliado" required onchange="afiliado(this)">
					    <option value="">Seleccione...</option>
					    <?php 
					    foreach ($personal as $key => $val) {
					        
					        $puesto = str_replace(' ', '', $val["puesto"]);
							echo '<option value="puesto-'.$puesto.'">'.$val["puesto"].'</option>';
						}
					  
					    ?>
					</select>
					<script>
					function afiliado(obj){
					    let className = obj.value;
					    //alert('.'+className);
					    if(className == '') $('.tr').show();
					    else{
					        $('.tr').hide();
					        $('.'+className).show();
					    }
					    
					    //document.querySelector("."+className).css.display = block;
					    
					}
					</script>
					-->
			</div>
            <div class="column">
                <table id="tbProductos" class="ui striped table">
					<thead>
					<tr>
					    <th rowspan="2">Nombres y apellidos</th>
						<th rowspan="2">Celular</th>
						<th colspan="3">Datos de vehiculo</th>
						<th rowspan="2">Vehiculo</th>
						<th rowspan="2">DNI</th>
						<th rowspan="2">Fecha registro</th>
						<th rowspan="2">Acciones</th>
					</tr>
					<tr>
					    <th>Marca</th>
					    <th>Modelo</th>
					    <th>Año</th>
					</tr>
					
					</thead>
					<tbody>
						<?php
							foreach ($personal as $key => $row) {
								$puesto = str_replace(' ', '', $row["puesto"]);
								echo '<tr id='.$row["id"].' class="tr puesto-'.$puesto.' std-'.$row["estado"].'">
                                    <td><b>'.$row["nombres"].'</b></td>
                                    <td>'.$row["celular"].'</td>
                                    <td>'.$row["brand"].'</td>
                                    <td>'.$row["model"].'</td>
                                    <td>'.$row["year"].'</td>
                                    <td><a target="_blank" title="'.$row["vehiculo"].'" download="../data/image/taxi/'.$row["vehiculo"].'" href="../data/image/taxi/'.$row["vehiculo"].'" ><i class="blue large low download icon"></a></td>
                                    <td><a target="_blank" title="'.$row["dni"].'" download="../data/image/taxi/'.$row["dni"].'" href="../data/image/taxi/'.$row["dni"].'" ><i class="blue large low download icon"></a></td>
                                    <td>'.$row["datetime"].'</td>
                                    <td><a class="eliminarItem" href="#eliminar" ><i class="red large low vision icon"></i></a></td></tr>';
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
        function remove(id){
            let res = confirm("Desea quitar este registro?");
            if(res){
                let token = document.getElementById("token").value;
                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/x-www-form-urlencoded");

                var urlencoded = new URLSearchParams();
                urlencoded.append("id", id);

                var requestOptions = {
                    method: 'PUT',
                    headers: myHeaders,
                    body: urlencoded,
                    redirect: 'follow'
                };

                fetch("https://api.aqupe.com/v1/admin/ocultarSolicitud/"+token, requestOptions)
                .then(response => response.text())
                .then(function(result){
                    var response = JSON.parse(result);
                    console.log(response)
                    if(response["error"] == false){
                        //$(this).html('Dar baja <i class="red chevron circle down icon">');
                        location.reload();
                    }else{
                        alert("No se pudo modificar estado");
                    }
                })
                .catch(error => console.log('error', error));
            }
        }
    </script>
	

    
    <script>
		setTimeout(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>