<?php
	// class db{
	//   private $dbHost ='localhost';
	//   private $dbUser = 'root';
	//   private $dbPass = '';
	//   private $dbName = 'aqupe';
	//   //conección 
	//   public function conectDB(){
	//     $mysqlConnect = "mysql:host=$this->dbHost;dbname=$this->dbName";
	//     $dbConnecion = new PDO($mysqlConnect, $this->dbUser, $this->dbPass);
	//     $dbConnecion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//     return $dbConnecion;
	//   }
	// }

class Conexion extends mysqli{

	private $DB_HOST = 'localhost:3306';
	private $DB_USER = 'aqupecom_adm';
	private $DB_PASS = 'AqUpE2021.*';
	private $DB_NAME = 'aqupecom_v2';
	public function __construct(){
		parent:: __construct($this->DB_HOST, $this->DB_USER, $this->DB_PASS, $this->DB_NAME);

		$this->set_charset('utf-8');

		$this->connect_errno ? die('Error en la conexion'. mysqli_connect_errno()) : $m = 'Conectado';
	}
	public function selectQuery($query){
		if ($result = $this->query($query)){
			$array = array();
			while ($row = $result->fetch_assoc()) {
				$array[] = $row;
			} 
			$result->free();      
			return $array;
		}else{
			return $array;
		}
		$this.close();
	}
}



?>
