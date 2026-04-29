<?php
if (!isset($_SESSION)) {
    session_start();
}

/*if(!isset($_SESSION["state"]) || $_SESSION["state"]==false ||  $_SESSION["state"]==null){
    session_destroy();
    //echo '<script>alert("Debe iniciar sesión para poder llenar la solicitud")</script>';
	return header("location: login.php?res=Debe iniciar sesion para poder llenar la solicitud&return=formulario.registro.afiliado.php");
}*/

include('config/setting.php');
include('src/class/image.php');
include('src/class/mailer.php');
include('src/class/curl.php');

if (isset($_POST["submit"])) {
    $header = array('Content-Type: application/x-www-form-urlencoded');
    $request = $_REQUEST;
    //print_r($request);
    $curl = new newCurl();
    $response = $curl->curlPost(constant('PATHAPI') . 'v1/repartidor/nuevaSolicitud', $header, $request);
    //print_r($response);
    if (!$response["error"]) {
        return header("location: confirmacion.repartidor.php?res=" . $response["message"] . '&success=true&nombres=' . $_REQUEST["nombres"] . '-' . $_REQUEST["apellidos"] . '&email=' . $_REQUEST["email"] . '&celular=' . $_REQUEST["celular"] . '&telefono=' . $_REQUEST["telefono"]);
    } else return header("location: formulario registro repartidor.php?res=Error: " . $response["message"]);
}

$categorias = "";
if (!defined("CATEGORIAS")) {
    $resCategorias = json_decode(file_get_contents(constant('PATHAPI') . "v1/public/categorias"), true);
    if (isset($resCategorias["error"]) && $resCategorias["error"] == false) {
        $categorias = $resCategorias["data"];
        define("CATEGORIAS", $categorias);
    }
} else $categorias = constant("CATEGORIAS");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de nuevo repartidor</title>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">

    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    
    <meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />
	
    <style>
        content {
            display: flex;
            flex-flow: row nowrap;
            width: 100%;
            justify-content: center;
        }

        .formulario {
            width: 50rem !important;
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
    <?php include_once("views/menuLateral.php");  ?>
    <div class="pusher">
        <?php if (isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">' . "<i>" . $_GET["res"] . "</i></div>"; ?>
        <header>
            <?php
            include_once("views/header.php");
            ?>
        </header>
        <content>

            <section class="formulario">
                <h2>Solicitud de nuevo repartidor</h2>
                <form class="ui form" action="formulario registro repartidor.php" method="post" enctype="multipart/form-data">
                    <h3>Datos de usuario</h3>

                    <div class="field">
                        <label>Correo electronico<i class=" blue info circle icon link" data-content="El correo ya debe de estar registrado" data-variation="very wide"></i></label>
                        <input type="email" name="email" id="email" placeholder="correo electronico" required>

                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Nombres</label>
                            <input type="text" name="nombres" required autocomplete="off">
                        </div>
                        <div class="field">
                            <label>Apellidos</label>
                            <input type="text" name="apellidos" required autocomplete="off">
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Celular</label>
                            <input number="text" name="celular" required autocomplete="off">
                        </div>
                        <div class="field">
                            <label>Telefono</label>
                            <input type="text" name="telefono" required autocomplete="off">
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Tipo documento</label>
                            <select name="tipoDocumento" id="" required>
                                <option> Seleccione...</option>
                                <option value="dni">DNI</option>
                                <option value="ce">Carnet de extranjeria</option>
                                <option value="ot">Otros</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Numero de documento</label>
                            <input type="text" name="numeroDocumento" required autocomplete="off">
                        </div>
                    </div>
                    <div class="field">
                        <label>Direccion</label>
                        <input type="text" name="direccion" placeholder="direccion" required autocomplete="off">
                    </div>
                    <div class="field">
                        <label>Licencia de conducir<i class=" blue info circle icon link" data-content="Obligatorio en caso el vehiculo sea automovil o motocicleta" data-variation="very wide"></i></label>
                        <input type="text" name="licencia" placeholder="Licencia de conducir" autocomplete="off">
                    </div>
                    <div class="ui divider"></div>
                    <h3>Datos del vehiculo</h3>
                    <div class="two fields">

                        <div class="field">
                            <label for="">Tipo de vehiculo</label>
                            <select name="tipoVehiculo" id="" required>
                                <option>Seleccione...</option>
                                <option value="moto">Motocicleta</option>
                                <option value="auto">Automovil</option>
                                <option value="´bici">Bicicleta</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Matricula / placa </label>
                            <input type="text" name="matricula" placeholder="matricula" autocomplete="off">
                        </div>
                    </div>
                    <div class="two fields">

                        <div class="field">
                            <label>Marca</label>
                            <input type="text" name="marca" placeholder="Marca" required autocomplete="off">
                        </div>
                        <div class="field">
                            <label>Año</label>
                            <input type="text" name="anio" placeholder="año" required autocomplete="off">
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Modelo</label>
                            <input type="text" name="modelo" placeholder="Modelo" required autocomplete="off">
                        </div>
                        <div class="field">
                            <label>Color</label>
                            <input type="text" name="color" placeholder="Color" required autocomplete="off">
                        </div>
                    </div>
                    <div class="field">
                        <input class="ui red button" type="submit" name="submit" value="Enviar">

                    </div>
                </form>
            </section>
        </content>
        <footer>
            <?php include_once("./views/footer.php"); ?>
        </footer>
    </div>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/notify.min.js"></script>
    <script>
        document.getElementById("email").addEventListener("blur", myFunction);

        function myFunction() {
            let email = document.getElementById("email").value;
            var xhr = new XMLHttpRequest();
            xhr.withCredentials = true;
            xhr.overrideMimeType("application/json");
            xhr.addEventListener("readystatechange", function() {
                if (this.readyState === 4) {
                    let response = JSON.parse(this.responseText);
                    if (!response['error']) {
                        $.notify("Este correo ya esta registrado, si le pertenece continue con el registro, \n de lo contrario cambie el correo.", {
                            blur: 0.2,
                            delay: 0,
                            color: "#fff",
                            background: "#D44950"
                        });
                    } //else $("#email").notify("correo nuevo", {delay: 2,blur: 0.2});
                    console.log(response['message']);
                }
            });

            xhr.open("GET", "https://api.aqupe.com/v1/usuarios/checkEmail/" + email);

            xhr.send();
        }
    </script>
    <script>
        document.getElementById("logo").onchange = function(e) {
            let reader = new FileReader();
            reader.readAsDataURL(e.target.files[0]);
            reader.onload = function() {
                let preview = document.getElementById('viewImg'),
                    image = document.createElement('img');
                image.src = reader.result;
                preview.innerHTML = '';
                preview.append(image);
                $(".imgLiquidFill").imgLiquid();
            };
        }
    </script>
    <script>
        document.getElementById("banner").onchange = function(e) {
            let reader = new FileReader();
            reader.readAsDataURL(e.target.files[0]);
            reader.onload = function() {
                let preview = document.getElementById('viewBanner'),
                    image = document.createElement('img');
                image.src = reader.result;
                preview.innerHTML = '';
                preview.append(image);
                $(".imgLiquidFill").imgLiquid();
            };
        }
    </script>
    <script>
        $('.icon.link')
            .popup({
                inline: true
            });
    </script>
    <script>
        setTimeout(function() {
            document.getElementById("respuesta").style.display = "none";
        }, 4000);
    </script>
</body>

</html>