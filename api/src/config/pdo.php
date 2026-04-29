<?php
	
	/**
	 * 
	 */
	//require 'config.php';
	class PDOConnection extends PDO{
		private $user = "aqupecom_adm";
		private $password = "AqUpE2021.*";
		private $host = 'localhost';
		private $port = '3306';
		private $db = 'aqupecom_v2';
		private $keyAES = '27';//3*3*3
		public function __construct(){
	        parent::__construct("mysql:host=$this->host;port=3306;dbname=$this->db;charset=UTF8", $this->user, $this->password);
	        $this->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	        // always disable emulated prepared statement when using the MySQL driver
	        $this->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    	}

    	
		protected function getEas(){
		    return $this->keyAES;
		}
		public function select($query){
			try {
				$stmt = $this->prepare($query);
			    if(!$stmt->execute()){
		    	    return false;
			    }else{
			        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
		    	    if(count($result)>0){
						return $result;
		    	    }else return array();
			    }
			    //$stmt = null;
			} catch (PDOException $e) {
				return false;
				//return $e->getMessage();
			} 
    	}
    	public function selectQuery($query, $data){
        	try {
				$stmt = $this->prepare($query);
			    if(!$stmt->execute($data)){
		    	    return false;
			    }else{
			        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
		    	    if(count($result)>0){
						return $result;
		    	    }else return array();
			    }
			    //$stmt = null;
			} catch (PDOException $e) {
				return false;			
			} 
    	}


    	public function insert($query, $data){
    		try {
				$stmt = $this->prepare($query);
			    if(!$stmt->execute($data)){
		    	    return false;
			    }else{
			        $id = $this->lastInsertId();
			        return $id;
			    }
			    //$stmt = null;
			} catch (PDOException $e) {
				return $e->getMessage();
			} 
        	
    	}
    	
    	public function update2($query, $data){
    		try {
				$stmt = $this->prepare($query);
				$updated = $stmt->rowCount();
			    if(!$stmt->execute($data)){
		    	    return false;
			    }else{
			        //$id = $this->lastInsertId();
			        return true;
			    }
			    //$stmt = null;
			} catch (PDOException $e) {
				return false;			
			} 
        	
    	}
    	public function update($query, $data){
    		try {
				$stmt = $this->prepare($query);
				$stmt->execute($data);
				$rows = $stmt->rowCount();
			    if($rows>0){
		    	    return true;
			    }else return false;
			    //return $rows;// $stmt = null;
			} catch (PDOException $e) {
				//return $e->getMessage();
				return false;			
			} 
        	
    	}
    	
    	public function delete($query, $data){
    		try {
				$stmt = $this->prepare($query);
			    if(!$stmt->execute($data)){
		    	    return false;
			    }else{
			        return true;
			    }
			} catch (PDOException $e) {
				return false;			
			} 
    	}
	}

?>
