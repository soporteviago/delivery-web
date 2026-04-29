<?php
if (!isset($_SESSION)) {
    session_start();
}
include('config/setting.php');
include('src/class/curl.php');
include('src/class/client.php');
//acepta get con codigo de verificacion o tambien casillero para llevar
// se tiene 30 minutos para actuvar cuenta.
?>


<!DOCTYPE html>
<html lang="es-PE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<meta http-equiv="Content-Security-Policy" content="default-src 'self' data: gap: https://ssl.gstatic.com 'unsafe-eval'; style-src 'self' 'unsafe-inline'; media-src *; img-src 'self' data: content:;">-->
    <title>Confirmacion de registro</title>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">

    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    <style>
        content {
            display: flex;
            flex-flow: row nowrap;
            width: 100%;
            justify-content: center;
        }

        .formulario {
            width: 40rem !important;
            margin: 1rem;
            padding: 1.3rem;
            background-color: #fff;
            border-radius: 0.7rem;
            border: solid 1px #d1d1d1;
        }

        .formulario form {
            padding: 3rem 1rem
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
            <?php
            include_once("views/header.php");
            ?>
        </header>
        <content>
            <section id="" class="formulario">
                <form action="" class="column ui form">
                    <h1>Confirmar registro</h1>

                    <h3>Se le envio un correo a <a href="mailto:<?php echo $_GET["usuario"]; ?>"><?php echo $_GET["usuario"]; ?></a> con un enlace.</h3>


                    <h4>Dar un click en el enlace enviado para confirmar su cuenta</4>
                        <p>Recuerde que solo tiene 30 minutos</p>
                        <br>
                        <div class="field">
                            <?php
                            if (isset($_GET["cod_verifica"]) && isset($_GET["token"]) && isset($_GET["usuario"])) {
                            ?>
                                <input type="text" required name="codigo" id="codigo" value="<?php $code = (isset($_GET["cod_verifica"])) ? $_GET["cod_verifica"] : "";
                                                                                                echo $code; ?>" placeholder="Ingrese codigo">
                            <?php
                            } else {
                            ?>
                                <input type="text" required name="codigo" id="codigo" value="" placeholder="Ingrese codigo">
                            <?php
                            }
                            ?>

                            <i></i>
                        </div>
                        <div class="field">
                            <input type="hidden" name="token" id="token" value="<?php echo $_GET["token"]; ?>">
                            <input type="hidden" name="usuario" id="usuario" value="<?php echo $_GET["usuario"]; ?>">


                            <?php
                            echo '<button class="ui  red button" id="confirmar" href="#./">Confirmar</button>';
                            ?>
                            <a class="ui  green button" href="./">Ir al inicio</a>
                        </div>
                        <center><i id="responseFetch" style="display: none; font-size: 1.2rem;font-weight: bold; color:red"></i></center>
                </form>
                <script>
                    document.getElementById("confirmar").addEventListener("click", function(event) {
                        event.preventDefault();
                        let code = document.getElementById("codigo").value;
                        let usuario = document.getElementById("usuario").value;
                        let token = document.getElementById("token").value;

                        if (code == "" || usuario == '' || token == '') {
                            alert(Datos)
                        }

                        var myHeaders = new Headers();
                        myHeaders.append("Content-Type", "application/x-www-form-urlencoded");
                        myHeaders.append("Content-Type", "Authorization");
                        //myHeaders.append("token", token);

                        var urlencoded = new URLSearchParams();
                        urlencoded.append("email", usuario);
                        urlencoded.append("codigo", code);
                        urlencoded.append("token", token);
                        urlencoded.append("action", 'confirmarCuenta');

                        var requestOptions = {
                            method: 'POST',
                            headers: myHeaders,
                            body: urlencoded,
                            redirect: 'follow'
                        };
                        //let response ="---";
                        fetch("./src/ajax/usuario.php", requestOptions)
                            .then(response => response.text())
                            .then(function(result) {
                                console.log(result)
                                console.log("--------------------")

                                let response = JSON.parse(result);

                                if (!response.error) {
                                    //console.log("response.message"+response["message"]);
                                    setTimeout(function() {
                                        $('.ui.basic.modal').modal('show');
                                    }, 1500);

                                } else {

                                    document.getElementById("responseFetch").innerHTML = response["message"]
                                    document.getElementById("responseFetch").style.display = "block";

                                }
                            })
                            .catch(error => console.log('error', error));
                    });
                </script>
            </section>

            <aside class="ui basic modal">
                <div class="ui icon header">
                    <i class="check icon"></i>
                    Registro exitoso, felicidades!!
                </div>
                <div class="content">
                    <p>Registro exitoso, seras redireccionado para iniciar session</p>
                </div>
                <div class="actions">
                    <a href="login.php?email=">
                        <div class="ui red basic cancel inverted button">
                            <i class="angle right icon"></i>
                            Ir a AQUPE
                        </div>
                    </a>
                    <a href="login.php?email=">
                        <div class="ui green ok inverted button">
                            <i class="checkmark icon"></i>
                            Si
                        </div>
                    </a>

                </div>
            </aside>
        </content>
        <footer>
            <?php include_once("./views/footer.php"); ?>
        </footer>

    </div>

    <script type="text/javascript">
        function menu() {
            $('#menuSidebar').sidebar('setting', 'transition', 'push')
                .sidebar('toggle');
        }
    </script>
</body>

</html>