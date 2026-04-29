<?php 
//include("items.php");
//$items = new items();
//print_r($items->getCategories());
//echo "sdfghjk";
require_once "../src/class/mailer.php";
class Test2 extends PDOConnection{ //extends PDOConnection
    
    
    public function sendmail(){
        $mailer = sendConfirm("marwingaray@gmail.com",'formNuevoUsuario', ['nombres'=>'marwin garay','usuario'=>'correonew','code'=>'369','token'=>'']);
        return ['response'=> $mailer];
    }
}



 ?>