<?php 

/**
 * 
 */

//require '../config/db.php';
require_once "jwt.php";
require_once "../src/class/mailer.php";
/**
 * 
 */
class Usuarios extends PDOConnection{
	private $response = array("error"=>true,"token"=>'',"message"=>"No se pudo procesar la solicitud","data"=>"");
	private function getResponse(){
		return $this->response;
	}

	public function login($dataLogin){
	    $keyEas = $this->getEas();
		$query = "SELECT idUsuario, nombres, apellidos, numeroDocumento, celular, telefono, correoElectronico,'' as direcciones FROM usuarios
		WHERE (correoElectronico = :email or celular = :celular) AND CAST(AES_DECRYPT(password, :keyEas) AS CHAR) = :password AND estado = 1 LIMIT 1";
		//$dataLogin["password"] = ($dataLogin["password"])
		$data = [':email'=>$dataLogin["usuario"],':celular'=>$dataLogin["usuario"],':keyEas'=>$keyEas,':password'=>sha1($dataLogin["password"])];
		$result = $this->selectQuery($query, $data);
		if(!$result) $this->response["message"] = "Error";
		else{
	    	if (count($result)>0) {
	    		//$result[0]["direcciones"] = $this->getDireccionesXusuario($result[0]["idUsuario"]);
	    		$id = Auth::encript($result[0]["idUsuario"]);
	    		$tokenData = array('id' => $id,
							'usuario' => $result[0]["correoElectronico"]);
				$token = Auth::SignIn($tokenData,1800);
				
				$result[0]["idUsuario"] = $id;
				$this->response["token"] = $token;
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "Inicio de sesion correcta";
			}else $this->response["message"] = "Revise datos de usuario";
		}
		return json_encode($this->getResponse(),JSON_PRETTY_PRINT);
	}
	
	
	public function loginPos($data, $token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
	    $query = "UPDATE usuarios SET tokenFirebase = ? WHERE usuarios.idUsuario = ?; ";
		$result = $this->update($query,[$data["tokenFCM"], $resultToken['data']['id'] ]);
		
		if ($result) {
		    $this->response["token"] = $resultToken['token'];
            $this->response["error"] = false;
		    $this->response["message"] = "Token FCM actualizado";
		}else $this->response["message"] = $data;
		return $this->getResponse();
	}

	
	public function updateToken($token){
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$this->response["token"] = $resultToken['token'];
        $this->response["error"] = false;
	    $this->response["message"] = "token actualizado";
	    return $this->getResponse();
	}
	
	/*
	    // pendiente de validacion token
	*/
	/*public function loginPos($data,$token){
		//$query = "UPDATE usuarios SET tokenFirebase=? WHERE idUsuario=?";
		//$result = $this->update($query, [$data["token"],$data["idUsuario"]]);
		$query = "SELECT ps.* FROM proveedorSesiones ps WHERE ps.tokenFirebase=? LIMIT 1";
		$result = $this->selectQuery($query, [$data['token']]);
		//return $result;
		
        if (count($result)>0){
            $query = "INSERT INTO proveedorSesiones(idProveedor, idUsuario, tokenFirebase, platform, versionOs) VALUES (?,?,?,?,?)";
		    $resultInsert = $this->insert($query, [$data["idAfiliado"],$data["idUsuario"],$data["token"],$data["platform"],$data["versionSo"]]);   
		    if($result && is_numeric($resultInsert) && $resultInsert>0 ) {
		        $this->response["message"] = "Success";
		        $this->response["error"] = false;
		    }
		    //$query = "UPDATE proveedorSesiones SET tokenFirebase=? WHERE idUsuario=?";
		    //$result = $this->update($query, [$data["token"],$data["idUsuario"]]);
		    $this->response["message"] = "Success, exist ";
		    $this->response["error"] = false;
		}else{
		    $query = "INSERT INTO proveedorSesiones(idProveedor, idUsuario, tokenFirebase, platform, versionOs) VALUES (?,?,?,?,?)";
		    $resultInsert = $this->insert($query, [$data["idAfiliado"],$data["idUsuario"],$data["token"],$data["platform"],$data["versionSo"]]);   
		    if($result && is_numeric($resultInsert) && $resultInsert>0 ) {
		        $this->response["message"] = "Success";
		        $this->response["error"] = false;
		    }
		    
		}
		//return $data;
		return $this->getResponse();
	}*/

