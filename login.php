<?php
if (!isset($_SESSION)) {
    session_start();
}
if (isset($_SESSION["state"]) && $_SESSION["state"] == true) header('Location: ./'); // . getenv('HTTP_REFERER')

include('config/setting.php');
if (isset($_POST["usuario"]) && strlen($_POST["usuario"]) > 8) {

    $usuario = trim($_POST["usuario"]);
    $server = $_SERVER["SERVER_NAME"];
    $pass = ($_POST["password"]);
    $header = array('Content-Type: application/x-www-form-urlencoded');
    $body = array("server" => $server, "password" => $pass, "usuario" => $usuario);
    require("./src/class/curl.php");
    $curl = new newCurl();
    $response = $curl->curlPost(constant("PATHAPI") . 'v1/usuarios/login', $header, $body);
    //var_dump($response);
    if ($response["error"] == false) {
        $data = $response["data"];
        //session_start();
        $_SESSION["state"] = true;
        $_SESSION["user"] = $data[0]["correoElectronico"];
        $_SESSION["idUser"] = $data[0]["idUsuario"];
        $_SESSION["token"] = $response["token"];
        $_SESSION["dataUser"] = $data;
        if ($_REQUEST["return"] == "") header("location: ./");
        else return header("location: " . $_REQUEST["return"]);
    } else {
        session_destroy();
        echo $dataRes["error"];
        header("location: login.php?res=Datos incorrectos");
    }
}
//var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <title>Inicio de sesion</title>

    <style>
        .formLogin {
            width: 100%;
            padding: 1rem !important;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-content: space-between;
        }

        .formulario {
            background-color: #fff;
            margin: 0 auto;
            width: 100% !important;
            max-width: 35rem;
            border-radius: 0.3rem;
            padding: 1.3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>
</head>

<body>
    <?php
    include_once("views/menuLateral.php");
    ?>
    <div class="pusher">
        <?php if (isset($_GET["res"])) echo '<div id="respues ta" class="respuesta"><div style="">' . "<i>" . $_GET["res"] . "</i></div></div>"; ?>
        <header>
            <?php include_once("views/header.php"); ?>
        </header>

        <content>
            <section class="formLogin">
                <div class="formulario column centered">
                    <h2>Inicio de sesion</h2><br>
                    <form class="ui form centered" method="post" action="login.php">
                        <input type="hidden" name="return" value="<?php if (isset($_GET["return"])) echo $_GET["return"]; ?>">
                        <div class="required field">
                            <label>Correo o Celular</label>
                            <input type="text" name="usuario" id="usuario" placeholder="Correo o numero celular" required value="<?php if (isset($_GET["email"])) echo $_GET["email"]; ?>">
                        </div><br>
                        <div class="required field">
                            <label>Contraseña</label>
                            <input type="password" name="password" id="password" placeholder="Contraseña">
                        </div><br>
                        <div class="ui grid centered field">
                            <button class="ui red button">Iniciar sesion</button>

                        </div>
                    </form>
                    <?php if (isset($_GET["message"])) echo '<i style="color:red; text-align: left;">' . $_GET["message"] . "</i>"; ?>
                    <i></i>
                    <br>
                    ¿Olvidaste la contraseña? <a href="recuperar.cuenta.php">recuperala aquí</a><br>
                    <a href="registrarse.php" class="ui inverted green button ">Registrarse</a>
                </div>
            </section>
        </content>

        <footer>
            <?php include_once("./views/footer.php"); ?>
        </footer>
    </div>
    
    <script type="text/javascript">
        function menu() {
            $('.ui.labeled.icon.sidebar')
                .sidebar('toggle');
        }
    </script>
    
    <script>
        setTimeout(function() {
            document.getElementById('respuesta').style.display = "none";
        }, 4000);
    </script>
</body>

</html>