
<?php
$nombres = $_GET['nombres'];
$usuario = $_GET['usuario'];
$code = $_GET['code'];
$token = $_GET['token'];
$url = "http://localhost/aqupe/confirmacion.usuario.php?usuario=".$usuario."&cod_verifica=".$code.'&token='.$token;
?>
<html>
<body>
    <div style="width: 35rem;margin:0 auto;border:solid 1px #c2c2c2; ">
        <h1>Bienvenido a AQUPE <?php echo $nombres;?></h1>
        <img src="https://play-lh.googleusercontent.com/0XcsOOGhY4G2btB5s7yOzu0IAS1LsX4Go_sQyugZsMXtDovLOq7lEQG2toSt3CEgvw" alt="">
        tu codigo de activación es: <h2 style="border:solid 1px grey"><?php echo $code;?></h2>
        o haz click en el siguiente link <a href="<?php echo $url;?>">Validar cuenta  </a>

        <br>
        <i>Recuerda que solo tienes 30 minutos para validar la cuenta</i>


        <br>
        <br>
        si no solicitaste, por favor haga click  <a href="">AQUI</a>
    </div>
    
</body>
</html>