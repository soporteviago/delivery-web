<?php
require '../vendor/autoload.php';
use Firebase\JWT\JWT;
date_default_timezone_set('America/Lima');


class Auth
{
    private static $secret_key = 'aqupeJWT1-8*';
    private static $encrypt = ['HS256'];
    private static $aud = null;
    private $token;

    function __construct($token ="")   {
        if ($token != "") {
            $this->token = $token;
        }
    }
    public static function SignIn($data,$tiempo="7200‬") {   
        try {
            $time = time();
            $token = array(
                'exp' => $time + intval($tiempo), //(60*60)*2
                'aud' => self::Aud(),
                'data' => $data
            );
            return JWT::encode($token, self::$secret_key);
        } catch (Exception $e) {
            return false;
        }
        
    }

    public static function Check($token,$server) {
        try{
            $time = time();
            $data = JWT::decode(
                $token,
                self::$secret_key,
                self::$encrypt
            );
            $data = json_decode(json_encode($data),true);
            $decodeData = $data["data"];
            if ($server != $decodeData["server"]) {
                throw new Exception("client server error");
                //return false;
            }else return "ok";
        }catch(Exception $e){
            //return false;
            return $e->getMessage() ;
        }
    }

    /**
     * [CheckToken  estado ok para admnistracion]
     * @param [type] $token  [description]
     * @param [type] $server [description]
     */
    public function CheckToken($token,$server) {
        try{
            $time = time();
            $data = JWT::decode(
                $token,
                self::$secret_key,
                self::$encrypt
            );
            $data = json_decode(json_encode($data),true);
            $decodeData = $data["data"];
            if ($server != $decodeData["server"]) throw new Exception("client server error");
            else{
                $newToken = $this->SignIn($decodeData);
                return array("error"=> false,"token"=> $newToken);
            } 
        }catch(Exception $e){
            return array("error"=> true,"token"=> "","message"=>$e->getMessage());
        }
    }
    /**
     * [checkToken  estado ok para aqupe]
     * @param  [type] $token [description]
     * @return [type]        [description]
     */
    public function checkInToken($token) {
        try{
            $this->token = $token;
            $time = time();
            $data = JWT::decode(
                $token,
                self::$secret_key,
                self::$encrypt
            );
            $data = json_decode(json_encode($data),true);
            $decodeData = $data["data"];
            $newToken = $this->SignIn($decodeData);
            return array("error"=> false,"token"=> $newToken);
        }catch(Exception $e){
            return array("error"=> true,"token"=> $token,"message"=>$e->getMessage());
        }
    }
    public function getDataToken() {
        $time = time();
        $data = JWT::decode(
            $this->token,
            self::$secret_key,
            self::$encrypt
        );
        $data = json_decode(json_encode($data),true);
        return $data["data"];
    }

    public static function Check02($token,$server) {
        $jwtData="";
        try{
            $time = time();
            $data = JWT::decode(
                $token,
                self::$secret_key,
                self::$encrypt
            );
            $jwtData = $data;
            $data = json_decode(json_encode($data),true);
            $decodeData = $data["data"];
            if ($server != $decodeData["server"]) {
                throw new Exception("client server error:".$decodeData["server"]."-".$server);
                //return false;
            }else return json_encode($decodeData,JSON_PRETTY_PRINT);
        }catch(Exception $e){
            //return false;
            return $e->getMessage()."---".$jwtData ;
        }
    }

    public static function GetData($token)
    {
        return JWT::decode(
            $token,
            self::$secret_key,
            self::$encrypt
        )->data;
    }
    
    
    /**
     * [verify verifica y generar nuevo token]    02-01-2022
     * @param  [string]         [token]
     * @return [array]          []
     */
    public static function verify($token,$time=7200){
        $result = ['error'=>true,'message'=>'Error token','token'=>'','data'=>[]];
        try{
            $data = JWT::decode(
                    $token,
                    self::$secret_key,
                    self::$encrypt
                );
            //return $data->data;
            $array = (array) $data->data;
            $newToken = self::SignIn($array,$time);
            if (!$newToken){
                $result['message'] = 'Error al generar token';
            }else{
                if (isset($array['id'])) $array['id'] = self::desencript($array['id']);
                $result['message'] = 'Token generado';
                $result['error'] = false;
                $result['token'] = $newToken;
                $result['data'] = $array;
            }
            return $result;
        }catch(Exception $e){
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    private static function Aud()
    {
        $aud = '';

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $aud = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $aud = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $aud = $_SERVER['REMOTE_ADDR'];
        }

        $aud .= @$_SERVER['HTTP_USER_AGENT'];
        $aud .= gethostname();

        return sha1($aud);
    }
    
    
    static function encript($id){
        $clave = 39;
        $id = $id * $clave;
        $rand = (rand(10,99));
        return $rand.$id;
    }
    static function desencript($idEncript){
        $clave = substr($idEncript,2);
        $clave = $clave/39;
        return $clave;
        
    }
}
?>