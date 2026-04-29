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
    <link rel="stylesheet" type="text/css" href="css/estilos_recibo_repartidor.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!--Libreria SWEET-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" />
    <title>Document</title>
</head>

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
            <h2 class="ui block header h2Titulo">Generar recibo de cancelación</h2>
            <!--CARGA EL COMPONENTE-->
            <div id="com_Recibo"> </div>
        </div>
    </div>

    <!--SCRIPT DE CARGA - COMPONENTE----------------------------------------->
    <script>
        window.onload = function CargaAutomatica() {
            reloadData();
        }

        $(document).ready(function() {
            $('#dimmer').dimmer('show');
        });


        function reloadData() {
            $.get("componentes/com_recibo_repartidor.php", function(data, status) {
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#com_Recibo').html(data);
            });
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>


</body>

</html>