<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/phpmailer/phpmailer/src/Exception.php';
require '../../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require '../../vendor/phpmailer/phpmailer/src/SMTP.php';


//Load Composer's autoloader






/**
 * $to === string [correo de destinatario]
 * $nombres === string [nombres destinatario]
 */
 
 
//sendConfirm('marwingaray@gmail.com','Solicitud de personal', ['nombres'=>'marwin','celular'=>'987987987','puestoLaboral'=>'aprendiz']);
function sendConfirm($to,$asunto, $data){ 
    
    
    $dataHtml = "";
    $subject = "";
    switch ($asunto){
        case 'Solicitud de personal':
            $dataHtml = formSolicitudPersonal($data);
            $subject = "Solicitud de personal";
            break;
        case 'formNuevoUsuario':
            $dataHtml = formNuevoUsuario($data);
            break;
        case 'Confirmacion de nuevo usuario':
             $dataHtml = formNuevoUsuario($data);
             $subject = "Confirmar registro ";
            break;
        case 'Recuperar cuenta':
             $dataHtml = formRecoveryAccount($data);
             $subject = "Recuperar cuenta";
            break;
    }
    
    
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
        $mail->isSMTP();                          //Send using SMTP
        $mail->SMTPDebug  = 0;
        $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
        $mail->Username   = 'aqupe.app@gmail.com';                     //SMTP username
        $mail->Password   = 'lcsdaueuhegyuqwj';                               //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

        //Recipients
        $mail->setFrom('contacto@aqupe.com', 'AQUPE');
        $mail->addAddress($to);     //Add a recipient
        //$mail->addAddress($correo, $nombres);

        //$mail->addAddress('ellen@example.com');               //Name is optional
        //$mail->addReplyTo('info@example.com', 'Information');
        //$mail->addCC('cc@example.com');
        //$mail->addBCC('bcc@example.com');

        //Attachments
        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        
        //$mail->addStringAttachment(base64_decode($archivo,true), 'recibo_cancelaci贸n_'.$nombres.'.pdf');    //Optional name

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = $subject.' - AQUPE';
        $mail->Body    = $dataHtml;/*'Estimado colaborador, <br><br>'.
                        'AQUPE le agradece su disposici贸n y servicios brindados, se le '.
                        'adjunta el recibo de cancelaci贸n por el periodo de trabajo realizado '.
                        'hasta la fecha '.date("d/m/Y", strtotime($fecha)).'. <br><br>'.
                        'Gracias por trabajar con nosotros.';*/
        //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
        $mail->Footer = 
        $mail->send();
        return true;
    } catch (Exception $e) {
        return "No se puedo enviar el correo. Mailer Error: {$mail->ErrorInfo}";
    }
    //$dataHtml = formValidacion($name, $to,$code,$token);
    
    /*$mail = new PHPMailer();
    $mail->IsSMTP(); // habilita SMTP
    $mail->SMTPDebug = 1; // debugging: 1 = errores y mensajes, 2 = s璐竘o mensajes
    $mail->SMTPDebug = SMTP::DEBUG_SERVER; 
    //$mail->SMTPDebug = 1;    
    $mail->SMTPAuth = true; // auth habilitada
    $mail->SMTPSecure = 'ssl'; // transferencia segura REQUERIDA para Gmail
    $mail->Host = "smtp.gmail.com";
    $mail->Port = 465; // or 587
    $mail->IsHTML(true);
    $mail->Username = "aqupe.app@gmail.com";
    $mail->Password = "Caceres1521";
    $mail->SetFrom("aqupe.app@gmail.com");
    $mail->Subject = $asunto.'- www.aqupe.com';
    $mail->Body = $dataHtml;
    //$mail->Body = file_get_contents("../../views/mail.verifity.php");
    $mail->AltBody = 'To view the message, please use an HTML compatible email viewer!';
    
    
    //  PARA ADJUNTAR ARCHIVOS
    //$mail->addAttachment('../../public/img/logo aqupe.png');
    $mail->AddAddress($to);
    $res = $mail->Send(); 
   if(!$res) {
      return $res;
   } else {
      return true;
      //echo "Message has been sent";
   }*/
}

