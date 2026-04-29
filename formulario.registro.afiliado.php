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
    $nombreComercial = $_REQUEST["nombreComercial"];
    $path = $_SERVER["DOCUMENT_ROOT"] . "/data/image/afiliados/";
    $resLogo = loadImage($_FILES['logo'], $path, $nombreComercial);
    if ($resLogo["error"] == true) return header("location: formulario.registro.afiliado.php?res=Error al cargar el logo");
    $resBanner = loadImage($_FILES['banner'], $path, $nombreComercial . ".banner");
    if ($resBanner["error"] == true) return header("location: formulario.registro.afiliado.php?res=Error al cargar el banner");
    $request["logo"] = $resLogo["message"];
    $request["banner"] = $resBanner["message"];
    //$request["idUsuario"] = $_SESSION["idUser"];
    $curl = new newCurl();
    $response = $curl->curlPost(constant('PATHAPI') . 'v1/afiliados/nuevaSolicitud', $header, $request);
    //echo($response);
    if (!$response["error"]) {
        return header("location: confirmacion.afiliado.php?res=" . $response["message"] . '&success=true&nombreComercial=' . $_REQUEST["nombreComercial"] . '&email=' . $_REQUEST["email"] . '&contacto=' . $_REQUEST["contacto"]);
    } else return header("location: formulario.registro.afiliado.php?res=Error: " . $response["message"]);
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
    <title>Formulario de nuevo afiliado</title>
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
                <h2>Solicitud de nuevo afiliado</h2>
                <form class="ui form" action="formulario.registro.afiliado.php" method="post" enctype="multipart/form-data">
                    <h3>Datos de usuario</h3>

                    <div class="field">
                        <label>Correo electronico<i class=" blue info circle icon link" data-content="El correo ya debe de estar registrado" data-variation="very wide"></i></label>
                        <input type="email" name="email" id="email" placeholder="correo electronico" value="<?php if (isset($_SESSION["user"])) echo $_SESSION["user"]; ?>" required>

                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Nombres y apellidos</label>
                            <input type="text" name="nombresApellidos" required autocomplete="off">
                        </div>
                        <div class="field">
                            <label>Telefonos de contacto</label>
                            <input type="text" name="contacto" required autocomplete="off">
                        </div>
                    </div>
                    <div class="ui divider"></div>
                    <h3>Datos empresa</h3>
                    <div class="field">
                        <label>Razon social</label>
                        <input type="text" name="razonSocial" placeholder="Razon social" required autocomplete="off">
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>RUC</label>
                            <input type="number" name="ruc" placeholder="numero ruc" required autocomplete="off" maxlength="11" min="10000000000" max="20999999999" pattern="[0-9]{11}">
                        </div>
                        <div class="field">
                            <label>Nombre comercial <i class=" blue info circle icon link" data-content="Se mostrara como nombre principal" data-variation="very wide"></i></label>
                            <input type="text" name="nombreComercial" placeholder="Nombre comercial" required autocomplete="off">
                        </div>
                    </div>
                    <div class="field">
                        <label for="">Rubro / Categoria</label>
                        <select name="categoria" id="categoria" required>
                            <option>Seleccione...</option>
                            <?php
                            foreach ($categorias as $key => $val) {
                                echo '<option value="' . $val["idCategoria"] . '">' . $val["categoria"] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="three fields">
                        <div class="field">
                            <label>Departamento</label>
                            <select name="departamento" id="departamento">
                                <option value="04">04-Arequipa</option>
                            </select>
                            <!-- <input type="text" name="shipping[first-name]" placeholder="First Name"> -->
                        </div>
                        <div class="field">
                            <label>Provincia</label>
                            <select name="provincia" id="provincia" required>
                                <option value="01">01-Arequipa</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Distrito</label>
                            <select name="distrito" id="distrito" required>
                                <option>Seleccione...</option>
                                <option value='01'>Arequipa</option>
                                <option value='02'>Alto Selva Alegre</option>
                                <option value='03'>Cayma</option>
                                <option value='04'>Cerro Colorado</option>
                                <option value='07'>Jacobo Hunter</option>
                                <option value='09'>Mariano Melgar</option>
                                <option value='10'>Miraflores</option>
                                <option value='12'>Paucarpata</option>
                                <option value='17'>Sachaca</option>
                                <option value='22'>Socabaya</option>
                                <option value='23'>Tiabaya</option>
                                <option value='26'>Yanahuara</option>
                                <option value='29'>José Luis Bustamante Y Rivero</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label>Direccion</label>
                        <input type="text" name="direccion" placeholder="direccion" required autocomplete="off">
                    </div>
                    <div class="field">
                        <label>Referencias</label>
                        <input type="text" name="referencias" placeholder="Referencias de ubicacion" required autocomplete="off">
                    </div>
                    <div class="two fields">
                        <div class="field required">
                            <label>Subir logo</label>
                            <i style="color: grey; font-size: 0.8rem;">Cargar imagenes con ancho aprox.: 400px,preferentemente con fondo blanco</i>
                            <input type="file" name="logo" id="logo" required>
                        </div>
                        <div class="field" style="min-height: 10rem;">
                            <div id="viewImg" class="imgLiquidFill" style="border-radius: 100%; width: 150px; height: 150px;overflow: hidden; margin: 0 auto; border: solid 1px #c0c0c0"></div>
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>Subir banner</label>
                            <i style="color: grey; font-size: 0.8rem;">Cargar imagenes con ancho min: 1000px</i>
                            <input type="file" name="banner" id="banner" required>
                        </div>
                        <div class="field" style="min-height: 10rem;">
                            <div id="viewBanner" class="imgLiquidFill" style="width: 250px; height: 150px;overflow: hidden; margin: 0 auto; border: solid 1px #c0c0c0"></div>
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
</body>

</html>