<?php
//session_start();
//session_status() === 'PHP_SESSION_ACTIVE';

if(isset($_SESSION["state"]) && $_SESSION['state']== true){
    echo '<div class="ui row relaxed grid" style="padding:1rem 1rem"><div class=""><a class="ui inverted green button" href="perfil.php">Mi cuenta</a><br><a class="ui inverted red button" href="views/logout.php">Cerrar sesión</a></div></div> ';
    //echo "session ok";
}else{
    echo '<div class="ui row relaxed grid"><div class="row"><a class="ui red button" href="login.php">Iniciar sesión</a><br><a class="ui inverted green button " href="registrarse.php">Registrarse</a></div></div> ';
    //echo "<b>session error</b>";
    //echo "marwin garay montoyasdsdfsdf";
}
//echo "marwin garay montoya--------";
?>
