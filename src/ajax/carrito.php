<?php 
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

session_start();
require_once("../../src/class/curl.php");
require_once("../../config/setting.php");

	if(!isset($_SESSION["idSession"]) || $_SESSION["idSession"]==""){
		echo '<div class="carrito" style="display: flex !important;flex-direction: column !important;">'.
			'<div class="listaCarrito">';
		echo '<br><center><h4>Lista vacia.</h4></center><br>';
		echo '</div></div>';
		return false;
	}
	
	$idPedido = $_SESSION["idSession"];
	$response = json_decode(file_get_contents(constant("PATHAPI") . 'v1/pedidos/pedidoTemp/'.$idPedido),true);
	if($response['error']===true){
		echo '<div class="carrito" style="display: flex !important;flex-direction: column !important;">'.
			'<div class="listaCarrito">';
		echo '<br><center><h4>Lista vacia</h4></center><br>';
		echo '</div></div>';
		return false;
	}
    //var_dump ($response);
    $pedido = $response['data'];
    $idPedido = $pedido[0]['idPedido'];
    //print_r($pedido);
    //echo '<div class="dassdsa" style="position: absolute; border-radius:50%; width: 20px; height: 20px; background-color:black; color:white">5<div>';
    echo '<div class="header__cart" style="display: flex !important;flex-direction: column !important;">'.
            '<div class="listaCarrito">';
    
    $detalle = json_decode($pedido[0]['detallePedido'],true);
	//var_dump($detalle);
	$total = 0;
    if(is_array($detalle) && count($detalle)>0){
        foreach ($detalle as $key => $val) {
            echo '<div class="detalle" id="'.$val['idProducto'].'" style="display: flex; flex-flow: row nowrap;width: 100%; justify-content: space-between;border-bottom:solid 1px #999999; padding-top: 0.3rem;">
                <div class="Descripcion" style="flex-grow: 8;padding: 0px 0.2rem;font-weight: bold;font-size:0.8rem">
                    '.$val['descripcion'].'
                    <br>
                    S/ '.number_format($val['precioUnitario'],2).'
                    <br>
                    <div style="display: flex;flex-flow: row nowrap;">
                        Cantidad: <h4 id="cantidad" class="cantidad" style="padding:0.2rem; margin: 0px;">'.$val['cantidad'].'</h4>
                    </div>
                </div>
			</div>';
			$subtotal = $val['cantidad'] * $val['precioUnitario'];
			$total += $subtotal;
        }
    }else{
        echo '<br><center><h4>Lista vacia</h4></center><br>';
    }
    echo '</div>
    <div class="totales" style="text-align: right; border-top: solid 1px #3e3e3e;">
        
        <h4>Subtotal: '.number_format($total,2).'</h4>
    </div>
    <div class="observaciones">
        <i style="color: red;">*La lista de tu carrito solo es valida por hoy</i>
    </div>
    <div class="actions" style="text-align: center;">
        <div class="ui red  button btnPagar">
            <a href="https://www.aqupe.com/mi-carrito" style="color: white;">Pagar<i class="right check icon"></i></a>
        </div>
    </div>';
?>