	public function nuevo($usuario){
		$keyEas = $this->getEas();
		$sql = "INSERT INTO usuarios_temp(nombres, apellidos, numeroDocumento, tipoDocumento, password, celular, correoElectronico, fechaRegistro, token) VALUES  (?,?,?,?, AES_ENCRYPT(?,?) ,?,?,?,?)";
		$tipoDocumento = "1";
	    $usuario["nombres"] = ucwords(strtolower($usuario["nombres"]));
	    $usuario["apellidos"] = ucwords(strtolower($usuario["apellidos"]));
	    $email = strtolower(trim($usuario["email"]));
	    $usuario["password"] = sha1($usuario["password"]);
	    $fechaRegistro = date("Y-m-d H:i:s");
	    $code_verify = rand(100000,999999);

	    if ($email =="" || strlen($usuario["numeroDocumento"])<6) {
	    	$this->response["message"] = "Datos incorrectos";
	    	return $this->getResponse();
	    }
	    $data = [$usuario["nombres"],$usuario["apellidos"],$usuario["numeroDocumento"],$tipoDocumento,$usuario["password"],$keyEas,$usuario["celular"],$email,$fechaRegistro,$code_verify];

	    $result = $this->insert($sql,$data);
	    $token = Auth::SignIn(['email' => $email],3600);
	    if (is_numeric($result) && $result>0 ) {
	        
	        //  $nombres,$usuario, $code, $token
	        $mailer = sendConfirm($email,'Confirmacion de nuevo usuario', ['nombres'=>$data['nombres'].' '.$data['apellidos'],'usuario'=>$email,'code'=>$code_verify,'token'=>$token]);
	        if ($mailer){
	            $this->response["message"] = "Registro guardado";    
	        }else $this->response["message"] = "Registro guardado, no se envio correo";
			$this->response["token"] = $token;
			$this->response["data"] = ['usuario'=>$email,'nombres'=>$usuario["nombres"]];
			$this->response["error"] = false;
			//$this->response["message"] = "Registro guardado";
		}else $this->response["message"] = "Registro no guardado".'...';
		//return $token;
		return $this->getResponse();
	}
	function confirmar($usuario){
	    $resultToken = Auth::verify($usuario['token'],1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		
		$query = "SELECT * FROM `usuarios_temp` WHERE correoElectronico = :email AND token= :codigo AND estado IS NULL limit 1";
		$data = [':email'=>$usuario["email"],':codigo'=>$usuario["codigo"]];
		$result = $this->selectQuery($query, $data);
		//return $result;
		if (count($result)>0) {
			$query = "INSERT INTO usuarios (nombres, apellidos, numeroDocumento, tipoDocumento, password, celular, correoElectronico, estado, token, idTipoUsuario, fechaRegistro, fechaConfirmacion)  SELECT nombres, apellidos, numeroDocumento, tipoDocumento, password, celular, correoElectronico, 1 , '' as token, '3' as idTipoUsuario, fechaRegistro, NOW() as fechaConfirmacion FROM usuarios_temp  WHERE correoElectronico = :email";
			$data = [':email'=>$usuario["email"]];
			$resultInsert = $this->insert($query, $data);
			//return $resultInsert;
			if (is_numeric($resultInsert) && $resultInsert>0) {
				$this->response["error"] = false;
				$this->response["message"] = "Usuario confirmado";
			}else $this->response["message"] = "Usuario no confirmado:";
		}else $this->response["message"] = "Usuario no registrado";
		//return json_encode($this->getResponse(),JSON_PRETTY_PRINT);
		return $this->getResponse();
	}

	public function verificarXemail($email){
		$email = trim(strtolower($email));
		$query = "SELECT correoElectronico FROM usuarios WHERE correoElectronico = :email and estado = 1 limit 1";
		$result = $this->selectQuery($query, [':email'=>$email]);
		if (count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Correo encontrado";
			
		}else $this->response["message"] = "No existe correo".$email;
		return $this->getResponse();
	}
	
	
	
	
    /**
     *      YA ESTA VALIDANDO TOKEN ADEMAS DE MODIFICANDO CON TOKEN
     * 
     */
    public function modificar($data,$token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		
		$data['nombres'] = strtolower(trim($data['nombres']));
		//$data['apellidos'] = strtolower(trim($data['apellidos']));
		$query = "UPDATE usuarios SET nombres=?,apellidos=?,celular=?,telefono=? WHERE idUsuario = ?";
		$dataUpd = [ucwords($data['nombres']),ucwords($data['apellidos']),trim($data['celular']),trim($data['telefono']),$resultToken['data']['id']];
		$result = $this->update($query, $dataUpd);
		if ($result) {
			$this->response["error"] = false;
			$this->response["message"] = "Usuario modificado";
			
		}else $this->response["message"] = "No se pudo modificar usuario ".$data['apellidos'];
		return $this->getResponse();
	}
	
	
	
	
	public function recoveryAccount($data){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}*/
		
		$res = $this->verificarXemail($data['email']);
		if($res['error'] === false){
		    $tokenData = array('email' => $data["email"]);
    		$token = Auth::SignIn($tokenData,1200);
    		if($data["email"] == 'mar@gmail.com' || $data["email"] == 'juan@gmail.com') $data["email"] = "marwingaray@gmail.com";
    	    $mailer = sendConfirm($data["email"],'Recuperar cuenta', ['token'=>$token]);//
            if ($mailer){
                $this->response["message"] = "Se envio enlace al correo para recuperar cuenta";
                $this->response["error"] = false;
                
            }else{
                $this->response["message"] = "No se pudo enviar correo, intentelo nuevamente";   
            }
		}else{
		    $this->response["message"] = "El correo ingresado no existe";
		}
		
		return $this->getResponse();
	}
	
