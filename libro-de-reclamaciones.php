<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

include("config/setting.php");
//$idProducto = trim($_GET["id"]);
//$producto = trim($_GET["producto"]);
//$resProveedor = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getAfiliado/1"),true);
//$resItem = json_decode(file_get_contents(constant("PATHAPI")."v1/public/getItemDetalle/".$idProducto),true);
//$item = $resItem['data'];
//$resProveedorDir = json_decode(file_get_contents(constant("PATHAPI")."v1/afiliado/direccion/".$idProveedor),true);
//print_r($resProveedorDir);
/*$proveedor = "";
    if($resProveedor["error"] == false){
        $proveedor = $resProveedor["data"];
    }else{
        echo constant("PATHAPI")."v1/public/getAfiliado/".$idProveedor;
    }*/

?>
<!DOCTYPE html>
<html lang="es-PE">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="reclamo, inconveniente, peticion, terminos, conceptos, información">
    <meta name="description" content="Libro de reclamaciones">
    <meta http-equiv="Content-Language" content="es">
    <meta name="robots" content="index">
    <meta name="googlebot-news" content="index">

    <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="assets/icon-logo.png" type="image/x-icon">

    <meta property="og:title" content="Libro de reclamaciones">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]; ?>">
    <meta property="og:image" content="https://www.aqupe.com/assets/aqupe-logo.png">
    <meta property="og:description" content="Solicitud de reclamación por inconvenientes">

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">
    <link rel="stylesheet" type="text/css" href="public/css/custom-page-complaints-book.css">
    <title>Libro de reclamaciones - AQUPE</title>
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
            <div class="complaints-book">
                <div class="container wrapper">
                    <section class="list">
                        <div class="ui three top  steps">
                            <div class="active step" id="step1">
                                <i class="user outline icon"></i>
                                <div class="content">
                                    <div class="title">DATOS DE RECLAMANTE</div>
                                    <div class="description">Los datos ingresados serviran para comunicarnos </div>
                                </div>
                            </div>
                            <div class="disabled  step" id="step2">
                                <i class="payment icon"></i>
                                <div class="content">
                                    <div class="title">DETALLE DEL RECLAMO</div>
                                    <div class="description">Describa su reclamo</div>
                                </div>
                            </div>
                            <div class="disabled step" id="step3">
                                <i class="info icon"></i>
                                <div class="content">
                                    <div class="title">Confirm Order</div>
                                    <div class="description">Detalle del reclamo</div>
                                </div>
                            </div>
                        </div>

                        <div class="ui attached segment segment3">
                            <div class="contentRespuesta">
                                <center>
                                    <h4>Tu reclamo fue registrado</h4>
                                </center>
                                <center><img src="public/img/check.jpg" width="100px" height="100px"></center>
                                <center>
                                    <h3>Numero de reclamo: </h3>
                                </center>
                                <center>
                                    <h3 id="respuestaReclamo"></h3>
                                </center>
                            </div>
                        </div>
                        <div class="ui attached segment segment2">
                            <form class="ui form" id="formReclamo" onsubmit="return false;" enctype="multipart/form-data">
                                <div class="inline fields">
                                    <label>Tipo de reclamaci��n</label>
                                    <div class="field">
                                        <div class="ui radio checkbox">
                                            <input type="radio" name="reclamo" value="Queja" required>
                                            <label>Queja</label>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <div class="ui radio checkbox">
                                            <input type="radio" name="reclamo" value="Reclamo" required>
                                            <label>Reclamo</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="inline fields">
                                    <label>Tipo de bien</label>
                                    <div class="field">
                                        <div class="ui radio checkbox">
                                            <input type="radio" name="bien" value="Producto" required>
                                            <label>Producto</label>
                                        </div>
                                    </div>
                                    <div class="field">
                                        <div class="ui radio checkbox">
                                            <input type="radio" name="bien" value="Servicio" required>
                                            <label>Servicio</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Detalle de reclamaci��n y pedido</label>
                                    <textarea required name="detalle" id="detalle" placeholder="Maximo 500 caracteres" maxlength="500" rows="2"></textarea>
                                </div>
                                <h4 class="ui dividing header">Adjuntar video, audio, documento o imagen adicionales (opcional)</h4>
                                <div class="inline fields">
                                    <div class="five wide field">

                                        <input type="file" name="archivo1" id="archivo1" class="ui grey button" accept=".jpg, .png, .jpeg, .pdf, .docx , .doc" onchange="ValidateSize(this);">
                                    </div>
                                    <div class="five wide field">

                                        <input type="file" name="archivo2" id="archivo2" class="ui grey button" accept=".jpg, .png, .jpeg, .pdf, .docx , .doc" onchange="ValidateSize(this);">
                                    </div>
                                    <div class="five wide field">

                                        <input type="file" name="archivo3" id="archivo3" class="ui grey button" accept=".jpg, .png, .jpeg, .pdf, .docx , .doc" onchange="ValidateSize(this);">
                                    </div>
                                </div>
                                <i class="ui dividing ">Solo archivos JPG,PNG,PDF,MP4,MP3</i>
                                <div class="field">
                                    <div class="g-recaptcha" data-sitekey="6LdvXBkiAAAAANz8J1nl7Q2dRQZiCSPP0wdSn1wS" data-callback="correctCaptcha"></div>
                                </div>
                                <div class="inline centered fields">
                                    <div class="field">
                                        <button class="ui button" id="btnRetornar">Regresar</button>
                                    </div>
                                    <div class="field">
                                        <button class="ui olive  button" id="btnFinalizar" onclick="Reclamonew()">Finalizar</button>
                                    </div>
                                </div>
                            </form>
                        </div>



                        <div class="ui attached segment segment1">
                            <form class="ui form" id="formUsuario">
                                <div class=" fields">
                                    <div class="eight wide field">
                                        <label>Nombres completos</label>
                                        <input type="text" name="nombres" id="nombres" autocomplete="off" required placeholder="Nombres completos">
                                    </div>
                                    <div class="eight wide field">
                                        <label>Apellidos</label>
                                        <input type="text" name="apellidos" id="apellidos" autocomplete="off" required placeholder="Apellidos completos">
                                    </div>
                                </div>
                                <div class="fields">
                                    <div class="field">
                                        <label>Tipo Documento</label>
                                        <select name="tipoDoc" id="tipoDoc" required>

                                            <option value="DNI">Documento Nacional de Identidad</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label>Numero de documento</label>
                                        <input type="text" name="documento" id="documento" autocomplete="off" placeholder="Numero de documento" required maxlength="15" pattern="[0-9]+">
                                    </div>
                                </div>
                                <div class="field">
                                    <label>Direccion</label>
                                    <input type="text" autocomplete="off" name="direccion" id="direccion" maxlength="60" required placeholder="Direccion actual">
                                </div>
                                <div class="fields">
                                    <div class="eight wide field">
                                        <label>Telefono/Celular de contacto</label>
                                        <input type="text" name="telefono" id="telefono" required maxlength="10" placeholder="Numero de celular">
                                    </div>
                                    <div class="eleven wide field">
                                        <label>Correo electronico</label>
                                        <input type="email" autocomplete="off" name="email" id="email" placeholder="Correo electronico actual" required maxlength="35">
                                    </div>
                                </div>
                                <div class="inline centered fields">
                                    <div class="field">
                                        <button class="ui button">Cancelar</button>
                                    </div>
                                    <div class="field">
                                        <button type="submit" class="ui olive  iconed button" id="btnContinuar">Continuar <i class="angle double right icon"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        </content>

        <footer>
            <?php include_once("./views/footer.php"); ?>
            <?php //include_once("./views/item.php"); 
            ?>
        </footer>
    </div>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>

    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".segment2").hide();
            $(".segment3").hide();
        });
        $(function() {
            $('#formUsuario').on('submit', function(event) {
                event.preventDefault();
            });
        });
        $(function() {
            $('#formReclamo').on('submit', function(event) {
                event.preventDefault();
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#btnContinuar").click(function(e) {
                var $myForm = $('#formUsuario');
                if ($myForm[0].checkValidity()) {
                    $(".segment1").hide();
                    $(".segment2").show();
                    var step1 = document.getElementById("step1");
                    step1.classList.remove("active");
                    var step2 = document.getElementById("step2");
                    step2.classList.remove("disabled");
                    step2.classList.add("active");
                }
            });
        })
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#btnFinalizar-11").click(function(e) {
                var $myForm = $('#formReclamo');
                if ($myForm[0].checkValidity()) {
                    $(".segment1").hide();
                    $(".segment2").hide();
                    $(".segment3").show();
                    var step1 = document.getElementById("step1");
                    step1.classList.remove("active");
                    step1.classList.add("completed");
                    var step2 = document.getElementById("step2");
                    step2.classList.remove("disabled");
                    step2.classList.remove("active");
                    step2.classList.add("completed");
                    document.getElementById("step3").classList.add("active");


                    const datosUsuario = form2Obj($('#formUsuario'));
                    const datosReclamo = form2Obj($('#formReclamo'));

                    let file1 = document.querySelector('#archivo1');
                    getBase64(file1)


                    /*datosUsuario = JSON.stringify( datosUsuario );
                    datosReclamo = JSON.stringify( datosReclamo );*/


                    const data = new FormData();
                    data.append('action', 'registrarReclamo');
                    data.append('usuario', datosUsuario);
                    data.append('reclamo', datosReclamo);



                    console.log(datosUsuario);
                    console.log(datosReclamo);




                    fetch('./src/ajax/reclamos.php', {
                            method: 'POST',
                            body: data
                        })
                        .then(response => response.text())
                        .then(function(respuesta) {
                            console.log(respuesta);
                            const res = JSON.parse(texto);
                            console.log(respuesta.message);
                            if (!respuesta['error']) {
                                document.getElementById("respuesta").value = respuesta['message'];
                                /*$('#modalRespuesta').text(res['message']);
                                $('.modalInfo').modal('show');*/
                            }
                            //$('.mini.modal').modal('show');
                            //console.log(res['token']);
                        })
                        .catch(function(err) {
                            console.log(err);
                        });

                }
            });
        })
        /*
        

var file = document.querySelector('#files > input[type="file"]').files[0];
getBase64(file); 



	/*document.getElementById("logo").onchange = function(e) {
  			let reader = new FileReader();
  			reader.readAsDataURL(e.target.files[0]);
  			reader.onload = function(){
    			let preview = document.getElementById('viewImg'),
            	image = document.createElement('img');
    			image.src = reader.result;
    			preview.innerHTML = '';
				preview.append(image);
				$(".imgLiquidFill").imgLiquid();
  			};
		}*/
    </script>
    <script>
        var captcha;
        var correctCaptcha = function(response) {
            captcha = response;
        };
        async function Reclamonew() {
            const recaptcha = grecaptcha.getResponse();
            if (recaptcha.length == 0) {
                document.querySelector(".segment3").style.display = "block";
                return false;
            }

            const nom = document.getElementById("nombres").value
            const ape = document.getElementById("apellidos").value
            const tipdoc = document.getElementById("tipoDoc").value
            const numdoc = document.getElementById("documento").value
            const tel = document.getElementById("telefono").value
            const emi = document.getElementById("email").value
            const direc = document.getElementById("direccion").value


            const detal = document.getElementById("detalle").value;
            var selected = document.querySelector('input[type=radio][name=bien]:checked').value
            var selected2 = document.querySelector('input[type=radio][name=reclamo]:checked').value


            //document.getElementById('file').files[0].name

            //var file = document.querySelector('input[type=file]')['files'][0];
            const d1 = document.getElementById("archivo1");
            const d2 = document.getElementById("archivo2");
            const d3 = document.getElementById("archivo3");

            let fileName1 = ""; //d1.files[0];
            let fileName2 = ""; //d2.files[0];
            let fileName3 = ""; //d3.files[0];

            let doc1_64;
            if (d1.value.length > 0) {
                //console.log("long >0:" + document.getElementById("archivo1").files[0].name)
                fileName1 = document.getElementById("archivo1").files[0].name;
                let file64 = await convertBase64(d1.files[0]);
                doc1_64 = file64;
                //console.log("ldoc1_64")
                //console.log( doc1_64)
            } else {
                console.log("long <> 0")
            }
            let doc2_64;
            if (d2.value.length > 0) {
                //console.log("long >0:" + document.getElementById("archivo2").files[0].name)
                fileName2 = document.getElementById("archivo2").files[0].name;
                let file264 = await convertBase64(d2.files[0]);
                doc2_64 = file264;

            } else {
                console.log("long <> 0")
            }

            let doc3_64;
            if (d3.value.length > 0) {
                //console.log("long >0:" + document.getElementById("archivo3").files[0].name)
                fileName3 = document.getElementById("archivo3").files[0].name;
                let file364 = await convertBase64(d3.files[0]);
                doc3_64 = file364;
            } else {
                console.log("long <> 0")
            }

            const data = new FormData();
            data.append('action', 'nuevo');
            data.append('g-recaptcha-response', recaptcha);
            data.append('nombres', nom);
            data.append('apellidos', ape);
            data.append('tipoDocumento', tipdoc);
            data.append('numeroDocumento', numdoc);
            data.append('telefono', tel);
            data.append('email', emi);
            data.append('direccion', direc);
            data.append('detalle', detal);
            data.append('bien', selected);
            data.append('doc1', fileName1);
            data.append('doc2', fileName2);
            data.append('doc3', fileName3);
            data.append('file1', doc1_64);
            data.append('file2', doc2_64);
            data.append('file3', doc3_64);
            data.append('tipoReclamo', selected2);


            fetch('./src/ajax/reclamos.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.text())
                .then(function(respuesta) {
                    console.log(respuesta);
                    $(".segment2").hide();
                    $(".segment3").show();
                    let step2 = document.getElementById("step2");
                    step2.classList.remove("active");
                    step2.classList.add("disabled");
                    step2.classList.remove("completed");

                    let step3 = document.getElementById("step3");
                    step3.classList.add("active");
                    step3.classList.remove("disabled");
                    step3.classList.add("completed");

                    const res = JSON.parse(respuesta);
                    console.log(res.error);
                    if (res.error === false) {
                        document.getElementById("respuestaReclamo").innerText = res.message;
                    } else document.getElementById("respuestaReclamo").innerText = "No se puedo guardar tu reclamo";
                    //$('.mini.modal').modal('show');
                    //console.log(res['token']);
                })
                .catch(function(err) {
                    console.log(err);
                });
        }

        const convertBase64 = (file) => {
            return new Promise((resolve, reject) => {
                const fileReader = new FileReader();
                fileReader.readAsDataURL(file);

                fileReader.onload = () => {
                    resolve(fileReader.result);
                };

                fileReader.onerror = (error) => {
                    reject(error);
                };
            });
        };

        const uploadImage = async (event) => {
            const file = event.target.files[0];
            const base64 = await convertBase64(file);
            avatar.src = base64;
            textArea.innerText = base64;
        };
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $("#btnRetornar").click(function(e) {
                $(".segment1").show();
                $(".segment2").hide();
                var step1 = document.getElementById("step1");
                step1.classList.add("active");
                var step2 = document.getElementById("step2");
                step2.classList.add("disabled");
                step2.classList.remove("active");
                e.preventDefault();
            });
        });

        function form2Obj($form) {
            const array = $form.serializeArray(); // Encodes the set of form elements as an array of names and values.
            const json = {};
            $.each(array, function() {
                json[this.name] = this.value || "";
            });
            return JSON.stringify(json);
        }


        function getBase64(file) {
            var reader = new FileReader();
            reader.readAsDataURL(file);
            reader.onload = function() {
                console.log(reader.result);
            };
            reader.onerror = function(error) {
                console.log('Error: ', error);
            };
        }
    </script>

    <script>
        const MAXIMO_TAMANIO_BYTES = 2000000; // 1MB = 1 mill��n de bytes

        // Obtener referencia al elemento
        const $miInput = document.querySelector("#archivo1");


        $miInput.addEventListener("change", function() {
            // si no hay archivos, regresamos

        })


        function ValidateSize(elemento) {
            const MAXIMO_TAMANIO_BYTES = 2000000;
            if (elemento.files.length <= 0) return;

            // Validamos el primer archivo ��nicamente
            const archivo = elemento.files[0];
            if (archivo.size > MAXIMO_TAMANIO_BYTES) {
                const tamanioEnMb = MAXIMO_TAMANIO_BYTES / 1000000;
                alert(`El tama�0�9o m��ximo es ${tamanioEnMb} MB`);
                // Limpiar
                $miInput.value = "";
            }
        }
    </script>
</body>

</html>