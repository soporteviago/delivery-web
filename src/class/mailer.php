<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader
//require '../../vendor/autoload.php';





/**
 * $to === string [correo de destinatario]
 */
function sendConfirm($to, $name="",$code="",$token=""){ 
   $dataHtml = formValidacion($name, $to,$code,$token);
    $mail = new PHPMailer();
    $mail->IsSMTP(); // habilita SMTP
    $mail->SMTPDebug = 0; // debugging: 1 = errores y mensajes, 2 = sólo mensajes
    //$mail->SMTPDebug = 1;    
    $mail->SMTPAuth = true; // auth habilitada
    $mail->SMTPSecure = 'ssl'; // transferencia segura REQUERIDA para Gmail
    $mail->Host = "smtp.gmail.com";
    $mail->Port = 465; // or 587
    $mail->IsHTML(true);
    $mail->Username = "aqupe.app@gmail.com";
    $mail->Password = "Caceres1521";
    $mail->SetFrom("aqupe.app@gmail.com");
    $mail->Subject = "Verificacion de cuenta - AQUPE";
    $mail->Body = $dataHtml;
    //$mail->Body = file_get_contents("../../views/mail.verifity.php");
    $mail->AltBody = 'To view the message, please use an HTML compatible email viewer!';
    
    
    //  PARA ADJUNTAR ARCHIVOS
    //$mail->addAttachment('../../public/img/logo aqupe.png');
    $mail->AddAddress($to);

   if(!$mail->Send()) {
      return false;
   } else {
      return true;
      //echo "Message has been sent";
   }
}

function formSolicitud($nombres){
   return '<div style="width: 35rem;margin:0 auto;border:solid 1px #c2c2c2; padding:1.5rem">
            <a href="www.aqupe.com"><img src="../../public/img/logo aqupe.png" alt=""></a>
            <h1 style="color:red">Hola '.$nombres.', bienvenido a AQUPE</h1>
            
   Tu solicitud para unirte a AQUPE fue registrada correctamente,
   Revisaremos tu solicitud a la brevedad.

   <br>
   Si tienes alguna duda o sugerencia, puede contactarnos al whatsapp, celular o la pagina de contacto
   


   <br>
   <br>
   si no solicitaste, por favor haga click  <a href="#aqui">AQUI</a>
</div>';
}

function formValidacion($nombres,$usuario, $code, $token){
   $url = "http://localhost/aqupe/confirmacion.usuario.php?usuario=".$usuario."&cod_verifica=".$code.'&token='.$token;
   return '<div style="width: 35rem;margin:0 auto;border:solid 1px #c2c2c2; padding:1.5rem">
            <a href="www.aqupe.com"><img width="250px" src="../../public/img/logo aqupe.png" alt=""></a>
            <h1 style="color:red">Hola '.$nombres.', bienvenido a AQUPE</h1>
            
   tu codigo de activación es: <h2 style="border:solid 1px grey; padding:1rem">'.$code.'</h2>
   o haz click en el siguiente link <a href="'.$url.'">Validar cuenta  </a>

   <br>
   <i>-Recuerda que solo tienes 30 minutos para validar la cuenta</i>


   <br>
   <br>
   si no solicitaste, por favor haga click  <a href="#aqui">AQUI</a>
</div>';

}



?>