	public function recoveryPassword($data,$token){
	    $keyEas = $this->getEas();
	    $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		if($data['password'] =='' || $data['password'] != $data['pass2'] ){
		    $this->response["message"] = "Las contraseñas no coinciden"; 
		    return $this->getResponse();
		}
		
		$query = "UPDATE usuarios SET password=AES_ENCRYPT(?,?) WHERE correoElectronico = ?";
		$dataUpd = [sha1($data['password']),$keyEas,$resultToken['data']['email']];
		$result = $this->update($query, $dataUpd);
		if ($result) {
		    $this->response["message"] = "Se asigno una nueva contraseña";
            $this->response["error"] = false;
		}else
            $this->response["message"] = "Error al crear nueva contraseña";
		return $this->getResponse();
	}
	
	
	
	public function modificarPassword($data,$token){
	    $keyEas = $this->getEas();
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
	
	    $query = "SELECT CAST(AES_DECRYPT(password, ?) AS CHAR) as password FROM `usuarios` WHERE idUsuario = ?";
		$result = $this->selectQuery($query, [$keyEas,$resultToken['data']['id']]);
		if($result[0]['password'] !== sha1($data['password'])){
		    $this->response["message"] = "Contraseña incorrecta";
		    return $this->getResponse();
		}
	
		
		$query = "UPDATE usuarios SET password=AES_ENCRYPT(?,?) WHERE idUsuario = ?";
		$dataUpd = [sha1($data['passwordNew']),$keyEas,$resultToken['data']['id']];
		$result = $this->update($query, $dataUpd);
		if ($result) {
			$this->response["error"] = false;
			$this->response["message"] = "Contraseña cambiada";
			$this->response["token"] = $resultToken['token'];
		}else $this->response["message"] = "No se pudo modificar la contraseña";
		return $this->getResponse();
	}
	
	
	public function updateAvatar($data,$token){
	    
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		
		
		$file;
		$fileName = base64_encode($resultToken['data']['id']."-");
		
    	if($data['imagenPerfil'] != ''){
		    $path3 = "/home/aqupecom/public_html/data/image/usuarios/";
    	    $imagen643 = explode(',',$data['img']);
            $data643 = $imagen643[1];
            $data643 = str_replace(' ', '+', $data643);
            $data643 = base64_decode($data643);
            
            
            $file = $path3.$fileName.$data["imagenPerfil"];
            $success = file_put_contents($file, $data643);
		}
		
		$query = "UPDATE usuarios SET imagenPerfil = ? WHERE idUsuario = ?";
		
		$dataUpd = [$fileName.$data['imagenPerfil'],$resultToken['data']['id']];
		$result = $this->update($query, $dataUpd);
		if ($result) {
			$this->response["error"] = false;
			$this->response["message"] = "Imagen actualizada";
			//$this->response["data"] = $file;
		}else $this->response["message"] = "Error el actualizar imagen";
		return $this->getResponse();
	}
    
