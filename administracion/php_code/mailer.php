<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

if (isset($_POST['funcion']) && !empty($_POST['funcion'])) {
    $funcion = $_POST['funcion'];
    if ($funcion == "EnviarCorreo") {
        EnviarCorreo($_POST['ajax_correo'], $_POST['ajax_nom_ape'], $_POST['ajax_pdf'], $_POST['ajax_fecha']);
    }
}

function EnviarCorreo($correo, $nombres, $archivo, $fecha)
{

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
        $mail->setFrom('aqupe.app@gmail.com', 'AQUPE');
        $mail->addAddress('pruebasborcc@gmail.com', $nombres);     //Add a recipient
        //$mail->addAddress($correo, $nombres);

        //$mail->addAddress('ellen@example.com');               //Name is optional
        //$mail->addReplyTo('info@example.com', 'Information');
        //$mail->addCC('cc@example.com');
        //$mail->addBCC('bcc@example.com');

        //Attachments
        //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
        
        $mail->addStringAttachment(base64_decode($archivo,true), 'recibo_cancelación_'.$nombres.'.pdf');    //Optional name

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->Subject = 'AQUPE';
        $mail->Body    = 'Estimado colaborador, <br><br>'.
                        'AQUPE le agradece su disposición y servicios brindados, se le '.
                        'adjunta el recibo de cancelación por el periodo de trabajo realizado '.
                        'hasta la fecha '.date("d/m/Y", strtotime($fecha)).'. <br><br>'.
                        'Gracias por trabajar con nosotros.';
        //$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
        $mail->Footer = 
        $mail->send();
        echo 'Correo enviado';
    } catch (Exception $e) {
        echo "No se puedo enviar el correo. Mailer Error: {$mail->ErrorInfo}";
    }
}
