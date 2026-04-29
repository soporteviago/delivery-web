<?php
if (!isset($_SESSION)) {
    session_start();
}
include('config/setting.php');
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="public/js/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.css">
    <link rel="stylesheet" href="css/estilos_users.css" />

    <!--Libreria SWEET-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" />

    <!--Integracion de cabecera y Footer-->
    <script src="public/js/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="public/css/all.css">

    <title>USER LISTA DE PEDIDOS EN PROCESO</title>
</head>

<body>
    <?php
    include_once("views/menuLateral.php");
    ?>
    <div class="pusher" style="display: grid; min-height: 100vh; grid-template-rows: auto 1fr auto;">
        <header>
            <?php include_once("views/header.php"); ?>
        </header>

        <!-- Animacion de precarga -->
        <section class="ui dimmer" id="dimmer">
            <div class="ui massive text loader">
                <h3>Cargando</h3>
            </div>
        </section>

        <section>
            <div class="bg-5">
                <h2 class="ui block header TituloCabecera">Lista de pedidos en proceso</h2>
            </div>
            <div id="CardPedidosEnProceso"> </div>
        </section>

    </div>

    <footer>
        <?php include_once("views/footer.php"); ?>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>

    <!--SCRIPT DE CARGA - COMPONENTE TABLA----------------------------------------->
    <script>
        $(document).ready(function() {
            $('#dimmer').dimmer('show');
        });

        window.onload = function CargaAutomatica() {
            reloadTable();
        }

        function reloadTable() {
            $.get("componentes/com_user_pedido_en_proceso.php", function(data, status) {
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#CardPedidosEnProceso').html(data);
            });
        }
    </script>
</body>

</html>