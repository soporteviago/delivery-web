<?php
//REQUIERE INICIAR SESION PARA ACCEDER AL MENU DE LA BARRA LATERAL IZQUIERDA
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr" >

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../../public/semantic/semantic.min.css">
    <script src="semantic/semantic.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.css">
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="./public/css/style.css"> <!--Estilos de la barra lateral-->

    <title>DASHBOARD</title>
</head>

<body >
    <?php //INSERTA EL DISEÑO DE LA BARRA LATERAL
    include_once("header.php");
    ?>

    <div class="pusher" style="min-height: 100% !important; background-color: #E8EFF8 !important;">
        <!-- FUNCIONA PARA MOSTRAR EL MENU LATERAL IZQUIERDO -->
        <!-- Animacion de precarga -->
        <div class="ui dimmer" id="dimmer">
            <div class="ui massive text loader">
                <h3>Cargando</h3>
            </div>
        </div>

        <div style="padding: 50px 50px 50px 50px;">

            <div class="container" style="display: flex; flex-wrap: wrap; justify-content: space-between;">
                <div class="Graph1" style="width: 100%;  padding: 1%; height: 300px; background-color: white; border: #E8EFF8 10px solid;">
                    <canvas id="myChart" style="width:100%; height: 100%;"></canvas>
                </div>

                <div class="Graph2" style="width: 48%; height: 400px; background-color: white; border: #E8EFF8 10px solid;">
                    
                </div>

                <div id="Graph3" style="width: 48%;  height: 400px; border: #E8EFF8 10px solid;">
                </div>

                <div class="Graph4" style="width: 48%; height: 400px; border: #E8EFF8 10px solid;">
                    
                </div>

                <div class="Graph5" style="width: 36%; text-align: center; height: 400px; font-size: 150%; display: flex; flex-direction: column; align-items: center; place-content: center; border: #E8EFF8 10px solid;">

                </div>

                <div class="Graph6" style="width: 100%; height: 250px; margin-top: 4%;">
                    <div id="Graph6" class="ui progress" style="height: 50px; margin-top: 2%; " data-value="26" data-total="50">
                        <div class="bar" style="height: 50px; background-color: #01F17A;">
                            <div class="progress" style="color: black; font-size: 120%;"></div>
                        </div>
                        <div class="label" style="font-size: 180%;">Meta de pedidos semanales</div>
                    </div>
                    
                    <div id="Graph7" class="ui progress" style="height: 50px; margin-top: 5%;" data-value="32" data-total="50">
                        <div class="bar" style="height: 50px; background-color: #16A7CC; ">
                            <div class="progress" style="color: black; font-size: 120%;"></div>
                        </div>
                        <div class="label" style="font-size: 180%;">Meta de pedidos mensuales</div>
                    </div>
                </div>

                <div id="Graph8" style="width: 48%;  height: 400px; border: #E8EFF8 10px solid;">
                </div>

            </div>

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
            $.get("componentes/com_estadistica1.php", function(data, status) {
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#myChart').html(data);
            });

            $.get("componentes/com_estadistica2.php", function(data, status) {
                $('.Graph2').html(data);
            });

            $(document).ready(function() {
                $.get("componentes/com_estadistica3.php", function(data, status) {
                    $('#Graph3').html(data);
                });
            });

            $(document).ready(function() {
                $.get("componentes/com_estadistica4.php", function(data, status) {
                    $('.Graph4').html(data);
                });
            });

            $.get("componentes/com_estadistica5.php", function(data, status) {
                $('.Graph5').html(data);
            });

            $(document).ready(function() {
                $('#Graph6')
                    .progress('increment')
                ;

                $('#Graph6').progress({
                    label: 'ratio',
                    text: {
                        ratio: '{value} de {total}'
                    }
                });

                $('#Graph7')
                    .progress('increment')
                ;

                $('#Graph7').progress({
                    label: 'ratio',
                    text: {
                        ratio: '{value} de {total}'
                    }
                });
            });

            $(document).ready(function() {
                $.get("componentes/com_estadistica8.php", function(data, status) {
                    $('#Graph8').html(data);
                });
            });

        }
    </script>


    <!--LIBRERIA DE LAS GRAFICAS-->
    <script src="https://canvasjs.com/assets/script/jquery.canvasjs.min.js"></script>
    <script src="https://canvasjs.com/assets/script/jquery-1.11.1.min.js"></script>
    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>
</body>

</html>