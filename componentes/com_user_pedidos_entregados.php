<?php
include_once("../php_code/ajax_user.php");
$ajax = new NewAjax();
$resp_PedidosEntregados = $ajax->DatosPedidosEntregados();

$datosPedidosEntregados = "";
//var_dump($resp_PedidosEntregados[1]); 
?>

<body class="flex items-center justify-center">
    <div class="order__inner">
        <table class="TablaPedido">
            <thead class="theadFirst">
                <tr class="trFirst">
                    <th >Pedido</th>
                    <th >Fecha</th>
                    <th >Hora</th>
                    <th >Monto de pago</th>
                    <!-- <th >Costo de delivery</th>
                    <th >Descuento</th> -->
                    <th >Estado</th>
                    <th >Medio de pago</th>
                    <!-- <th >Fecha de pago</th> -->
                    <th >Referencia</th>
                    <th >Dirección</th>
                </tr>
            </thead>

            <tbody >
                <?php
                try {
                    if(count($resp_PedidosEntregados[0])>0){

                        foreach ($resp_PedidosEntregados[0] as $key => $val) {
                            $datosPedidosEntregados =   '<tr class="trFirst" style="border-top: #1F5F6D 2px solid;">
                                                            <td class="FirstTD tdFirst" data-head="Pedido: " >#' . $val["pedido"] . '</td>'.
                                                            '<td class="tdFirst" data-head="Fecha pedido: " >' . $val["fechaPedido"] . '</td>'.
                                                            '<td class="tdFirst" data-head="Hora: " class=" ">' . $val["hora"] . '</td>'.
                                                            '<td class="tdFirst" data-head="Monto de pago: " class=" ">S/' . $val["montoPago"] . '</td>'.
                                                            // <td data-head="Costo de delivery: " class=" ">S/' . $val["costoDelivery"] . '</td>
                                                            // '<td data-head="Descuento: " class=" ">S/' . $val["descuento"] . '</td>
                                                            '<td class="tdFirst" data-head="Estado: " class=" ">' . $val["estado"] . '</td>';
    
                            if (($val["medio_pago"]) == null) {
                                $datosPedidosEntregados .= '<td class="tdFirst" data-head="Medio de pago: " > - </td>';
                            } else if (strlen($val["medio_pago"]) > 0) {
                                $datosPedidosEntregados .= '<td class="tdFirst" data-head="Medio de pago: " >' . $val["medio_pago"] . '</td>';
                            }
    
                            // if (($val["fechaPago"]) == null) {
                            //     $datosPedidosEntregados .= '<td class="tdFirst" data-head="Fecha de pago: " > - </td>';
                            // } else if ((!$val["fechaPago"]) == null) {
                            //     $datosPedidosEntregados .= '<td class="tdFirst" data-head="Fecha de pago: " >' . $val["fechaPago"] . '</td>';
                            // }
    
    
                            $datosPedidosEntregados .=
                                                            '<td class="tdFirst" data-head="Referencia: ">' . $val["nombre"] . 'sssssssssssssssssssssssssssssssssss</td>' .
                                                            '<td class="tdFirst" data-head="Dirección: " >' . $val["direccion"] . 'asdddddddsadsadsdadasdasdsass</td>' ;
                                                        '</tr>';
                
                            if ($val["detalle"] != 'null') {
                                    $datosPedidosEntregados .= '<tr class="trFirst" style="border-bottom: #1F5F6D 2px solid;">
                                                                    <td class="tdFirst" colspan="8">'.
                                                                    '<div class="ui styled fluid accordion" style="margin-top: -16px;">
                                                                        <div class="title">
                                                                            <i class="dropdown icon"></i>
                                                                            Detalle pedidos
                                                                        </div>' .
    
                                                                        '<div class="content">' .
                                                                            '<table class="SubTabla">' .
                                                                                '<thead>' .
                                                                                    '<tr>' .
                                                                                        '<th >Descripción</th>
                                                                                        <th >Cantidad</th>
                                                                                        <th >Precio</th>
                                                                                        <th >SubTotal</th>
                                                                                        <th >Pedido en</th>
                                                                                    </tr>
                                                                                </thead>'.
                                                                                '<tbody>';
    
                                foreach (json_decode($val["detalle"], true) as $k => $v) {
                                                $datosPedidosEntregados .= '<tr >' .
                                                                                '<td data-head="Descripción: " class="SecondTD ">' . $v["descripcion"] . '</td>' .
                                                                                '<td data-head="Cantidad: " >' . $v["cantidad"] . '</td>' .
                                                                                '<td data-head="Precio Unidad: " >' . $v["precioUnitario"] . '</td>' .
                                                                                '<td data-head="SubTotal: " >' . $v["subtotal"] . '</td>' .
                                                                                '<td data-head="Pedido en: " >' . $v["afiliado"] . '</td>' .
                                                                            '</tr>';
                                }
    
                                                    $datosPedidosEntregados .=
                                                                        '</tbody>' .
                                                                    '</table>' .
                                                                '</div>'.
                                                            '</div>';
                            }else{
                                $datosPedidosEntregados .= '<tr class="trFirst" style="border-bottom: #1F5F6D 2px solid;"> 
                                                                <td colspan="11">'.
                                                                    '<div>No registra pedidos</div>'; 
                            }
    
                            $datosPedidosEntregados .= '</td></tr>';
                            echo $datosPedidosEntregados;
                        }
                    }
                } catch (\Throwable $th) {
                    //throw $th;
                }
                
                ?>

            </tbody>
        </table>
    </div>

    <div class="page__numbers">
        <div class="center">
            <ul class="pagination">
                <li><a href="#">«</a></li>
                    <?php
                        for ($i = 0; $i < substr($resp_PedidosEntregados[1], 2); $i++) {
                            echo '<li><a class="click" id="' . ($i + 1) . '" >' . ($i + 1) . '</a></li>';
                        }
                    ?>
                <li><a href="#">»</a></li>
            </ul>
        </div>
    </div>
</body>

<script>
    $(document).ready(function() {

        $('.ui.accordion').accordion();

        document.querySelectorAll(".click").forEach(page => {
            page.addEventListener("click", numberPage => {
                const id = numberPage.target.getAttribute("id");
                console.log(id);
            });
        });

        function refrescar(){
            $(".TablaPedido").load();
        }

        setTimeout(refrescar, 10000);
    });
</script>