<?php
include('config/setting.php');

?>
<!DOCTYPE html>
<html lang="es-PE">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - AQUPE</title>
    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    
    <meta name="theme-color" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: light)" content="#EC2A1A" />
	<meta name="theme-color" media="(prefers-color-scheme: dark)" content="#EC2A1A" />
	
    <style>
        content {
            background-color: #fff;
        }

        content>div {
            width: 100%;
            padding: 0.5rem;
        }

        .list {
            width: 1000%;
            background-color: #fff;
            border-radius: 0.3rem;
            display: flex;
            flex-flow: row wrap;
            align-items: flex-start;
            justify-content: space-around;
            gap: 1rem;
            margin: 0rem auto;
        }

        .title {
            font-size: 1.2rem !important;
        }

        .segment,
        .steps {
            width: 80% !important;
        }

        .segment3 {
            min-height: 500px;
        }

        .required {
            color: red
        }

        .formulario {
            padding: 1rem;
            border: solid 1px #c5c5c5;
            border-radius: .5rem;
            text-align: left;
        }

        .contactBanner {
            width: 100%;
            background-image: linear-gradient(to right, rgba(255, 0, 0, 0), rgba(255, 0, 0, 1));
            height: 8rem;
        }

        @media only screen and (max-width: 600px) {}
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
            <section class="contactBanner">

            </section>
            <section class="ui row equal width center aligned padded grid">
                <div class="row">
                    <div class=" column" style="background-color:#EEEEEE">
                        
                        <h1>Siguenos</h1><br>

                        <img src="public/img/fb.png" style="margin-left:30px" width="80px" height="80px">
                        <img src="public/img/whatsapp.png" style="margin-left:30px" width="80px" height="80px">

                        <br>
                        <h2>© 2022 Politica privacidad </h2>
                    </div>
                    <div class=" column" style="background-color:#EEEEEE">
                        <div class="formulario">

                            <div class="ui form">
                                <h3>Llene el formulario</h3>

                                <div class="field">
                                    <label>Nombres <i class="required">*</i></label>
                                    <input type="text" name="nombres" id="nombres" placeholder="Ingrese su nombre" required autocomplete="off">
                                </div>

                                <div class=" fields">
                                    <div class="field six wide">
                                        <label>Telefono <i class="required">*</i></label>
                                        <input type="text" name="celular" id="celular" placeholder="Ingrese su celular" required autocomplete="off" required maxlength="10">
                                    </div>
                                    <div class="field ten wide">
                                        <label>Correo electronico <i class="required">*</i><i class=" blue info circle icon link" data-content="El correo ya debe de estar registrado" data-variation="very wide"></i></label>
                                        <input type="email" name="email" id="email" placeholder="correo electronico" required maxlength="35">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Asunto <i class="required">*</i></label>
                                    <input type="text" name="asunto" placeholder="Asunto" id="asunto" placeholder="Ingrese el asunto " required autocomplete="off" maxlength="30">
                                </div>

                                <div class="field">
                                    <label>Detalle de reclamación y pedido <i class="required">*</i></label>
                                    <textarea required name="mensaje" id="mensaje" placeholder="Ingrese su mensaje " maxlength="500" rows="2"></textarea>
                                </div>
                                <div class="field">
                                    <center>
                                        <div class="g-recaptcha" data-sitekey="6LdvXBkiAAAAANz8J1nl7Q2dRQZiCSPP0wdSn1wS" data-callback="correctCaptcha"></div>
                                    </center>
                                </div>
                            </div>
                            <br>
                            <div class="field">
                                <button class="ui  green button" id="btnEnviar" onclick="Reclamonew()">Registrar</button>
                            </div>
                            <br>

                        </div>
                    </div>
                </div>
                <!-- position: absolute left, top  -->
                <div class="ui message msgCaptcha" style="display: none">
                    <div class="header" style="color:#FF0000">
                        Formulario de contacto
                    </div>
                    <p style="color:#FF0000">No se pudo validar</p>
                </div>

                <div class="ui message msgContacto" style="display: none">
                    <div class="header" style="color:#FF0000">
                        Formulario de contacto
                    </div>
                    <p style="color:#FF0000">No se registraron los datos, Verifique los datos enviados</p>
                </div>
                <div class="ui message msgContactoSuccess" style="display: none">
                    <div class="header" style="color:#228B22">
                        <center>Formulario de contacto</center>
                    </div>
                    <p style="color:#228B22">Tu solicitud fue registrada de forma correcta, nos pondremos en contacto a la brevedad, gracias</p><br>
                    <center><img src="public/img/check2.jpg" width="80px" height="80px"></center><br>
                </div>
            </section>
        </content>
        <footer>
            <?php include_once("./views/footer.php"); ?>
            <?php include_once("./views/item.php"); ?>
        </footer>
    </div>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    <script type="text/javascript"></script>
    
    <script>
        var captcha;
        var correctCaptcha = function(response) {
            captcha = response;
        };

        function Reclamonew() {
            const recaptcha = grecaptcha.getResponse();
            if (recaptcha.length == 0) {
                document.querySelector(".msgCaptcha").style.display = "block";
                return false;
            }

            //const recaptcha = grecaptcha.getResponse();//correctCaptcha;//$('[name=g-recaptcha-response]').val();
            const nomb = document.getElementById("nombres").value
            const cel = document.getElementById("celular").value
            const emal = document.getElementById("email").value
            const asun = document.getElementById("asunto").value
            const mens = document.getElementById("mensaje").value


            const data = new FormData();

            data.append('action', 'nuevocontacto2');
            data.append('g-recaptcha-response', recaptcha);
            data.append('nombres', nomb);
            data.append('celular', cel);
            data.append('email', emal);
            data.append('asunto', asun);
            data.append('mensaje', mens);


            fetch('./src/ajax/formulariocontactos.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.text())
                .then(function(respuesta) {
                    //console.log(respuesta);
                    //console.log(respuesta);
                    const res = JSON.parse(respuesta);

                    if (!respuesta['error']) {
                        document.querySelector(".msgContactoSuccess").style.display = "block";
                        setTimeout(function() {
                            location.href = 'https://www.aqupe.com';
                        }, 4000);
                        //document.querySelector(".msgContacto").style.display="block";


                        //document.getElementById("respuesta").value = respuesta['message'];
                        /*$('#modalRespuesta').text(res['message']);
                        $('.modalInfo').modal('show');*/
                    } else {
                        document.querySelector(".msgContacto").style.display = "block";
                        setTimeout(function() {
                            document.querySelector(".msgContacto").style.display = "none";
                        }, 3000);
                    }
                    //$('.mini.modal').modal('show');
                    //console.log(res['token']);
                })
                .catch(function(err) {
                    console.log(err);
                });
        }
    </script>

</body>

</html>