    public function getAvatar($token){
	    /*$resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];*/
		
		$query = "SELECT `imagenPerfil` FROM `usuarios` WHERE imagenPerfil IS NOT NULL AND idUsuario = ? limit 1";
		
		//$dataUpd = [$resultToken['data']['id']];
		$result = $this->selectQuery($query, [1]);
		if (count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Imagen";
			$this->response["data"] = "https://aqupe.com/data/image/usuarios/" . $result[0]["imagenPerfil"];
		}else $this->response["message"] = "No se encontro imagen";
		return $this->getResponse();
	}	
        

    public function pedidosEnProceso($token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		$this->response["message"] = $resultToken['data']['id'];
		$query = "SELECT p.idPedido as pedido, p.fechaPedido, p.hora, p.montoPago, p.costoDelivery, p.descuento,p.detalle, p.estado, mp.medio_pago, p.fechaPago, d.nombre, d.direccion
            FROM pedidos p 
            INNER JOIN medios_pago mp ON mp.id_medio_pago = p.idMedioPago
            INNER JOIN direcciones d on d.idDireccion = p.idDireccion
            WHERE p.estado <= 11 AND p.idUsuario = ? AND p.fechaPedido = curdate()";
		$result = $this->selectQuery($query,[$resultToken['data']['id']]);//$resultToken['data']['id']
		if (is_array($result) && count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = "Lista de pedidos en proceso";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontraron pedidos";
		return $this->getResponse();
	}
	
	
	public function pedidosEntregados($pagina, $token){
	    /*$keyEas = $this->getEas();
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
		*/
		
		
		$pagination = 15; 
		$query = "SELECT p.idPedido as pedido, p.fechaPedido, p.hora, p.montoPago,p.detalle, p.costoDelivery, p.descuento, p.estado, mp.medio_pago, p.fechaPago, d.nombre, d.direccion
            FROM pedidos p 
            INNER JOIN medios_pago mp ON mp.id_medio_pago = p.idMedioPago
            INNER JOIN direcciones d on d.idDireccion = p.idDireccion
            WHERE p.estado >= 10 
            AND p.fechaPedido >= (SELECT DATE_SUB(curdate(),INTERVAL 1 MONTH))
            AND p.idUsuario = ?";
		$result = $this->selectQuery($query,[1]);//$resultToken['data']['id']
		if (is_array($result) && count($result)>0) {
			$this->response["error"] = false;
			$this->response["message"] = $pagina."/7";
			$this->response["data"] = $result;
		}else $this->response["message"] = "No se encontraron pedidos";
		return $this->getResponse();
	}

    /**
     *  --------------------------------------------    DIRECCIONES
     * 
     * */
     
     
    public function nuevaDireccion($data,$token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}//$resultToken['data']['id']
		
		// VALIDACION DE DATOS
		if($data["nombre"] == "" || $data["direccion"]=="" || $data["coordenadas"]==""){
		    $this->response["message"] = "Datos incompletos-".$data["direccion"].$data["coordenadas"];
		    return $this->getResponse();
		}
		
        $query = 'INSERT INTO direcciones(nombre, ubigeo, direccion, referencia, coordenadas, idUsuario) VALUES (?,?,?,?,?,?)';
	    $dataQuery = [$data["nombre"],$data["ubigeo"],$data["direccion"],$data["referencia"],$data["coordenadas"],$resultToken['data']['id']];
	    $result = $this->insert($query,$dataQuery);
	    if (is_numeric($result) && $result>0 ) {
			//$this->response["token"] = $token;
			$this->response["data"] = $result;
			$this->response["error"] = false;
			$this->response["message"] = "Registro guardado";
		}else $this->response["message"] = "Registro no guardado";
		//return $token;
		return $this->getResponse();
    }
    public function getDireccion($idDireccion){
        $query = "SELECT nombre, ubigeo, direccion, referencia, coordenadas, codigoPostal, idUsuario FROM direcciones WHERE idDireccion = ?";
		$result = $this->selectQuery($query, [$idDireccion]);
		if(!$result) $this->response["message"] = "Error en ejecucion de consulta";
		else{
	    	if (count($result)>0) {
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["message"] = "direccion de usuario";
			}else $this->response["message"] = "Sin resultados";
		}	
		return $this->getResponse();
    }
    
    
    /**
     *  TOKEN VALIDADO
     * */
    public function deleteAddress($idDireccion,$token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}$this->response["token"] = $resultToken['token'];
        $query = "UPDATE direcciones SET estado = 'delete' WHERE idDireccion = ? AND idUsuario = ?; ";//"DELETE FROM direcciones WHERE idDireccion = ? AND idUsuario = ?; ";
		$result = $this->delete($query, [$idDireccion,$resultToken['data']['id']]);
		if(!$result) $this->response["message"] = "Error en ejecucion de consulta";
		else{
			$this->response["error"] = false;
			$this->response["message"] = "direccion eliminada";
		}	
		return $this->getResponse();
    }
    
    public function getDirecciones($token){
        $resultToken = Auth::verify($token,1800);
		if ($resultToken['error'] || $resultToken['token']==''){
			$this->response["message"] = $resultToken['message'];
			return $this->getResponse();
		}
		$query = "SELECT idDireccion, nombre, ubigeo, direccion, referencia, coordenadas, codigoPostal FROM direcciones WHERE idUsuario = ? AND (estado = '' or isnull(estado)) order by idDireccion desc";
		$result = $this->selectQuery($query, [$resultToken['data']['id']]);
		if(!$result) $this->response["message"] = "Error en ejecucion de consulta";
		else{
	    	//if (count($result)>0) {
				$this->response["data"] = $result;
				$this->response["error"] = false;
				$this->response["token"] = $resultToken['token'];
				$this->response["message"] = "direcciones de usuario";
			//}else $this->response["message"] = "Sin resultados";
		}	
		return $this->getResponse();
	}
	
	private function getDireccionesXusuario($idUsuario){
		$query = "SELECT idDireccion, nombre, ubigeo, direccion, referencia, coordenadas, codigoPostal FROM direcciones WHERE (estado = '' or isnull(estado)) AND idUsuario = :idUsuario";
		$data = [':idUsuario'=>$idUsuario];
		$result = $this->selectQuery($query, $data);
		return $result;
	}
	
	/*protected function getDireccionAfiliado($idDireccion){
		$query = "SELECT idDireccion, nombre, ubigeo, direccion, referencia, coordenadas, codigoPostal FROM direcciones WHERE idDireccion = :idDireccion";
		$data = [':idDireccion'=>$idDireccion];
		$result = $this->selectQuery($query, $data);
		return $result;
	}*/
	
}



