<?php

include_once("../ajax/ajax.php");

$ajax = new NewAjax();

$response = $ajax->DatosPedidosAsignarRepartidor();

$responseRepartidor = $ajax->DatosRepartidor();

?>



<table class="ui red compact celled selectable structured table" style="text-align:center; background-color: white; color: black; opacity: 0.7;">

    <thead>

        <tr>

            <th rowspan="2" Style="width: 3%;"># Pedido</th>

            <th rowspan="2" Style="width: 6%;">Fecha del Pedido</th>

            <th rowspan="2" Style="width: 4%;">Hora</th>

            <th rowspan="2" Style="width: 50%; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">Detalle Afiliados</th>

            <th rowspan="2" Style="width: 30%; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">Detalle Pedido</th>

            <th colspan="3" Style="width: 7%;">Acción</th>

        </tr>



        <tr>

            <th>Asignar repartidor</th>

        </tr>

    </thead>





    <tbody id="">

        <?php

        foreach (json_decode($response, true) as $key => $val) {
            $jsondetalle = json_decode($val["detalle"], true);
            //var_dump($jsondetalle[0]);
            $detalle = "";
            $afiliados = "";

            //TABLA DETALLE PEDIDO -------------------------------------------------------------

            if (is_array($jsondetalle) && count($jsondetalle) > 0) {

                $detalle = '<table class="ui inverted teal compact celled selectable collapsing structured table" style="margin: 5px 5px 5px 5px; text-align:center; width: 100%;">' .

                    '<thead><tr>' .

                    '<th rowspan="2" Style="width: 5%;">Cant</th>' .

                    '<th rowspan="2" Style="width: 65%; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">Producto</th>' .



                    '</tr></thead>';

                if (isset($jsondetalle)) {

                    for ($i = 0; $i < count($jsondetalle); $i++) {

                        //var_dump(array($val['detalle']));





                        $detalle .=  "<tbody>" .



                            "<tr>" .

                            "<td>" . $jsondetalle[$i]["cantidad"] . "</td>" . //($val['detalle'][$i]['descripcion'])

                            "<td>" . ucfirst(strtolower($jsondetalle[$i]['descripcion'])) . "</td>" .



                            "</tr></tbody>";
                    }
                }

                $detalle .= "</table>";
            }



            //TABLA AFILIADO -------------------------------------------------------------

            if (count($val["afiliados"])) {

                $afiliados = '<table class="ui inverted blue compact celled selectable collapsing structured table" style="margin: 5px 5px 5px 5px; text-align:center; width: 100%;">' .

                    '<thead><tr>' .

                    '<th rowspan="2" Style="width: 5%;">ID</th>' .

                    '<th rowspan="2" Style="width: 20%; white-space: nowrap; text-overflow: ellipsis; overflow: hidden;">Nombre</th>' .

                    '<th rowspan="2" Style="width: 40%;">Dirección</th>' .

                    '<th rowspan="2" Style="width: 20%;">Referencia</th>' .

                    '</tr></thead>';





                //echo count($val["afiliados"]);

                for ($i = 0; $i < count($val["afiliados"]); $i++) {



                    foreach ($val["afiliados"][$i] as $k => $value) {



                        if (isset($value['idAfiliado'])) {

                            //var_dump( $value);



                            $afiliados .=  "<tbody>" .

                                "<tr>" .

                                "<td>" . $value["idAfiliado"] . "</td>" .

                                "<td>" . ucfirst(strtolower($value['nombreComercial'])) . "</td>" .

                                "<td>" . $value['direccion'] . "</td>" .

                                "<td>" . $value['referencia'] . "</td>" .

                                "</tr></tbody>";
                        }
                    }
                }

                $afiliados .= "</table>";
            }



            //MOSTRAR DATOS EN LA TABLA ---------------------------------------------------------------



            //if(isset($val["afiliados"][0][0]['idAfiliado'])){

            echo



            '<tr id="TR' . $val["pedido"] . "-" . $val["afiliados"][0][0]['idAfiliado'] . '">' .

                '<td>' . $val["pedido"] . '</td>' .

                '<td>' . $val["fechaPedido"] . '</td>' .

                '<td>' . $val["hora"] . '</td>' .

                '<td>' . ($afiliados) . '</td>' .

                '<td>' . ($detalle) . '</td>' .

                '<td> <i' . ' id="' . $val["pedido"] . "-" . $val["afiliados"][0][0]['idAfiliado'] . '" class="iu big motorcycle icon button btnAsignarRepartidor" style="cursor: pointer;">' . '</i></td>'



                . '</tr>';

            //}



        }

        ?>

    </tbody>



