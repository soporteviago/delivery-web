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
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.css">

    <link rel="stylesheet" type="text/css" href="public/css/style.css">
    <title>Buscar Pedido</title>
</head>

<style>
    .pusher {
        background: linear-gradient(-45deg, #E4E7EC, #E1E6EA, #CAD1D5, #BCC2C3);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite; 
    } 

    .h2Titulo {
        text-align: center;
        background: linear-gradient(80deg, transparent 10%, #E4E7EC, #E1E6EA, #E4E7EC, transparent) !important;
        border: 0 !important;
        text-shadow: #D1F9F8 1px 1px !important;
    }

    @keyframes gradient {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    } 

    .ui.input input {
        box-shadow: -1px 3px black;
    }
</style>

<body>

    <?php //INSERTA EL DISEÑO DE LA BARRA LATERAL
    include_once("header.php");
    ?>

    <div class="pusher" style="min-height: 100% !important;">
        <!-- FUNCIONA PARA MOSTRAR EL MENU LATERAL IZQUIERDO -->
        <!--Animacion de precarga-->
        <div class="ui dimmer" id="dimmer">
            <div class="ui massive text loader">
                <h3>Cargando</h3>
            </div>
        </div>

        <div class="container" style="padding: 25px 25px 25px 25px;">
            <h2 class="ui block header h2Titulo">Busqueda de Pedido</h2>
            <div id="comBusquedaPedido"> </div>
            <!--CARGA EL COMPONENTE TABLA-->
        </div>
    </div>

    <!--SCRIPT DE CARGA - COMPONENTE TABLA----------------------------------------->
    <script>
        $(document).ready(function() {
            $('#dimmer').dimmer('show');
        });

        window.onload = function CargaAutomatica() {
            reloadTable();
        }

        function reloadTable() {
            $.get("componentes/com_buscar_pedido.php", function(data, status) {
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#comBusquedaPedido').html(data);
            });
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>

</body>

</html>