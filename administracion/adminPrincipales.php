<?php
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]==false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesi贸n");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	//return false;
}


$token = $_SESSION["adminToken"];

$path = constant("PATHAPI").'v1/admin/getAfiliados/'.$token;
$curl = new newCurl();
$resAfiliados = $curl->curlGet($path,false);
$afiliados = array();
if(isset($resAfiliados["error"]) && $resAfiliados["error"]===false){
    $afiliados = $resAfiliados["data"];
}


    /*$categorias;
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getCategorias"),true);
	if($resCategorias["error"] == false){
		$categorias = $resCategorias["data"];
    }*/
    
$masVendidos = [];
if (!defined("MASVENDIDOS")) {
	$resMasVendidos = json_decode(file_get_contents(constant("PATHAPI")."v1/public/principalesAfiliados"),true);
	if($resMasVendidos["error"] == false){
		$masVendidos = $resMasVendidos["data"];
		//define("MASVENDIDOS",$masVendidos);
	}
}

    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afiliados principales</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
	<script type="text/javascript">
    $( function() {
        $( ".tbItemsBody" ).sortable();
      } );
  </script>
    <style>
        input{padding:3px 5px; border-radius:0.2rem; border:solid 1px #999;}
        .pusher{min-height: 100% !important}
        .contenedor{width: 100%; min-height: 100% !important; padding: 1rem !important; margin-top: 20px !important;}
        .contenedor>div{background-color: #fff; border-radius: 0.5rem; padding: 0.5rem;margin:0.3rem }
        #tbAfiliados{font-size: 0.9rem !important; padding-left: 1rem;width: 100%;}
            #tbAfiliados th,#tbAfiliados td{padding: 5px !important}
            a.button{font-size: 0.8rem !important;}
    </style>
    
</head>
<body>
    <?php
		include_once("header.php");
	?>
	<div class="pusher">
    <?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
        

        <div class="contenedor ui row centered grid">
            <input type="hidden" value="<?php echo $_SESSION["adminToken"];?>" id="token">
            <input type="hidden" value="<?php echo $_SERVER["SERVER_NAME"];?>" id="server">
        <?php  // echo "s-----" . $_SESSION["adminToken"];?>    
            
            <div class="lista row">
                
                <div class="ui form">
                    <div class="field">
                        <h3>Principales afiliados</h3>
                    </div>
                    <div class="fields">
                        <div class="field">
                            <div class="ui icon input">
                                <input type="text" list="listaProductos" name="producto" id="producto" placeholder="Buscar..." autocomplete="off">
                                <i class="search icon"></i>
                            </div>
                            <datalist id="listaProductos">
                                <?php 
                                foreach($afiliados as $key => $val) {
                                    echo '<option data-img="'.$val['img'].'" data-calificacion="'.$val['calificacion'].'" data-id="'.$val['idProveedor'].'" data-nombre="'.$val['nombreComercial'].'" value="'.$val['nombreComercial'].'">'.$val['idProveedor'].'-'.$val['nombreComercial'].'</option>';
                                }
                                ?>
                            </datalist>
                        </div>
                        <div class="field">
                            <button class="ui blue button btnAgregar">
                                <i class="plus icon"></i>Anadir
                            </button>
                            
                        </div>
                        <div class="field">
                            <button class="ui red button btnGuardar" onClick="guardar();">
                                <i class="save icon"></i>Guardar Lista
                            </button>
                            
                        </div>
                    </div>
                </div>
                <table id="tbItems" class="ui striped table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nombre comercial</th>
                        <th>Logo</th>
                        <th>Calificacion</th>
                        <th>subir</th>
                        <th>bajar</th>
                        <th>Quitar</th>

                        
                        
                        
                    </tr>
                    </thead>
                    <tbody class="tbItemsBody">
                        
                    <?php 
                        foreach($masVendidos as $key => $item) {
                            $tr = '<tr>
                            <td>'.$item['id'].'</td>
                            <td>'.$item['nombre'].'</td>
                            <td>'.$item['logo'].'</td>
                            <td>'.$item['calificacion'].'</td>
                            <td onClick="up(this);"><a class="ui blue icon  button up"><i class="angle up icon"></i></a></td>
                            <td onCLick="down(this)"><a class="ui blue icon  button down"><i class="angle down icon"></i></td>
                            <td><a onCLick="remove(this)" class="ui red icon  button remove-tr"><i class="trash icon remove-tr"></i></a></td>
                            </tr>';
                            echo $tr;
                        }
                    ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4"><i>Arrastrar para ordenar</i></td>
                        </tr>
                    </tfoot>
                </table>
                <div id="modalImage" class="ui tiny modal imgLiquidFill">
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript" src="public/js/admin.js"></script>
    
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
            var rows = document.getElementById("tbItems").rows,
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
    
    <script type="text/javascript">
        $(document).ready(function(){
            $('.btnAgregar').click(function(){
 
            	var value = $('#producto').val();
            	if (value.length==0)return false; 
                let img = $('#listaProductos [value="' + value + '"]').data('img');
                let id = $('#listaProductos [value="' + value + '"]').data('id');
                let calificacion = $('#listaProductos [value="' + value + '"]').data('calificacion');
                let nombre = $('#listaProductos [value="' + value + '"]').data('nombre');
                
                let result= "<tr><td>"+id+"</td>"+
                            "<td>"+nombre+"</td>"+
                            "<td>"+img+"</td>"+
                            "<td>"+calificacion+"</td>"+
                            '<td onClick="up(this);"><a class="ui blue icon  button up"><i class="angle up icon"></i></a></td>'+
                            '<td onCLick="down(this)"><a class="ui blue icon  button down"><i class="angle down icon"></i></td>'+
                            '<td><a onCLick="remove(this)" class="ui red icon  button remove-tr"><i class="trash icon remove-tr"></i></a></td>'+
                "</tr>"
                
                $(".tbItemsBody").prepend(result);
                $('#producto').val("");
                
                
            });
        })
    </script>
    
    <script type="text/javascript">
        function guardar(){
            const tb = document.getElementById("tbItems");
            let items = [];
            for (var r = 1, n = tb.rows.length - 1; r < n; r++) {
                let item = {'id': tb.rows[r].cells[0].innerHTML, 'nombre':tb.rows[r].cells[1].innerHTML, logo:tb.rows[r].cells[2].innerHTML, calificacion:tb.rows[r].cells[3].innerHTML}
                //console.log(item);
                items.push(item); 
            }
            
            const dataJson = JSON.stringify(items);
            console.log(dataJson);
            var urlencoded = new URLSearchParams();
            urlencoded.append("data", dataJson);
            urlencoded.append("action", 'principales');
            

            var requestOptions = {
            method: 'POST',
            body: urlencoded,
            redirect: 'follow'
            };

            fetch("./ajax/afiliados.php", requestOptions)
            .then(response => response.text())
            .then(function(result){
                //var response = JSON.parse(result);
                console.log(result)

                alert("Lista guardada");

            })
            .catch(error => console.log('error', error));

        }
    </script>
	
    
    <script>
		setTimeout(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>