<?php
//REQUIERE INICIAR SESION PARA ACCEDER AL MENU DE LA BARRA LATERAL IZQUIERDA
if (!isset($_SESSION)) {
	session_start();
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.css">
  <link rel="stylesheet" href="css/estilos_listaRepartidor.css">
  <link rel="stylesheet" type="text/css" href="public/css/style.css"> <!--Estilos de la barra lateral-->

  <!--Libreria SWEET-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" />

  <title>ADM SOLICITUD REPARTIDOR</title>
</head>

<body>
  <?php //INSERTA EL DISEÑO DE LA BARRA LATERAL
		include_once("header.php");
	?>
  <div class="pusher" style="min-height: 100% !important;"> <!-- FUNCIONA PARA MOSTRAR EL MENU LATERAL IZQUIERDO -->
    <!-- Animacion de precarga -->
    <div class="ui dimmer" id="dimmer">
          <div class="ui massive text loader">
              <h3>Cargando</h3>
          </div>
    </div>

    <div class="" style="padding: 25px 25px 25px 25px;">
      <h2 class="ui block header TituloCabecera">Lista de solicitud de repartidores</h2>
      <div id="tablaSolicitudRepartidor" class="table-responsive"> </div>
    </div>
  </div>

  <!--SCRIPT DE CARGA - COMPONENTE TABLA----------------------------------------->  
  <script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.2.13/semantic.min.js"></script>
  <script>
        $(document).ready(function(){
            $('#dimmer').dimmer('show');
        });
        window.onload = function CargaAutomatica(){
            reloadTable();
        }
        function reloadTable(){
            $.get("componentes/com_solicitud_repartidor.php", function(data, status){
                $('#dimmer').dimmer('hide');
                $('#dimmer').remove();
                $('#tablaSolicitudRepartidor').html(data);
            });
        }
    </script>

  
</body>

</html>