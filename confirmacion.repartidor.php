<?php
if (!isset($_SESSION)) {
    session_start();
}
include('config/setting.php');

if (!isset($_GET['res']) || !isset($_GET['email']) || !isset($_GET['nombres'])) {
    header('Location: ./formulario.registro.afiliado.php');
    // echo "false";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmacion de registro repartidor - AQUPE</title>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">

    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    <style>
        .bienvenida {
            display: flex;
            justify-content: center;
            padding: 1rem;
        }

        .mensaje {
            background-color: #fff;
            border-radius: 0.5rem;
            display: flex;
            justify-content: center;
            flex-flow: column nowrap;
            padding: 2rem;
            width: 700px;
            min-width: 21rem;
        }

        .mensaje>div {
            width: 100%;
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
    include_once("views/menuLateral.php");
    ?>
    <div class="pusher">
        <?php if (isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">' . "<i>" . $_GET["res"] . "</i></div>"; ?>
        <header>
            <?php include_once("views/header.php"); ?>
        </header>
        <content>
            <section class="bienvenida">
                <div class="mensaje">
                    <div style="text-align: center;">
                        <h2><?php echo strtoupper($_GET['nombres']) . "," ?> Ya recibimos tu solicitud</h2>
                    </div>
                    <div style="text-align: left;">
                        <br>
                        <h3>Gracias</h3>
                        <h4>Revisaremos tu solicitud a la brevedad.
                            <br>
                            Estaremos en comunicación via correo electronico <?php echo '<a href="#">' . strtolower($_GET['email']) . '</a>,'; ?> o por llamada <?php echo 'al ' . ($_GET['celular']) . ' - ' . $_GET['telefono']; ?>
                            <br>
                            -Si el correo <?php echo '<a href="#">' . strtolower($_GET['email']) . '</a>,'; ?> aun no esta registrado en <a href="https://www.aqupe.com">www.aqupe.com</a>, procede a registrarlo <a class="ui green inverted small button" href="./registrarse.php">AQUI</a>

                        </h4>
                        Alguna duda o consulta, <a class="ui  small button" href="dudas.consultas.php">AQUI</a>
                        <br><br>
                        Deseas contactarnos <a class="ui small button" href="contacto.php">ir a Contacto</a>
                    </div>
                    <div>

                    </div>
                    <div>
                        <br>
                        <br>
                        <a href="./" class="ui big red button">Ir a la pagina principal</a>
                    </div>
                </div>
            </section>

        </content>

        <footer>
            <?php include_once("./views/footer.php"); ?>
        </footer>
    </div>

    <script>
        setInterval(function() {
            document.getElementById("respuesta").style.display = "none";
        }, 4000);
    </script>
</body>

</html>