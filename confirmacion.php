<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');
if (!isset($_SESSION)) {
    session_start();
}
include("config/setting.php");
require_once('src/class/encriptar.php');
//var_dump($_SESSION);
$pedido = $_GET['pedido'];
$medioPago = $_GET['medioPago'];
$coo = $_GET['coo'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmacion de pedido</title>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <style>
        .contenedor {
            display: flex;
            flex-flow: column nowrap;
            justify-content: center;
            background-color: #fff;
            padding: 1rem;
        }

        .mensaje {
            width: 90%;
            max-width: 700px;
            border: solid 1px #c7c7c7;
            border-radius: 1rem;
            padding: .9rem;
            margin: 0 auto;
        }

        .check {
            text-align: center;
            margin: 0 auto;
        }

        .action {
            text-align: center;
        }

        .action>button {
            margin: 0.3rem !important;
        }

        .contacto {
            margin: 0 auto;
            text-align: left;
        }

        .contacto h4 {
            margin: 0.4rem 1rem;
        }

        .direccion {
            max-width: 700px;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <?php
    include_once("views/menuLateral.php");
    ?>
    <div class="pusher">
        <header>
            <?php
            include_once("views/header.php");
            ?>
        </header>
        <content>
            <section class="contenedor">
                <div class="mensaje">
                    <h2>Numero de pedido: <?php echo $pedido; ?></h2>

                    <div class="check">
                        <i class="huge check icon"></i>
                    </div>
                    <?php
                    if ($medioPago == 'yape') {
                        echo '<h2>Tu pedido fue generado</h2>';
                        echo '<h3>Medio de pago: <img src="public/img/Yape aqupe icon.png" style="width:4rem"></h3>';
                        echo '<h4>Una vez hecho el pago, comunicate con nosotros al  <a target="_bank" style="color:#027bdc !important; text-decoration: underline" href="https://api.whatsapp.com/send?phone=51' . constant('whatsapp') . '&text=Hola%2C%20quiero%20confirmar%20el%20pago%20de%20mi%20pedido%20"' . $pedido . '>Whatsapp <i class="large whatsapp square green icon"> </i>' . constant('whatsapp') . '</h4></a>';
                    } elseif ($medioPago == 'efectivo') {
                        echo '<h2>Tu pedido fue confirmado</h2>';
                    }
                    ?>
                    <div class="direccion">
                        <div id="spinner">
                            <div>
                                <img src="http://www.ajaxload.info/images/exemples/25.gif" />
                            </div>
                        </div>
                        <h3>Direccion de entrega:</h3>
                        <iframe scrolling="no" marginheight="0" onload="document.getElementById('spinner').style.display='none';" marginwidth="0" src="https://maps.google.com/maps?width=100%25&amp;height=300&amp;hl=es&amp;q=<?php echo $coo; ?>+(Mi%20nombre%20de%20egocios)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" width="100%" height="300" frameborder="0"></iframe>
                    </div>


                </div>


                <div class="action">
                    <button class="ui blue button">Ir a Mis pedidos</button>
                    <button class="ui red button">Continuar comprando</button>
                </div>
                <div class="contacto">
                    <h3>Resuelve tus dudas o consultas </h3>
                    <h4>- <i class="inverted whatsapp green icon"> </i>Whatasapp <?php echo constant('whatsapp'); ?></h4>
                    <h4>- <i class="phone icon"></i> Telefono: <?php echo constant('telefono'); ?></h4>
                    <h4>- <i class="envelope outline icon"></i> </i> contacto@aqupe.com</h4>

                </div>
            </section>
        </content>

        <footer>
            <?php include_once("./views/footer.php"); ?>
        </footer>
    </div>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
</body>

</html>