</table>



<!--MODAL-1---------------------------------------------------------------- -->

<div class="ui large modal Ventana1" style="padding: 10px 10px 10px 10px;">

    <h1 class="header modalTitulo">Seleccionar repartidor</h1>



    <table id="" class="ui red compact celled selectable structured table" style="text-align:center;" method="post" size=10>

        <thead>

            <tr>

                <th rowspan="2" Style="width: 2%;">ID</th>

                <th rowspan="2" Style="width: 35%;">Nombres</th>

                <th rowspan="2" Style="width: 8%;">Numero documento</th>

                <th rowspan="2" Style="width: 12%;">Contacto</th>

                <th rowspan="3" Style="width: 33%;">Estado</th>

            </tr>



        </thead>



        <tbody>



            <?php

            foreach ($responseRepartidor as $key => $val) {

                echo

                '<tr>' .

                    '<td>' . $val["id"] . '</td>' .

                    '<td>' . $val["nombres"] . '</td>' .

                    '<td>' . $val["numeroDoc"] . '</td>' .

                    '<td>' . $val["telefono"] . ' / ' . $val["telefono2"] . '</td>' .



                    '<td>' .

                    '<label class="ui green tag label" style="margin-right: 3%; width: 36%;"> <input class="inpOpcion btnAsignado" type="radio" id="A' . $val["id"] . '" name="estados" value="' . $val["id"] . '"> Asignado</label>' .

                    '<label class="ui orange tag label" style="margin-right: 3%; width: 36%;"> <input class="inpOpcion btnNoDisponible" type="checkbox" id="P' . $val["id"] . '" name="estados" value="NoDisponible"> No Disponible</label>' .

                    '</td>'

                    . '</tr>';
            }

            ?>

        </tbody>

    </table>



    <div class="actions">

        <div class="ui buttons">

            <button class="ui negative button">Cancelar</button>

            <div class="or"></div>

            <button class="ui positive button AccionAsignar">Asignar</button>

        </div>

    </div>



</div>





<!--Script de los botones y el modal -------------------- -->

<script>
    var datoI = "";

    $(document).ready(function() {

        //MODAL ASIGNAR REPARTIDOR --------------------------------------------------------------------------

        $(".btnAsignarRepartidor").click(function() {

            datoI = $(this).closest('i').attr('id');

            console.log(datoI);

            $('.modal.Ventana1').modal('setting', 'closable', false).modal('show');

        });



        //CHECKBOX DE ESTADOS - ASIGNAR REPARTIDOR --------------------------------------------------------------------------

        $('.btnAsignado').click(function() {

            if ($(this).prop('checked')) {

                $(this).closest("tr").find('.btnNoDisponible').prop('checked', false); //Desmarcar casilla por default

            }

        });



        $('.btnNoDisponible').click(function() {

            if ($(this).prop('checked')) {

                $(this).closest("tr").find('.btnAsignado').prop('checked', false); //Desmarcar casilla por default

            }

        });







        //ASIGNAR REPARTIDOR DE LA LISTA-----------------------------------------------

        $('.AccionAsignar').click(function() {

            var Pedido = "";

            var idRepartidor = "";

            var historial = "";

            let Caracter = "";



            //ARREGLAR CODIGO ---<>



            const rbs = document.getElementsByName("estados");

            for (var i = 0; i < rbs.length; i++) {



                if (rbs[i].checked) {

                    console.log(rbs[i].value);

                    idRepartidor = rbs[i].value;

                }

            }



            for (let i = 0; i < datoI.length; i++) {

                Caracter = datoI.substr(i, 1);



                if (Caracter != "-") {

                    Pedido = Pedido + Caracter;

                } else {

                    datoI = datoI.substr((i + 1), datoI.length);

                    IdAfiliado = datoI;

                }

            }





            $.ajax({

                method: "POST",

                url: "php_code/ajax.php",

                data: {
                    funcion: "asignarRepartidor",
                    text: Pedido,
                    text2: idRepartidor
                },

                success: function(response) {



                    if (response.error === true) {

                        alert(response.error);

                    } else {

                        //alert(Pedido+""+idRepartidor);

                        console.log(response);

                        //Oculta y Remueve el Modal ya utilizado ----

                        $('.modal.Ventana1').modal('hide');

                        $('.modal.Ventana1').remove();

                        reloadTable();



                    }



                }



            });



        });



    });
</script>