class Usuario extends Conexion{
	private $id;
	private $nombres;
	private $apellidos;
	private $numeroDocumento;
	private $tipoDocumento;
	private $celular;
	private $telefono;
	private $email;
	private $idTipoUsuario;
	
	/*function login($usuario,$password,$client){
		$res = array("error"=>true,
				"token"=>"",
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");
		$stmt = $this->prepare("SELECT idUsuario, nombres,token, apellidos, numeroDocumento, celular, telefono, correoElectronico FROM usuarios WHERE correoElectronico = ? or celular = ? AND password = ? AND estado = 1 limit 1");
	    $stmt->bind_param('sss',$email,$celular, $password);
	    $email = $usuario;
	    $celular = $usuario;
		$data = array();
		if ($stmt->execute()){
			$result = $stmt->get_result();
			if($result->num_rows > 0){
				while ($row = $result->fetch_assoc()) {
					$data[] = $row;
				}
				$tokenData = array('idUsuario' => $data[0]["idUsuario"],
							'usuario' => $dataLogin["email"],
							'server' => $client
							 );
				$token = Auth::SignIn($tokenData);
				$res["token"] = $token;
				
				$result->free();  
				$res["error"] = false;
				$res["message"] = "Datos de usuario";
				$res["data"] = $data;
				
			}else{
				$res["message"] = "Usuario y/o contraseña incorrectas";
			}
		}else $res["message"] = "consulta a db erronea";
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}*/

