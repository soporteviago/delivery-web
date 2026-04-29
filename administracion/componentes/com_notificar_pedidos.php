<?php
    include_once("../ajax/ajax.php");
    $ajax = new NewAjax();
    $response = $ajax->DatosPedido();
?>

        <table id="" class="ui red compact celled selectable structured table" style="text-align:center; background-color: white; color: black; opacity: 0.7;">
            <thead >
                <tr >
                    <th rowspan="2" Style="width: 5%;"># Pedido</th>
                    <th rowspan="2" Style="width: 10%;">Fecha Conf.</th>
                    <th rowspan="2" Style="width: 8%;">Tiempo</th>
                    <th rowspan="2" Style="width: 8%;">Afiliados</th>
                    <th rowspan="2" Style="width: 9%;">Contacto</th>
                    <th colspan="3" Style="width: 60%;">Acciones</th>
                </tr>

                <tr>
                    <th Style="width: 70%;">Detalle</th>
                    <th Style="width: 15%;">Confirmar <br> notificación</th>
                    <th Style="width: 15%;">Notificar</th>
                </tr>
            </thead>

            <tbody>
                <?php 
                    foreach ($response as $key => $val) {

                        $detalle = "";
                        if (count($val["detalle"])>0) {
                            $detalle = '<table class="ui inverted blue compact celled selectable collapsing structured table" style="margin: 5px 5px 5px 5px; text-align:center; width: 100%;">'.
                                        '<thead><tr>'.
                                            '<th rowspan="2" Style="width: 8%;">Cant</th>'.
                                            '<th rowspan="2" Style="width: 62%; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">Producto</th>'.
                                            '<th rowspan="2" Style="width: 15%;">Precio</th>'.
                                            
                                        '</tr></thead>';
                            for ($i=0; $i < count($val["detalle"]) ; $i++) { 

                                $detalle.=                                
                                            "<tbody><tr>".
                                                "<td>".$val["detalle"][$i]['cantidad']."</td>".
                                                "<td>".ucfirst(strtolower($val["detalle"][$i]['producto']))."</td>".
                                                "<td>".$val["detalle"][$i]['precioUnitario']."</td>".
                                                
                                            "</tr></tbody>";
                            }
                            $detalle .= "</table>";
                        }

                        $detallePedidosConfirmar = '<tr id="TR'.$val["pedido"]."-".$val["idAfiliado"].'">'.
                                '<td>'.$val["pedido"].'</td>'.
                                '<td>'.$val["fechaPedido"].'</td>'.
                                '<td>'.$val["hora"].'</td>'.
                                '<td>'.$val["razonSocial"].'</td>';

                        if($val["telefono"] != "NaN" && $val["telefono2"] != "NaN"){
                            //print($val["telefono2"]);
                            $detallePedidosConfirmar .= '<td><i class="mobile alternate icon"></i>'.$val["telefono"].'<br><i class="mobile alternate icon"></i>'.$val["telefono2"].'</td>';
                        }else if($val["telefono2"] == "NaN"){
                            $detallePedidosConfirmar .= '<td><i class="mobile alternate icon"></i>'.$val["telefono"].'</td>';
                        }else{
                            $detallePedidosConfirmar .= '<td><i class="mobile alternate icon"></i></td>';
                        }

                        $detallePedidosConfirmar .= '<td>'.($detalle).'</td>'.
                                '<td> <i'.' id="'.$val["pedido"]."-".$val["idAfiliado"].'" class="iu big check square icon button btnConfirmar" style="cursor: pointer;">'.'</i></td>'.
                                '<td> <i'.' id="'.$val["pedido"]."_".$val["idAfiliado"].'" class="iu big bell outline icon button btnNotificar" style="cursor: pointer;">'.'</i></td>'
                            .'</tr>';

                        echo $detallePedidosConfirmar;
                    }
                ?>
            </tbody>

        </table>


        <!--MODAL-1--------------------------- -->
    <div class="ui mini modal Ventana1">
        <div class="header">Confirmar notificación al afiliado</div>
        <div class="content">
            <div class="iu items">
                <div class="item">
                    <p>¿Estás seguro de que quieres confirmar la notificación al afiliado?</p>
                </div>
            </div>
        </div>

        <div class="actions">
            <div class="ui buttons">
                <button class="ui negative button" >Cancelar</button>
                <div class="or"></div>
                <button class="ui positive button AccionConfirmar">Confirmar</button>
            </div>
        </div>

        </div>
    <!--___________________________________________-->  

    <!--MODAL-2--------------------------- -->
    <div class="ui mini modal Ventana2">
        <div class="header">Confirmar notificación PUSH</div>
        <div class="content">
            <div class="iu items">
                <div class="item">
                    <p>¿Estás seguro de que quieres confirmar la notificación PUSH?</p>
                </div>
            </div>
        </div>

        <div class="actions">
            <div class="ui buttons">
                <button class="ui negative button" >Cancelar</button>
                <div class="or"></div>
                <button class="ui positive button AccionNotificar">Confirmar</button>
            </div>
        </div>
    </div>
    <!--___________________________________________-->


    <script>
        var datoTR ="";
        $(document).ready(function(){
            //BOTON 1 --------------------------------------------------------------------------
            $(".btnConfirmar").click(function() {
                datoTR = $(this).closest('i').attr('id');
                console.log(datoTR);
                $('.mini.modal.Ventana1').modal('setting', 'closable', false).modal('show');
            });


            $('.AccionConfirmar').click(function(){
                var Pedido = "";
                var IdAfiliado = "";
                let Caracter = "";

                //console.log(datoTR);

                for (let i = 0; i < datoTR.length; i++) {
                    Caracter = datoTR.substr(i,1);

                    if(Caracter!="-"){
                        Pedido = Pedido + Caracter;
                    }else{
                        datoTR = datoTR.substr((i+1),datoTR.length);
                        IdAfiliado = datoTR;
                    }
                }

                $.ajax({
                    method: "POST",
                    url: "php_code/ajax.php",
                    data: {funcion: "enviar", text: Pedido, text2: IdAfiliado},
                    success: function(response) {
                        if (response.error === true) {
                            alert(response.message);
                        }else{
                            $('.modal.Ventana1').modal('hide');
                            $('.modal.Ventana1').remove();
                            $('.modal.Ventana2').modal('hide');
                            $('.modal.Ventana2').remove();
                            reloadTable();
                        }
                    }
                });

                console.log("Pedido:"+Pedido);
                console.log("Afiliado: "+IdAfiliado);

            });


            //BOTON 2 --------------------------------------------------------------------------
            $(".btnNotificar").click(function() {
                datoTR = $(this).closest('i').attr('id');
                console.log(datoTR);
                $('.mini.modal.Ventana2').modal('setting', 'closable', false).modal('show');
            });

            $('.AccionNotificar').click(function(){
                var Pedido = "";
                var IdAfiliado = "";
                let Caracter = "";

                for (let i = 0; i < datoTR.length; i++) {
                    Caracter = datoTR.substr(i,1);

                    if(Caracter!="_"){
                        Pedido = Pedido + Caracter;
                    }else{
                        datoTR = datoTR.substr((i+1),datoTR.length);
                        IdAfiliado = datoTR;
                    }
                }

                $.ajax({
                    method: "POST",
                    url: "ajax.php",
                    data: {funcion: "n_push", text: Pedido, text2: IdAfiliado},
                    success: function(response) {
                        console.log(response);
                        if (response.success === true) {
                            alert(response.message);
                        }else{
                            document.getElementById(Pedido+"_"+IdAfiliado).classList.add("green");
                        }
                    }
                });

                console.log("Pedido:"+Pedido);
                console.log("Afiliado: "+IdAfiliado);

            });
        })
    </script>