<?php
if (!isset($_SESSION)) {
  session_start();
}
include("../config/setting.php");
if (!isset($_SESSION["adminState"]) || $_SESSION["adminState"] == false ||  $_SESSION["adminState"] == null) {
  session_destroy();
  header("location: sign.php?res=No tiene los privilegios, inicie sesi��n");
}

?>
<!DOCTYPE html>
<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <script type="text/javascript" src="../../public/semantic/semantic.min.js"></script>
  <link rel="stylesheet" type="text/css" href="../../public/semantic/semantic.min.css">
  <link rel="stylesheet" type="text/css" href="./public/css/style.css">'

  <style>
    /* * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      max-width: 1500px;
      min-height: 100vh;
      background-color: #E8FAFB;
      margin: 0 auto;
    } */


    .menu__content {
      display: flex;
      flex-wrap: wrap;
      max-width: 100%;
      height: 420px;
      padding: 0;
      margin: 0;
    }

    .menu__option {
      display: flex;
      flex-basis: 33%;
      width: 100%;
      height: 100%;
      border-radius: 15%;
      overflow: hidden;
      flex-flow: column;
      position: relative;
      align-items: center;
      scale: 1;
      transition: all 0.6s linear;
    }

    .image__background {
      width: 100%;
      height: 420px;
      border-radius: inherit;

      scale: 0.8;
      filter: hue-rotate(10deg) brightness(1) drop-shadow(2px 4px 6px black);
    }

    .button__option {
      position: absolute;
      border: none;
      width: 75%;
      height: 15%;
      font-size: 1.3vw;
      font-weight: bold;
      bottom: 45%;
      cursor: pointer;
      border-radius: 5%;

      background: linear-gradient(to right, transparent, grey, transparent);
      scale: 1;
      color: white;
      /* filter: drop-shadow(-2px 4px 6px black); */

      /* transform: perspective(500px) ;
            text-shadow: 6px 3px 2px rgba(0, 0, 0, 0.2);
            box-shadow: 2px 0 0 5px rgba(0, 0, 0, 0.2); */
    }

    .menu__option:hover {
      scale: 1.15;
      filter: hue-rotate(186deg) brightness(0.9);
      transition: all 0.6s linear;
      cursor: pointer;
    }

    .pusher{background-color: #E8FAFB !important;}
    body{background-color: #E8FAFB !important;}
  </style>
</head>

<body class="fondo--color">
  <?php
  include_once("header.php");
  ?>
  <div class="pusher">
    <!-- <?php echo 'token:' . $_SESSION["adminToken"];
    print_r($_SESSION);
    ?> -->
    <div class="menu__content">
      <div class="menu__option menu__option--pedidos">
        <img class="image__background" src="./img/img_pedido.jpg">
        <button class="button__option">Pedidos</button>
      </div>
      <div class="menu__option menu__option--estadistica">
        <img class="image__background" src="./img/img_estadistica2.jpg">
        <button class="button__option">Estadisticas</button>
      </div>
      <div class="menu__option menu__option--repartidores">
        <img class="image__background" src="./img/img_repartidor.PNG">
        <button class="button__option">Repartidores</button>
      </div>
      <div class="menu__option menu__option--productos">
        <img class="image__background" src="./img/img_productos.jpg">
        <button class="button__option">Productos</button>
      </div>
      <div class="menu__option menu__option--administracion">
        <img class="image__background" src="./img/img_administracion.png">
        <button class="button__option">Administración</button>
      </div>
      <div class="menu__option menu__option--afiliados">
        <img class="image__background" src="./img/img_afiliados.png">
        <button class="button__option">Afiliados</button>
      </div>
    </div>

  </div>

  <script>
        $(document).ready(function() {
        });
        
        $(".menu__option--estadistica").click(function(){
            window.location.href = "adm_dashboard.php"
        });
        
    </script>
  <script type="text/javascript" src="public/js/admin.js"></script>
</body>

</html>