	/*function nuevo($usuario){
		//INSERT INTO `usuarios`(`idUsuario`, `nombres`, `apellidos`, `numeroDocumento`, `tipoDocumento`, `password`, `celular`, `telefono`, `correoElectronico`, `idTipoUsuario`, `fechaRegistro`, `fechaConfirmacion`, `token`) VALUES ([value-1],[value-2],[value-3],[value-4],[value-5],[value-6],[value-7],[value-8],[value-9],[value-10],[value-11],[value-12],[value-13])
		//
		$res = array("error"=>true,
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");

	

		// INSERT IN TABLE usuarios_temp
		$sql = 'INSERT INTO usuarios(nombres, apellidos, numeroDocumento, tipoDocumento, password, celular, correoElectronico, fechaRegistro, token) VALUES  (?,?,?,?,?,?,?,?,?)';
		$stmt = $this->prepare($sql);
		//return print_r($usuario);
	    $stmt->bind_param('sssssssss',$usuario["nombres"],$usuario["apellidos"],$usuario["numeroDocumento"],$tipoDocumento,$usuario["password"],$usuario["celular"],$email,$fechaRegistro,$code_verify);
	    $tipoDocumento = "1";
	    $usuario["nombres"] = ucwords(strtolower($usuario["nombres"]));
	    $usuario["apellidos"] = ucwords(strtolower($usuario["apellidos"]));
	    $email = strtolower(trim($usuario["email"]));
	    $fechaRegistro = date("Y-m-d H:i:s");
	    $code_verify = rand(100000,999999);
		$data = array();
		if ($stmt->execute()){
			$id = $stmt->insert_id;
			if (is_numeric($id) && $id > 0) {
				$res["error"] = false;
				$res["message"] = "Usuario registrado";
				$res["data"] = array("id"=>$id, 'codigo_verif'=>$code_verify,'usuario'=>$email,'nombres'=>$usuario["nombres"]);
				$tokenData = array('email' => $email);
				$token = Auth::SignIn($tokenData,1800);
				$res["token"] = (!$token)?"":$token;
			}else{
				$res["message"] = "Error al registrar usuario";
			}
		}else $res["message"] = "consulta erronea";
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	}*/

	/*function confirmar($usuario){
		
		$res = array("error"=>true,
				"token"=>$usuario["token"],
				"message"=>"No se pudo procesar la solicitud",
				"data"=>"");

		$sql = "SELECT * FROM `usuarios` WHERE correoElectronico = '".$usuario["email"]."' AND token= '".$usuario["codigo"]."' AND estado IS NULL";
		$data = $this->selectQuery($sql);
		if (count($data) <=0) {
			$res["message"] = "Datos erroneos:".$sql;
			return json_encode($res,JSON_PRETTY_PRINT);
		}
			//INSERT INTO usuarios_temp (`correoElectronico`,`nombres`,apellidos, password, celular) SELECT `correoElectronico`,`nombres`,apellidos,password,celular FROM usuarios WHERE correoElectronico = 'marwingaray@gmail.com'


		$sql = "UPDATE `usuarios` SET `estado` = '1', token = '' WHERE `correoElectronico` = ?;";
		$stmt = $this->prepare($sql);
	    $stmt->bind_param('s',$usuario["email"]);
		$data = array();
		if ($stmt->execute()){
			$res["error"] = false;
			$res["message"] = "Usuario confirmado";
		}else $res["message"] = "Error, no se confirmar, intentelo nuevamente"; 
		$stmt->close();
		$this->close();
		return json_encode($res,JSON_PRETTY_PRINT);
	
	}*/

	function comprobar(){

	}




	function generarToken($idUsuario, $email){
		$hoy = strtotime(date("Y-m-d")); // fecha hoy en time
		$hoy = base64_encode(strrev($hoy)); // invertir $hoy para codificar en base64
		$email = base64_encode($email);

		$token64 = base64_encode($hoy.'.'.$email);//concateno $hoy . $email
		$igual = substr(trim($token64), -2);
		$token = "";
		if ($igual == "==") { //verifico que $token64 termine en ==
			$tokenParcial = substr($token64, 0,-2);
			$token = strrev($tokenParcial).$igual;
		}else{ //solo invierto el orden
			$token = strrev($token);
		}

		$con = new Conexion();
		$stmt = $con->prepare("UPDATE `usuarios` SET `token`=? WHERE idUsuario = ?");
	    $stmt->bind_param('ss',$token, $idUsuario);
	    if ($stmt->execute()){
			return $token;
		}else return false;
	}
	function verificarToken($token,$email){
		$igual = substr($token,-2);
		$token64 = "";
		if ($igual == "==") {
			$tokenParcial = substr($token, 0,-2);
			$token64 = strrev($tokenParcial).$igual;
		}else{
			$token64 = strrev($token);
		}
		$token64 = base64_decode($token64);
		$token=explode(".",$token64);
		$fechaToken=strrev(base64_decode($token[0]));
		$emailToken=base64_decode($token[1]);

		$hoy = strtotime(date("Y-m-d"));
		if ($fechaToken == $hoy && $emailToken == $email) {
			return true;
		}else return false;

	}


