<?php
include_once("../php_code/ajax_user.php");
$ajax = new NewAjax();
$resp_PedidosEnProceso = $ajax->DatosPedidosEnProceso();

$datosPedidosEnProceso ="";

//var_dump($resp_PedidosEnProceso[4]); 
?>
    <div class="CardPedidos">
<!--PEDIDOS EN PROCESO -----------------------------------------| ------->
    <?php
    foreach ($resp_PedidosEnProceso as $key => $val) {
        $datosPedidosEnProceso = 
                                    '<div class="contentCard">'.
                                        '<div class="card draw meet" data-id="'.$val["pedido"].'" id="'.$val["pedido"].'">'.
                                            '<div class="orders">'.
                                                '<div class="order">'.
                                                    '<p class="tituloPedido">PEDIDO</p>'.
                                                    '<div class="id">'.$val["pedido"].'</div>'.
                                                    '<div class="price">S/ '.$val["montoPago"].'</div>'.
                                                '</div>'.

                                                '<div class="status">';

                                                    if($val["estado"]==1){
                                                        $datosPedidosEnProceso .= '<div class="estado generado" style="background-color: #C0F6CC"><div style="background-color: #03F603"></div> Generado</div>'.
                                                                                    '<div class="estado confirmado"><div></div>Confirmado</div>'.
                                                                                    '<div class="estado preparando"><div></div>Preparando</div>'.
                                                                                    '<div class="estado en-camino"><div></div>En camino</div>';
                                                    }
                                                    if($val["estado"]==2){
                                                        $datosPedidosEnProceso .= '<div class="estado generado"><div ></div> Generado</div>'.
                                                                                    '<div class="estado confirmado" style="background-color: #C0F6CC"><div style="background-color: #03F603"></div>Confirmado</div>'.
                                                                                    '<div class="estado preparando"><div></div>Preparando</div>'.
                                                                                    '<div class="estado en-camino"><div></div>En camino</div>';
                                                    }
                                                    if($val["estado"]==3 || $val["estado"]==4){
                                                        $datosPedidosEnProceso .= '<div class="estado generado"><div ></div> Generado</div>'.
                                                                                    '<div class="estado confirmado"><div ></div>Confirmado</div>'.
                                                                                    '<div class="estado preparando" style="background-color: #C0F6CC"><div style="background-color: #03F603"></div>Preparando</div>'.
                                                                                    '<div class="estado en-camino"><div></div>En camino</div>';
                                                    }
                                                    if($val["estado"]==7){
                                                        $datosPedidosEnProceso .= '<div class="estado generado"><div ></div> Generado</div>'.
                                                                                    '<div class="estado confirmado"><div ></div>Confirmado</div>'.
                                                                                    '<div class="estado preparando"><div ></div>Preparando</div>'.
                                                                                    '<div class="estado en-camino" style="background-color: #C0F6CC"><div style="background-color: #03F603"></div>En camino</div>';
                                                    }
                                                    
                $datosPedidosEnProceso .=    '</div>'.
                                            '</div>'.
                                            '<div class="detail">'.
                                                $val["direccion"].
                                            '</div>'.
                                            '<div class="go ">'.
                                                '<a>Ver detalle</a>'.
                                            '</div>'.
                                        '</div>'. 

                                    '</div>';
        echo $datosPedidosEnProceso; 
    }
    ?>  
    </div>

    <!--MODAL-1---------------------------------------------------------------- -->
    <?php
            $detallePedido = "";
            foreach ($resp_PedidosEnProceso as $key => $v) {
                $detallePedido =    
                    '<div class="ui tiny modal" id="V'.$v["pedido"].'" style="padding: 10px 10px 10px 10px;">'.
                        '<h3 class="modalTitulo">Detalle del pedido '.$v["pedido"].'</h3>'.
                        '<div class="container">'.
                            '<div class="block__container">'.
                                '<div class="block1">'.
                                    '<p class="detail--order"><b>Nombre: </b>'.$v["nombre"].'</p>'.
                                    '<p class="detail--order"><b>Fecha: </b>'.$v["fechaPedido"].'</p>'.
                                    '<p class="detail--order"><b>Hora: </b>'.$v["hora"].'</p>'.
                                '</div>'.
                                '<div class="block1">'.
                                    '<p class="detail--order"><b>Costo delivery: </b>S/'.$v["costoDelivery"].'</p>'.
                                    '<p class="detail--order"><b>Descuento: </b>S/ '.$v["descuento"].'</p>'.
                                    '<p class="detail--order"><b>Direccion: </b>'.$v["direccion"].'</p>'.
                                '</div>'.
                            '</div>'.
                            '<div class="block2">';
                                if($v["detalle"] != ""){
                                    $detallePedido .= '<table class="ui red compact celled selectable structured table">
                                                        <thead>
                                                            <tr>
                                                                <th >Descripción</th>
                                                                <th >Cant</th>
                                                                <th >Precio</th>
                                                                <th >SubTotal</th>
                                                                <th >Pedido en</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>';
                                                    
                                    foreach (json_decode($v["detalle"], true) as $k => $v2){
                                        $detallePedido .= 
                                                            '<tr>'.
                                                                '<td>'.'<p >'.$v2["descripcion"].'</p>'.'</td>'.
                                                                '<td>'.'<p >'.$v2["cantidad"].'</p>'.'</td>'.
                                                                '<td>'.'<p >S/'.$v2["precioUnitario"].'</p>'.'</td>'.
                                                                '<td>'.'<p >S/'.$v2["subtotal"].'</p>'.'</td>'.
                                                                '<td>'.'<p >'.$v2["afiliado"].'</p>'.'</td>'.
                                                            '</tr>';                            
                                    }
                                }
                                
                $detallePedido .=
                                    '</tbody>'.
                                '</table>'.
                            '</div>'.
                        '</div>'.
                        '<div class="actions">'.
                            '<div class="ui buttons">'.
                        '<button class="ui positive button btnPedidoCorrecto">Correcto</button>'.
                    '</div>'.
                '</div>'.
            '</div>';

            echo $detallePedido;
        }
    ?>    


<script>

    $(document).ready(function(){
        $(".card").click(function(){
            var datoID = this.dataset.id;
            $("#V"+datoID).modal('setting', 'closable', false).modal('show');
        });

        function refrescar(){
            $(".CardPedidos").load();
        }

        setTimeout(refrescar, 10000);
    });

    window.onload = function(){
        var tl = new TimelineLite({delay: 1}),
            firstBg = document.querySelectorAll('.text__first-bg'),
            secBg = document.querySelectorAll('.text__second-bg'),
            word  = document.querySelectorAll('.text__word');
        
        tl
            .to(firstBg, 0.2, {scaleX:1})
            .to(secBg, 0.2, {scaleX:1})
            .to(word, 0.1, {opacity:1}, "-=0.1")  
            .to(firstBg, 0.2, {scaleX:0})
            .to(secBg, 0.2, {scaleX:0});
    }
</script>