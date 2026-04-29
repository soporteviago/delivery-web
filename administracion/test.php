<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

$dsn = 'mysql:dbname=aqupecom_v2;host=localhost';
$user = "aqupecom_adm";
$password = "";


$host = 'localhost';
$port = '3306';
$db = 'aqupecom_v2';
$dsn = "mysql:host=$host;port=3306;dbname=$db;charset=UTF8";
$pdo;
try {
	$pdo = new PDO($dsn, $user, $password);

	if ($pdo) {
		echo "Connected to the $db database successfully!";
	}
	
	/*if(!empty($main_class)){
    $query = "SELECT p.idProducto, p.titulo, p.codigo, p.marca, p.modelo, p.contenido, p.precioUnitario, p.stock, p.idUnidadMedida, p.idCategoria,ca.categoria, p.idSubcategoria, p.img, p.tiempoPreparado, pr.nombreComercial, pr.idProveedor, p.calificacion FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.estado = 1 order by p.calificacion desc limit 20";
    //$data = [$main_class,$brand,$model,$description,$quantity,$adding_date,$sell_price,$buying_price];
    $result= $dbc->prepare($query)->execute();
    //echo "Thank you. The record has been sent successfully.<br><br>";
	  print_r($result);  
	}else{
        echo '<h1>Please use the contact form or dont leave an empty field!</h1>';
	}*/
} catch (PDOException $e) {
	echo $e->getMessage();
}

//$params = array(':username' => $username, ':email' => $email);

try{
    $sth = $pdo->prepare('SELECT p.idProducto, p.titulo, p.codigo, p.marca, p.modelo, p.contenido, p.precioUnitario, p.stock, p.idUnidadMedida, p.idCategoria,ca.categoria, p.idSubcategoria, p.img, p.tiempoPreparado, pr.nombreComercial, pr.idProveedor, p.calificacion FROM productos p INNER JOIN categorias ca on ca.idCategoria = p.idCategoria INNER JOIN proveedores pr on pr.idProveedor = p.idProveedor WHERE p.estado = 1 order by p.calificacion desc limit 20');
} catch(PDOException $e) {
    echo 'Prepare failed: ' . $e->getMessage();
}

// Check connection
if ($pdo->connect_error) {
  die("Connection failed: " . $sth->connect_error);
}

try{
$sth->execute();
} catch(PDOException $e) {
    echo 'Execute failed: ' . $e->getMessage();
}
$result = $sth->fetchAll(PDO::FETCH_ASSOC);
var_dump($result);


function getUserIP() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_X_CLUSTER_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_X_CLUSTER_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}
?>