	/*function login($usuario,$password, $aditional = null){

			$con = new Conexion();
			
			$sql = "";
	 		$stmt = $con->prepare("SELECT idUsuario, nombres, apellidos, numeroDocumento, celular, telefono, correoElectronico FROM usuarios where usuario = '?' and password = '?' limit 1");
	    	$stmt->bind_param('ss',$usuario, $password);
	        $usuario = strtolower($usuario);
	        
	    	$res = json_encode('{"error":"true","message":"No se pudo procesar la solicitud","data":"",	"code":"200"}');
	    	$data = array();
	    	if ($stmt->execute()){
				$result = $stmt->get_result();
				if($result->num_rows > 0){
					while ($row = $result->fetch_assoc()) {
						$data[] = $row;
					}
					$result->free();  
					$res = json_encode('{"error":"false","message":"Inicio de sesión satisfactorio","data":"'.$data.'",	"code":"200"}');
				}else $res = json_encode('{"error":"true","message":"Verificar usuario y contraseña","data":"",	"code":"200"}');
			}

	    	$stmt->close();
	    	$con->close();
	    	return $res;
		} catch (PDOException $e) {
			return json_encode('{"error":"true","message":"'.$e->getMessage().'","data":"",	"code":"200"}');
		}
	}*/
	/*function insert($data){
		try {
			$con = new Conexion();
	 		$stmt = $con->prepare("INSERT INTO `usuarios`(`nombres`, `apellidos`, `numeroDocumento`, password, `tipoDocumento`, `celular`, `telefono`, `correoElectronico`, `idTipoUsuario`, fechaRegistro) VALUES (?,?,?,?,?,?,?,?,?,?)");
	    	$stmt->bind_param('ssissssi',$nombres, $apellidos, $numeroDocumento,$password, $tipoDocumento, $celular, $telefono, $email, 3, $fechaRegistro);
	        $nombres = $data['nombres'];
	        $apellidos = $data['apellidos'];
	        $numeroDocumento = $data['numeroDocumento'];
	        $tipoDocumento = $data['tipoDocumento'];
	        $celular = $data['celular'];
	        $password = $data['password'];
	        $telefono = $data['telefono'];
	        $email = $data['email'];
	    	$fechaRegistro = date("Y-m-d H:m:s");
	    	$res = json_encode('{"error":"true","message":"No se pudo registrar Usuario","data":"",	"code":"200"}');
	    	if ($stmt->execute()) {
	    		$this->id = $con->insert_id;
	    		$res = json_encode('{"error":"false","message":"Usuario agregado correctamente",
	    			"data":[{
         				"id":"'.$this->id.'"}],
					"code":"200"}');
	    	}
	    	$stmt->close();
	    	$con->close();
	    	return $res;
		} catch (PDOException $e) {
			return json_encode('{"error":"true","message":"'.$e->getMessage().'","data":"",	"code":"500"}');
		}
	}
	function delete ($id){
		try {
			$con = new Conexion();
	 		$stmt = $con->prepare("DELETE FROM `usuarios` WHERE idUsuario = ? ");
	    	$stmt->bind_param('i',$id);
	    	$res = json_encode('{"error":"true","message":"No se pudo eliminar Usuario","data":"",	"code":"200"}');
	    	if ($stmt->execute()) {
	    		$res = json_encode('{"error":"false","message":"Usuario eliminado correctamente",
	    			"data":"",
					"code":"200"}');
	    	}
	    	$stmt->close();
	    	$con->close();
	    	return $res;
		} catch (PDOException $e) {
			return json_encode('{"error":"true","message":"'.$e->getMessage().'","data":"",	"code":"500"}');
		}
	}*/
}

/*require '../config/db.php';
$user = new Usuario();
echo $user->generarToken("2","mar@gmail.com");
*/
 ?>