function formSolicitudPersonal($data){
   return '<div style="width: 35rem;margin:0 auto;border:solid 1px #c2c2c2; padding:1.5rem; background-color:#F6F6F6">
            <a href="www.aqupe.com"><img src="https://www.aqupe.com/public/img/logo%20aqupe.png" style="width:10rem" alt="www.aqupe.com"></a>
            <h1 style="color:red">Hola</h1>
            
   <h2>Tienes una nueva solicitud de personal.</h2>
   <br>
   <table style="font-size:1.1rem; border:solid 2px #999; width="100%">
        <tr>
            <td>Nombres: </td>
            <td> '.strtoupper($data['nombres']).'</td>
        </tr>
        <tr>
            <td>Celular: </td>
            <td> '.$data['celular'].'</td>
        </tr>
        <tr>
            <td>Puesto: </td>
            <td> '.strtoupper($data['puestoLaboral']).'</td>
        </tr>
        <tr>
            <td colspan="2">'.$data['adicional'].'</td>
        </tr>
   </table>
   
   
    <b>Revisalo en </b><a href="https://www.aqupe.com/administracion">Area de administracion</a>

   <br>
   <br>
   
</div>';
}



//  $nombres,$usuario, $code, $token
function formNuevoUsuario($data){
   $url = "http://www.aqupe.com/confirmacion.usuario.php?usuario=".$data['usuario']."&cod_verifica=".$data['code'].'&token='.$data['token'];
   return '<div style="width: 35rem;margin:0 auto;border:solid 1px #c2c2c2; padding:1.5rem">
            <a href="www.aqupe.com"><img src="https://www.aqupe.com/public/img/logo aqupe.png" width="250px" alt=""></a>
            <h1 style="color:red">Hola '.$data['nombres'].', bienvenido a AQUPE</h1>
            
   tu codigo de activacion es: <h2 style="border:solid 1px grey; padding:1rem">'.$data['code'].'</h2>
   Haz click en el siguiente enlace para  <a href="'.$url.'">Validar cuenta  </a>

   <br>
   <i>-Recuerda que solo tienes 30 minutos para validar la cuenta</i>


   <br>
   <br>
   si no solicitaste, por favor haga click  <a href="mailto:info@aqupe.com">AQUI</a>
</div>';

}

function formRecoveryAccount($data){
   $url = "http://www.aqupe.com/recuperar-clave.php?token=".$data['token'];
   $html =  '
   <div style="width: 100%; font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;">

        <div style="width: 35rem;margin:0 auto;border:solid 1px #c2c2c2; padding:1.5rem; text-align: center; ">
            <a href="www.aqupe.com"><img src="https://www.aqupe.com/public/img/logo aqupe.png" width="250px" alt=""></a>
            <h1 style="color">Hola. </h1>

            <img src="https://www.aqupe.com/public/img/recuperar clave.png" width="100" alt="">
            <h3>Has solicitado la recuperacion de tu cuenta.</h3>
            <br><br>
            <p>Cambiar tu contraseña haciendo clic en el siguiente boton</p>
            <p></p>
            <a href="'.$url.'"
                style="padding: 15px; border-radius: 30px; text-decoration: none; background-color: rgb(255, 20, 20); color: white;">Recuperar
                cuenta</a>
            <p></p>


            <br>
            <i>-El enlace solo es valido por 20 minutos</i>

        </div>
        <br>
        <br>
        <p>Si no solicitaste, ignora este mensaje o por favor comunicate con nosotros en <a
                href="www.aqupe.com">www.aqupe.com</a></p>
    </div>
   ';
    return $html;
}



?>
