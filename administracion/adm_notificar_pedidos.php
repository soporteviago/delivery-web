<?php
//REQUIERE INICIAR SESION PARA ACCEDER AL MENU DE LA BARRA LATERAL IZQUIERDA
if (!isset($_SESSION)) {
	session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="semantic/semantic.min.css">
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <script src="semantic/semantic.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.css">

    <link rel="stylesheet" type="text/css" href="public/css/style.css">
    <title>Document</title>
</head>
<body style='background-color: #cccccc; '>

    <?php //INSERTA EL DISEÑO DE LA BARRA LATERAL
		include_once("header.php");
	?>

    <div class="pusher" style="min-height: 100% !important;"> <!-- FUNCIONA PARA MOSTRAR EL MENU LATERAL IZQUIERDO -->
        <!--Animacion de precarga--> 
        <div class="ui dimmer" id="dimmer">
            <div class="ui massive text loader">
                <h3>Cargando</h3>
            </div>
        </div>
        
        <div class="container" style="padding: 25px 25px 25px 25px;">
            <h2 class="ui block header" Style="text-align:center; background-color: white; opacity: 0.7;">Pedidos por Notificar al Afiliado y Repartidor</h2>
            <div id="compTabla">  </div>
        </div>      
    </div>  

    <!--SCRIPT DE CARGA - COMPONENTE TABLA----------------------------------------->  
    <script>
        $(document).ready(function(){
            $('#dimmer').dimmer('show');
        });

        window.onload = function CargaAutomatica(){
            reloadTable();
        }

        function reloadTable(){
            $.get("componentes/com_notificar_pedidos.php", function(data, status){
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#compTabla').html(data);
                
            });
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>

</body>


</html>