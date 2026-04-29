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
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">
    

    <script src="public/js/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <link rel="stylesheet" href="<?php echo constant("PATH"); ?>public/css/custom-page-order-delivered.css" />
    
    <title>USER LISTA DE PEDIDOS ENTREGADOS</title>
</head>


<body class="h-screen items-center justify-center">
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
                <h2 class="ui block header TituloCabecera">Lista de pedidos entregados</h2>
            </div>
            <div id="ComPedidosEntregados"> </div>
        </section>

        <footer>
            <?php include_once("views/footer.php"); ?>
        </footer>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <!--SCRIPT DE CARGA - COMPONENTE TABLA----------------------------------------->
    <script>
        $(document).ready(function() {
            $('#dimmer').dimmer('show');
        });

        window.onload = function CargaAutomatica() {
            reloadTable();
        }

        function reloadTable() {
            $.get("componentes/com_user_pedidos_entregados.php", function(data, status) {
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#ComPedidosEntregados').html(data);
            });
        }
    </script>
</body>

</html>