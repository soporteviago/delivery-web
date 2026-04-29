<?php
if (!isset($_SESSION)) session_start();

//var_dump($_SESSION);
if ($_SESSION["state"] !== true) {
    session_destroy();
    header("location: login.php?return=perfil&res=No tiene los privilegios, inicie sesión");
}

include('config/setting.php');
$usuario = $_SESSION['dataUser'];

$resDirecciones = json_decode(file_get_contents('http://api.aqupe.com/v1/usuarios/direcciones/' . $_SESSION["token"]), true);

if (isset($resDirecciones['token']) && strlen($resDirecciones['token']) > 0) $_SESSION["token"] = $resDirecciones['token'];
$direcciones = $resDirecciones['data'];

?>
<html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="perfil, informacion, detalle, cuenta">
    <meta name="description" content="Perfil de usuario">
    <meta http-equiv="Content-Language" content="es">
    <meta name="robots" content="noindex">
    <meta name="googlebot-news" content="noindex">

    
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <meta property="og:title" content="Perfil">
	<meta property="og:type" content="website">
	<meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"]; ?>">
	<meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
	<meta property="og:description" content="Perfil de usuario">
	<meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />

    <title>Perfil</title>
    
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/grid.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/custom-page-profile.css">
    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
    
    <style>

    </style>
</head>

