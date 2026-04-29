<?php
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

if(isset($_POST["submit"])){
    $header = array('Content-Type: application/x-www-form-urlencoded');
    $request = $_REQUEST;
    $curl = new newCurl();
    $response = $curl->curlPost(constant('PATHAPI').'v1/personal/nuevo',$header,$request);
    //var_dump($response);
    if (!$response["error"]) {
        return header("location: ../unete/?res=".$response["message"]);
    }else return header("location: ../unete/?res=Error: ".$response["message"]);
    
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de nuevo personal</title>
    <script src="<?php echo constant("PATH");?>public/js/jquery-3.6.0.min.js" ></script>
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH");?>public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="<?php echo constant("PATH");?>public/css/all.css">

	<script type="text/javascript" src="<?php echo constant("PATH");?>public/semantic/semantic.min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/all.js"></script>
    
    <style>
        content{display: flex; flex-flow: row nowrap; width: 100%; height: 100%;justify-content: center;align-content:center;background-color:#ccc}
        .formulario{ width: 50rem !important;  margin: 1rem; padding: 1.3rem;background-color: #fff;border-radius: 0.7rem; border: solid 1px #d1d1d1; }
            .formulario form{ padding: 3rem 1rem}
    </style>
</head>
<body>
<?php  //include_once("views/menuLateral.php");  ?>
    <div class="pusher">
	<?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
        
        <content>
            
            <div class="formulario">
                <img src="../public/img/logo aqupe.png" style="width:150px"/>
                <h2>Unete a nuestro equipo</h2>
                
                <form class="ui form" action="./" method="post">
                    <h3>Envia tu solicitud llenando este formulario</h3>
                    <div class="field">
                        <label>Nombres y Apellidos</label>
                        <input type="text" name="nombres" required autocomplete="off" maxlength="60">
                    </div>
                    <div class="two fields">
                    <div class="field">
                            <label>Correo electronico</label>
                            <input type="email" name="email" id="email" placeholder="correo electronico"  required maxlength="60">
                        </div>
                        <div class="field">
                            <label>Celular</label>
                            <input number="text" name="celular" required autocomplete="off" maxlength="12">
                        </div>
                    </div>
                    <div class="two fields">
                        <div class="field">
                            <label>De donde te comunicas</label>
                            <select name="direccion" id="direccion" required onchange="otros(this)">
                                <option> Seleccione...</option>
                                <option value="arequipa">Arequips</option>
                                <option value="selva alegre">Selva alegre</option>
                                <option value="Cayma">Cayma</option>
                                <option value="Cerro colorado">Cerro colorado</option>
                                <option value="Characato">Characato</option>
                                <option value="J. Hunter">J. Hunter</option>
                                <option value="J. L. Bustamente y R.">J. L. Bustamente y R.</option>
                                <option value="Mariano melgar">Mariano melgar</option>
                                <option value="Miraflores">Miraflores</option>
                                <option value="Paucarpata">Paucarpata</option>
                                <option value="Sabandia">Sabandia</option>
                                <option value="Sachaca">Sachaca</option>
                                <option value="Socabaya">Socabaya</option>
                                <option value="Tiabaya">Tiabaya</option>
                                <option value="Uchumayo">Uchumayo</option>
                                <option value="Yanahuara">Yanahuara</option>
                                <option value="La joya">La joya</option>
                                <option value="Camana">Camana</option>
                                <option value="Mollendo">Mollendo</option>
                                <option value="Pedregal">Pedregal</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="field hide" style="display: none;">
                            <label class="hide">Registre su ubicacion</label>
                            <input type="text" id="otro" class="hide" name="otro"  autocomplete="off">
                        </div>
                    </div>
                    <div class="field">
                        <label for="">Rubro de interes</label>
                        <select name="puesto" id="puesto" required>
                            <option >Seleccione...</option>
                            <option value="Afiliado">Afiliado</option>
                            <option value="Repartidor">Repartidor</option>
                            <option value="Empleos">Empleos</option>
                        </select>
                    </div>

                    <div class="field">
                        <label>Informacion adicional</label>
                        <textarea name="adicional" style="width:100%" rows="3" placeholder=""></textarea>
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
	<script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/notify.min.js"></script>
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
		function otros(element){
            if(element.value == "Otro"){
                $(".hide").show();
                try {
                    $("#otro").focus()
                } catch (error) {
                    console.log(error)
                }
            }else
                $(".hide").hide();
        }
	</script>
    <script>
		setTimeout(function(){
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>