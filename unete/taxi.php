<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');


if (!isset($_SESSION)) {
   session_start();
}

/*if(!isset($_SESSION["state"]) || $_SESSION["state"]==false ||  $_SESSION["state"]==null){
    session_destroy();
    //echo '<script>alert("Debe iniciar sesi贸n para poder llenar la solicitud")</script>';
	return header("location: login.php?res=Debe iniciar sesion para poder llenar la solicitud&return=formulario.registro.afiliado.php");
}*/

include('../config/setting.php');
include('../src/class/docs.php');
include('../src/class/mailer.php');
include('../src/class/curl.php');

if (isset($_POST["submit"])) {
   $header = array('Content-Type: application/x-www-form-urlencoded');
   $request = $_REQUEST;
   
   
   $resV = explode(".", $_FILES['vehiculo']['name']);
    $extensionV = $resV[count($resV)-1];
    
    $resD = explode(".", $_FILES['dni']['name']);
    $extensionD = $resD[count($resD)-1];
    
    
    $vehiculo = md5(time()) . "vehiculo";
    $dni = md5(time()) . "dni";
    $path = $_SERVER["DOCUMENT_ROOT"] . "/data/image/taxi/";
    $resLogo = loadFiles($_FILES['vehiculo'], $path, $vehiculo);
    if ($resLogo["error"] == true) return header("location: ../unete/taxi.php?res=Error al cargar el logo");
    $resBanner = loadFiles($_FILES['dni'], $path, $dni);
    if ($resBanner["error"] == true) return header("location: ../unete/taxi.php?res=Error al cargar el banner");
   $request["vehiculo"] = $vehiculo .".". $extensionV;
   $request["dni"] = $dni .".". $extensionD;
   
   $curl = new newCurl();
   $response = $curl->curlPost(constant('PATHAPI') . 'v1/personal/nuevoTaxi', $header, $request);
   //var_dump($response);
   if (!$response["error"]) {
      return header("location: ../unete/taxi.php?res=" . $response["message"]);
   } else return header("location: ../unete/taxi.php?res=Error: " . $response["message"]);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Formulario de nuevo personal</title>
   <script src="<?php echo constant("PATH"); ?>public/js/jquery-3.6.0.min.js"></script>
   <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/semantic/semantic.min.css">
   <link rel="stylesheet" type="text/css" href="<?php echo constant("PATH"); ?>public/css/all.css">

   <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/semantic/semantic.min.js"></script>
   <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/all.js"></script>

   <style>
       /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    
    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }
      content {
         display: flex;
         flex-flow: row nowrap;
         width: 100%;
         height: 100%;
         justify-content: center;
         align-content: center;
         background-color: #ccc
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
   <?php  //include_once("views/menuLateral.php");  
   ?>
   <div class="pusher">
      <?php if (isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">' . "<i>" . $_GET["res"] . "</i></div>"; ?>

      <content>

         <div class="formulario">
            <img src="../public/img/logo aqupe.png" style="width:150px" />
            <h2>Unete a nuestro equipo</h2>

            <form class="ui form" action="./taxi.php" method="post" enctype="multipart/form-data">
               <h3>Envia tu solicitud llenando este formulario</h3>
               <div class="field">
                  <label>Nombres y Apellidos</label>
                  <input type="text" name="nombres" required autocomplete="off" maxlength="60">
               </div>
               <div class="field">
                  <label>Celular</label>
                  <input number="number" name="celular" step="1" required autocomplete="off" maxlength="12">
               </div>

               <div class="three fields">
                  <div class="field">
                     <label>Marca </label>
                     <input type="text" id="brand" name="brand">
                  </div>
                  <div class="field ">
                     <label class="">Modelo</label>
                     <input type="text" id="model" name="model" autocomplete="off">
                  </div>
                  <div class="field ">
                     <label class="hide">Año</label>
                     <input type="number" id="year" step="1" name="year" autocomplete="off">
                  </div>
               </div>

               <div class="field">
                  <label>Foto de vehiculo</label>
                  <input type="file" name="vehiculo" id="vehiculo" MAX_FILE_SIZE="2097152" required accept=".jpg, .png, .jpeg">
               </div>
               <div class="field">
                  <label>Copia de DNI a color (Ambos lados)</label>
                  <input type="file" name="dni" id="dni" MAX_FILE_SIZE="2097152" required accept=".pdf, .jpg, .jpeg, .docx, .png">
               </div>
               <div class="field">
                  <input class="ui red button" type="submit" name="submit" value="Enviar">
               </div>
            </form>
         </div>
      </content>
      <footer>

      </footer>
   </div>
   <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/imgLiquid-min.js"></script>
   <script type="text/javascript" src="<?php echo constant("PATH"); ?>public/js/notify.min.js"></script>
   <script>
      // document.getElementById("email").addEventListener("blur", myFunction);
      // function myFunction() {
      //     let email =  document.getElementById("email").value;
      //     var xhr = new XMLHttpRequest();
      //     xhr.withCredentials = true;
      //     xhr.overrideMimeType("application/json");
      //     xhr.addEventListener("readystatechange", function() {
      //         if(this.readyState === 4) {
      //             let response = JSON.parse(this.responseText);
      //             if (!response['error']) {
      //                 $.notify("Este correo ya esta registrado, si le pertenece continue con el registro, \n de lo contrario cambie el correo.", {blur: 0.2, delay: 0,color: "#fff", background: "#D44950"});
      //             }//else $("#email").notify("correo nuevo", {delay: 2,blur: 0.2});
      //             console.log(response['message']);
      //         }
      //     });

      //     xhr.open("GET", "https://api.aqupe.com/v1/usuarios/checkEmail/"+email);

      //     xhr.send();
      // }
   </script>

   <script>
      function otros(element) {
         if (element.value == "Otro") {
            $(".hide").show();
            try {
               $("#otro").focus()
            } catch (error) {
               console.log(error)
            }
         } else
            $(".hide").hide();
      }
   </script>
   <script>
      setTimeout(function() {
         document.getElementById("respuesta").style.display = "none";
      }, 4000);
   </script>
</body>

</html>