<body>
    <?php
    include_once("views/menuLateral.php");
    ?>
    <div class="pusher">
        <?php if (isset($_GET["res"])) echo '<div id="respuesta" class="respuesta"><div style="">' . "<i>" . $_GET["res"] . "</i></div></div>"; ?>
        <header>
            <?php include_once("views/header.php"); ?>
        </header>
        <content>
            <div class="profile">
                <div class="profile__menu">
                    <div class="ui secondary vertical pointing menu menu-perfil">
                        <a class="item active" onCLick="goUserData()" href="#mis datos">
                            Mis datos <i class="user circle icon"></i>
                        </a>
                        <a class="item" onclick="showModalPass()">
                            <i class="lock icon"></i>Cambiar contraseña
                        </a>
                        <a class="item" href="<?php echo constant("PATH"); ?>pedidos-en-proceso">
                            <i class="spinner loading icon"></i>Pedidos en Proceso
                        </a>
                        <a class="item" href="<?php echo constant("PATH"); ?>pedidos-recibidos">
                            <i class="clipboard check icon"></i>Historial
                        </a>
                        <a class="item" onClick="goAddress()" href="#direccion">
                            <i class="street view icon"></i>Direcciones
                        </a>
                        <a class="item" onClick="goAddress()" href="views/logout.php">
                            <i class="sign-out icon"></i>Cerrar sesión
                        </a>
                    </div>
                </div>

                <div class="container columnaCentrada paddingInline ">
                    <div class="container wrapper" style="background-color:#f8f8f8; border-radius:10px;">
                        <section class="pedidos">
                            <h3>Mis pedidos</h3>
                            <div class="centered grid-5-5 pedidos-estado bg-white--rounded">
                                <div class="btn-processing">
                                    <div>
                                        <img src="./public/img/en-proceso.gif" style="width:10rem">
                                    </div>
                                    <div class="title-estado">
                                        <h3 style="white-space: nowrap;">En proceso »»</h3>
                                    </div>
                                </div>
                                <div class="btn-delivered">
                                    <div class="">
                                        <img src="./public/img/entregado.gif" style="width:10rem">
                                    </div>
                                    <div class="title-estado">
                                        <h3 style="white-space: nowrap;"> Entregado »»</h3>
                                    </div>
                                </div>
    
                            </div>
                        </section>
    
                        <section class="datos">
                            <h3>Mis datos</h3><br>
                            <div class="ui form formDatosUsuario">
    
                                <div class="field">
                                    <label>Correo electronico</label>
                                    <?php echo $usuario[0]['correoElectronico']; ?>
                                    <input type="hidden" name="email" id="email" value="<?php echo $usuario[0]['correoElectronico']; ?>" readonly disabled>
                                    <input type="hidden" name="email" id="email" value="<?php echo $usuario[0]['correoElectronico']; ?>" readonly disabled>
                                </div>
                                <div class="field">
                                    <label>Numero de documento</label>
                                    <?php echo $usuario[0]['numeroDocumento']; ?>
                                    <input type="hidden" value="<?php echo $usuario[0]['numeroDocumento']; ?>" name="numeroDoc" id="numeroDoc" readonly>
                                </div>
                                <div class="fields">
                                    <div class="eight wide field">
                                        <label>Nombres</label>
                                        <input type="text" value="<?php echo $usuario[0]['nombres']; ?>" name="nombres" id="nombres" maxlength="25" class="cl edit" readonly>
                                    </div>
                                    <div class="eight wide field">
                                        <label>Apellidos</label>
                                        <input type="text" value="<?php echo $usuario[0]['apellidos']; ?>" name="apellidos" id="apellidos" maxlength="25" class="cl edit" readonly>
                                    </div>
                                </div>
                                <div class="fields">
                                    <div class="eight wide field">
                                        <label>Celular / Telefono</label>
                                        <input type="text" value="<?php echo $usuario[0]['celular']; ?>" name="celular" id="celular" maxlength="11" class="cl edit" readonly>
                                    </div>
                                    <div class="eight wide field">
                                        <label>Celular / Telefono alternativo</label>
                                        <input type="text" value="<?php echo $usuario[0]['telefono']; ?>" name="celular2" id="celular2" maxlength="11" class="cl edit" readonly>
                                    </div>
                                </div>
                                <div class="fields">
                                    <div class="field">
                                        <button class="ui black button btnPass" id="btnPass">Cambiar contraseña</button>
                                    </div>
                                    <div class="field" style="text-align:right">
                                        <button class="ui teal button btnEditar" onclick="edit();">Editar informacion</button>
                                        <button class="ui red button btnModificar " onclick="modificar();" style="display:none">Modificar informacion</button>
                                        <script>
                                            function edit() {
                                                $('.edit').prop('readonly', false);
                                                document.querySelector('#nombres').focus();
                                                document.querySelector('.btnModificar').style.display = 'block';
                                                document.querySelector('.btnEditar').style.display = 'none';
                                            }
                                        </script>
                                    </div>
                                </div>
                            </div>
                        </section>
    
                        <section class="direcciones">
                            <h3>Direcciones</h3>
                            <div class="autogrid lista_direcciones bg-white p-1 mx-auto">
                              <?php //include("views/direccion.php"); ?>
                              <div>
                                <button type="button" class="addAddress w-h-100 ui button">Nueva dirección</button>
                              </div>
                              <?php include_once("./views/address.php"); ?>
                              <?php //include("views/direccion.php"); ?>
                              <?php
                                foreach ($direcciones as $key => $val) {
                                    // echo $direciones;
                                    echo '<div class="item--direccion" style="">';
                                    echo '<div class="" >
                                        <i class="green map marker alternate icon"></i>
                                    </div>';
                                    echo '<div class="" >
                                        <h4>' . $val['nombre'] . '</h4>
                                        <p>' . $val['direccion'] . '</p>
                                        <p style="font-size: 0.7rem;">' . $val['referencia'] . '</p>
                                    </div>';
                                    echo '<div class="" >
                                        <a onclick="deleteAddress(' . $val['idDireccion'] . ')"><i class="grey trash alternate icon"></i></a>
                                    </div>';
                                    echo '</div>';
                                }
                                ?>
                            </div>
                         </section>
                         
                    </div>
               
                    <aside class="ui mini modal transition hidden modalInfo">
                        <div class="header" style="border: none !important">
                            Usuario
                        </div>
                        <div class="ui header content ">
                            <i class=" blue exclamation  circle icon"></i>
                            <p class="content" id="modalRespuesta"></p>
                        </div>
                        <div class="actions">
                            <div class="ui green approve button">
                                Aceptar
                            </div>
                        </div>
                    </aside>


                    <aside class="ui tiny test modal transition hidden modalPassword">
                        <div class="header">
                            Cambiar contrase&ntilde;a
                        </div>
                        <div class="content">
                            <div class="ui form">
                                <div class="field">
                                    <label>Contrase&ntilde;a actual</label>
                                    <input type="password" name="passwordOld" id="passwordOld" required>
                                </div>
                                <div class="field">
                                    <label>Nueva Contrase&ntilde;a </label>
                                    <input type="password" name="passwordNew" id="passwordNew" required onBlur="validarPass()">
                                </div>
                                <div class="field">
                                    <label>Repita la nuevaContrase&ntilde;a</label>
                                    <input type="password" name="passwordNewRepeat" id="passwordNewRepeat" required onBlur="validarPass()">
                                </div>
                            </div>
                        </div>
                        <div class="actions">
                            <div class="ui cancel button">
                                Cancelar
                            </div>
                            <div class="ui red ok right labeled icon button " onClick="modificarPassword();">
                                Cambiar contrase&ntilde;a
                                <i class="checkmark icon"></i>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </content>
        <?php include_once("./views/address.php"); ?>
        <footer>
            <?php include_once("./views/footer.php"); ?>
        </footer>
        <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
        <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
        <script>
            $(document).ready(function() {
                $('.btn-processing').click(function() {
                    location.href = "https://www.aqupe.com/pedidos-en-proceso";
                });
            });
            $(document).ready(function() {
                $('.btn-delivered').click(function() {
                    location.href = "https://www.aqupe.com/pedidos-recibidos";
                });
            });
        </script>

        <script>
            function modificar() {
                let nombres = document.getElementById('nombres').value;
                let apellidos = document.getElementById('apellidos').value;
                let celular = document.getElementById('celular').value;
                let telefono = document.getElementById('celular2').value;


                const data = new FormData();
                data.append('action', 'actualizarUsuario');
                data.append('nombres', nombres);
                data.append('apellidos', apellidos);
                data.append('celular', celular);
                data.append('telefono', telefono);

                fetch('./src/ajax/usuario.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.text())
                    .then(function(texto) {
                        const res = JSON.parse(texto);
                        $('#modalRespuesta').text(res['message']);
                        $('.modalInfo').modal('show');
                    })
                    .catch(function(err) {
                        console.log(err);
                    });
            }
        </script>

        <script>
            const btnPass = document.getElementById("btnPass");
            btnPass.addEventListener("click", function() {
                $('.modalPassword')
                    .modal('setting', 'closable', false)
                    .modal('show');
            });
            function showModalPass(){
                $('.modalPassword')
                    .modal('setting', 'closable', false)
                    .modal('show');
            }

            function validarPass() {
                let passwordNew = document.getElementById('passwordNew').value;
                let passwordNewRepeat = document.getElementById('passwordNewRepeat').value;
                if (passwordNew != passwordNewRepeat) {
                    document.getElementById('passwordNewRepeat').style.background = "#ffe9e7";
                    document.getElementById('passwordNewRepeat').style.border = "solid 1px red";
                    return false;
                } else {
                    document.getElementById('passwordNewRepeat').style.background = "white";
                    document.getElementById('passwordNewRepeat').style.border = "solid 1px #c8c8c8";
                    return true;
                }
            }
        </script>
        <script>
            function modificarPassword() {
                let passwordOld = document.getElementById('passwordOld').value;
                let passwordNew = document.getElementById('passwordNew').value;
                let passwordNewRepeat = document.getElementById('passwordNewRepeat').value;

                if (!validarPass()) {
                    console.log('contraseña no coincide' + passwordNew + '-' + passwordNewRepeat);
                    return false;
                }

                const data = new FormData();
                data.append('action', 'actualizarPassword');
                data.append('passwordOld', passwordOld);
                data.append('passwordNew', passwordNew);
                data.append('passwordNewRepeat', passwordNewRepeat);


                fetch('./src/ajax/usuario.php', {
                        method: 'POST',
                        body: data
                    })
                    .then(response => response.text())
                    .then(function(texto) {
                        const res = JSON.parse(texto);
                        //if(!res['error']){
                        $('#modalRespuesta').text(res['message']);
                        $('.modalInfo').modal('show');
                        //}
                        //$('.mini.modal').modal('show');
                        //console.log(res['token']);
                    })
                    .catch(function(err) {
                        console.log(err);
                    });
            }
        </script>

        <script>
        var listaItems = document.querySelectorAll(".menu-perfil a");
        listaItems.forEach(function(item) {
          item.addEventListener("click", function() {
            // Verificar si el elemento ya tiene la clase "active"
            if (!this.classList.contains("active")) {
              // Quitar la clase "active" de los otros elementos li
              listaItems.forEach(function(item) {
                item.classList.remove("active");
              });
              // Agregar la clase "active" al elemento li actual
              this.classList.add("active");
            }
          });
        });
        
        function goAddress(){
            const userData = document.querySelector(".datos");
            const address = document.querySelector(".direcciones");
            userData.style.display ="none";
            address.style.display ="block";
        }
        
        function goUserData(){
            const userData = document.querySelector(".datos");
            const address = document.querySelector(".direcciones");
            userData.style.display ="block";
            address.style.display ="none";
        }
        
        function showElementHidden() {
            if (window.innerWidth < 640) {
                const userData = document.querySelector(".datos");
                const address = document.querySelector(".direcciones");
                userData.style.display ="block";
                address.style.display ="block";
            }
        }
        window.addEventListener("resize", showElementHidden);
        </script>
    </div>
</body>
</html>