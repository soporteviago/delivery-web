<?php
require_once("../php_code/curl.php");
if (!isset($_SESSION)) {
    session_start();
}
$token = $_SESSION["adminToken"];
?>


<style>
    .ui.search>.results {
        display: none !important;
    }

    .ui.search {
        margin-bottom: 2%;
    }

    .ui.input {
        width: 25%;
    }

    .container2 {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        /*align-items: center;*/
    }

    .block {
        flex-basis: 32%;
        margin: 2px 2px 30px 2px;
        border: silver 1px solid;
        padding: 10px 15px;
        box-shadow: black -1px 2px 2px;
        background-color: white;
        border-radius: 15px;
    }

    .block4 {
        flex-basis: 25%;
        margin: 2px 2px 30px 2px;
        border: silver 1px solid;
        padding: 10px 15px;
        box-shadow: black -1px 2px 2px;
        background-color: white;
        border-radius: 15px;
    }

    .block5 {
        flex-basis: 73%;
        margin: 2px 2px 30px 2px;
        border: silver 1px solid;
        padding: 10px 15px;
        box-shadow: black -1px 2px 2px;
        height: fit-content;
        background-color: white;
        border-radius: 15px;
    }

    .section {
        width: 100%;
        display: flex;
        flex-wrap: wrap;
    }

    .section p {
        margin: 5px 5px 5px 0;
    }

    .block__text .section>p {
        overflow: hidden;
        text-overflow: ellipsis;
    }

    h3 {
        position: relative;
        top: -10px;
        color: white;
        margin: -1px -15px 0px -15px;
        padding: 10px 10px;
        border-radius: 15px 15px 0px 0px;
    }

    .header-1{
        background-color: cornflowerblue;
    }

    .header-2{
        background-color: cadetblue;
    }

    .header-3{
        background-color: darkcyan;
    }

    .header-4{
        background-color: navy;
    }

    .header-5{
        background-color: slategray;
    }

    table {
        text-align: center;
        border-collapse: collapse;
        table-layout: fixed;
        font-size: 14px;
        width: 100%;
    }

    td,
    th {
        padding: 5px;
    }

    th {
        color: white;
        background-color: darkslateblue;
        font-family: Arial, Helvetica, sans-serif;
    }

    tr:nth-child(even) {
        background: #e6ebf5;
    }
</style>

<div class="container">

    <div class="ui search">
        <div class="ui icon input">
            <input class="prompt" type="text" placeholder="Ingresar número del pedido...">
            <i class="search icon"></i>
        </div>
    </div>

    <!--SECTION -------------------------------------------------------------************************-->
    <div class="container2">

        <!-- INFO BLOQUE 1 -*****************************************-->
        <div class="block">
            <div class="block__text">
                <h3 class="header-1">Datos Personales del Cliente</h3>

                <div class="section">
                    <p><b>Nombres y Apellidos: </b></p>
                    <p id="nombres_apellidos">...</p>
                </div>

                <div class="section">
                    <p><b>Numero de documento: </b></p>
                    <p id="numeroDocumento">...</p>
                </div>

                <div class="section">
                    <p><b>Celular: </b></p>
                    <p id="celular">...</p>
                </div>

                <div class="section">
                    <p><b>Coordenadas: </b></p>
                    <p id="coordenadas">...</p>
                </div>

                <div class="section">
                    <p><b>Email: </b></p>
                    <p id="email">...</p>
                </div>

                <div class="section">
                    <p><b>Dirección: </b></p>
                    <p id="direccion">...</p>
                </div>

                <div class="section">
                    <p><b>Ubigeo: </b></p>
                    <p id="ubigeo">...</p>
                </div>

            </div>
        </div>

        <!-- INFO BLOQUE 2 -*****************************************-->
        <div class="block">
            <div class="block__text">
                <h3 class="header-2">Información del Pedido</h3>
                <div class="section">
                    <p><b>Numero de pedido: </b>#</p>
                    <p id="idPedido">...</p>
                </div>

                <div class="section">
                    <p><b>Costo de delivery: </b>S/</p>
                    <p id="costoDelivery">...</p>
                </div>

                <div class="section">
                    <p><b>Descuento: </b>S/</p>
                    <p id="descuento">...</p>
                </div>



                <div class="section">
                    <p><b>Estado: </b></p>
                    <p id="estado">...</p>
                </div>

                <div class="section">
                    <p><b>Hora del pedido: </b></p>
                    <p id="hora">...</p>
                </div>

                <div class="section">
                    <p><b>Fecha de confirmación: </b></p>
                    <p id="fechaConfirmacion">...</p>
                </div>

                <div class="section">
                    <!--**********************************************-->
                    <p><b>Medio de pago: </b></p>
                    <p id="medio_pago">...</p>
                </div>

                <div class="section">
                    <p><b>Adicionales: </b></p>
                    <p id="adicionales">...</p>
                </div>

                <div class="section">
                    <p><b>Monto de pago: </b>S/</p>
                    <p id="montoPago">...</p>
                </div>

            </div>
        </div>


        <!-- INFO BLOQUE 3 -*****************************************-->
        <div class="block">
            <div class="block__text">
                <h3 class="header-3">Información para el Envio</h3>
                <div class="section">
                    <p><b>Nombre de la dirección: </b></p>
                    <p id="nombreDireccion">...</p>
                </div>

                <div class="section">
                    <p><b>Repartidor: </b></p>
                    <p id="nombreRepartidor">...</p>
                </div>

                <div class="section">
                    <p><b>Email del repartidor: </b></p>
                    <p id="emailRepartidor">...</p>
                </div>

                <div class="section">
                    <p><b>Referencia: </b></p>
                    <p id="referencia">...</p>
                </div>

                <div class="section">
                    <p><b>Celular cliente: </b></p>
                    <p id="telefono">...</p>
                </div>

                <div class="section">
                    <p><b>Celular N°1 del repartidor: </b></p>
                    <p id="telefonoRepartidor">...</p>
                </div>

                <div class="section">
                    <p><b>Celular N°2 del repartidor: </b></p>
                    <p id="telefonoRepartidor2">...</p>
                </div>

            </div>
        </div>


        <!-- INFO BLOQUE 4 -*****************************************-->
        <div class="block4">
            <div class="block__text">
                <h3 class="header-4">Información adicional</h3>

                <div class="section">
                    <p><b>Fecha de entrega: </b></p>
                    <p id="fechaEntrega">...</p>
                </div>

                <div class="section">
                    <p><b>Fecha del pedido: </b></p>
                    <p id="fechaPedido">...</p>
                </div>

                <div class="section">
                    <p><b>Fecha del proveedor: </b></p>
                    <p id="fechaProveedor">...</p>
                </div>

                <div class="section">
                    <p><b>Fecha de recepción: </b></p>
                    <p id="fechaRecepcion">...</p>
                </div>

                <div class="section">
                    <p><b>Fecha del repartidor: </b></p>
                    <p id="fechaRepartidor">...</p>
                </div>

                <div class="section">
                    <p><b>Historial: </b></p>
                    <p id="historial">...</p>
                </div>
            </div>
        </div>

        <!-- INFO BLOQUE 5 -*****************************************-->
        <div class="block5">
            <h3 class="header-5">Detalle Pedido</h3>
            <div id="divTabla"></div>
        </div>


    </div>

</div>

<script>
    var dataPedido = "";

    $(document).ready(function() {

        try {
            $('.ui.search').search({
                apiSettings: {
                    url: 'https://api.aqupe.com/v1/pedidos/buscar/{query}/' + "<?php echo $token; ?>"
                },
                type: 'standard',
                minCharacters: 2,
                searchFields: 'name',
                searchFullText: false,
                onResults: function(response) {
                    dataPedido = response.data;
                    $("table").remove();
                    //console.log(dataPedido[0]["detalle"]); AGREGAR DETALLE 

                    if (response.error) {
                        document.getElementById("idPedido").innerHTML = "...";
                        document.getElementById("nombres_apellidos").innerHTML = "...";
                        document.getElementById("numeroDocumento").innerHTML = "...";

                        document.getElementById("celular").innerHTML = "...";

                        document.getElementById("coordenadas").innerHTML = "...";
                        document.getElementById("costoDelivery").innerHTML = "...";
                        document.getElementById("descuento").innerHTML = "...";
                        document.getElementById("direccion").innerHTML = "...";
                        document.getElementById("email").innerHTML = "...";

                        document.getElementById("emailRepartidor").innerHTML = "...";
                        document.getElementById("estado").innerHTML = "...";
                        document.getElementById("fechaConfirmacion").innerHTML = "...";
                        document.getElementById("fechaEntrega").innerHTML = "...";
                        document.getElementById("fechaPedido").innerHTML = "...";
                        document.getElementById("fechaProveedor").innerHTML = "...";
                        document.getElementById("fechaRecepcion").innerHTML = "...";
                        document.getElementById("fechaRepartidor").innerHTML = "...";

                        document.getElementById("historial").innerHTML = "...";
                        document.getElementById("hora").innerHTML = "...";

                        document.getElementById("medio_pago").innerHTML = "...";
                        document.getElementById("adicionales").innerHTML = "...";
                        document.getElementById("montoPago").innerHTML = "...";
                        document.getElementById("nombreDireccion").innerHTML = "...";

                        document.getElementById("nombreRepartidor").innerHTML = "...";
                        document.getElementById("referencia").innerHTML = "...";
                        document.getElementById("telefono").innerHTML = "...";
                        document.getElementById("telefonoRepartidor").innerHTML = "...";
                        document.getElementById("telefonoRepartidor2").innerHTML = "...";
                        document.getElementById("ubigeo").innerHTML = "...";
                    } else {
                        //console.log(response);
                        document.getElementById("idPedido").innerHTML = dataPedido[0]["idPedido"];
                        document.getElementById("nombres_apellidos").innerHTML = dataPedido[0]["nombres"] + " " + dataPedido[0]["apellidos"];
                        document.getElementById("numeroDocumento").innerHTML = dataPedido[0]["numeroDocumento"];

                        document.getElementById("celular").innerHTML = dataPedido[0]["celular"];

                        document.getElementById("coordenadas").innerHTML = dataPedido[0]["coordenadas"];
                        document.getElementById("costoDelivery").innerHTML = dataPedido[0]["costoDelivery"];
                        document.getElementById("descuento").innerHTML = dataPedido[0]["descuento"];
                        document.getElementById("direccion").innerHTML = dataPedido[0]["direccion"];
                        document.getElementById("email").innerHTML = dataPedido[0]["email"];

                        document.getElementById("emailRepartidor").innerHTML = dataPedido[0]["emailRepartidor"];
                        document.getElementById("estado").innerHTML = dataPedido[0]["estado"];
                        document.getElementById("fechaConfirmacion").innerHTML = dataPedido[0]["fechaConfirmacion"];
                        document.getElementById("fechaEntrega").innerHTML = dataPedido[0]["fechaEntrega"];
                        document.getElementById("fechaPedido").innerHTML = dataPedido[0]["fechaPedido"];
                        document.getElementById("fechaProveedor").innerHTML = dataPedido[0]["fechaProveedor"];
                        document.getElementById("fechaRecepcion").innerHTML = dataPedido[0]["fechaRecepcion"];
                        document.getElementById("fechaRepartidor").innerHTML = dataPedido[0]["fechaRepartidor"];

                        document.getElementById("historial").innerHTML = dataPedido[0]["historial"];
                        document.getElementById("hora").innerHTML = dataPedido[0]["hora"];

                        document.getElementById("medio_pago").innerHTML = dataPedido[0]["medio_pago"];
                        document.getElementById("adicionales").innerHTML = dataPedido[0]["adicionales"];
                        document.getElementById("montoPago").innerHTML = dataPedido[0]["montoPago"];
                        document.getElementById("nombreDireccion").innerHTML = dataPedido[0]["nombreDireccion"];

                        document.getElementById("nombreRepartidor").innerHTML = dataPedido[0]["nombreRepartidor"];
                        document.getElementById("referencia").innerHTML = dataPedido[0]["referencia"];
                        document.getElementById("telefono").innerHTML = dataPedido[0]["telefono"];
                        document.getElementById("telefonoRepartidor").innerHTML = dataPedido[0]["telefonoRepartidor"];
                        document.getElementById("telefonoRepartidor2").innerHTML = dataPedido[0]["telefonoRepartidor2"];
                        document.getElementById("ubigeo").innerHTML = dataPedido[0]["ubigeo"];


                        var contenedor = document.getElementById("divTabla");
                        var table = document.createElement('table');
                        var thead = document.createElement('thead');
                        var tbody = document.createElement('tbody');
                        table.appendChild(thead);

                        var tr = document.createElement('tr');
                        var array = ['Afiliado', 'Cant', 'Descripción', 'Nota', 'Precio U.', 'SubTotal'];

                        for (var j = 0; j < array.length; j++) {
                            var th = document.createElement('th'); //column
                            var text = document.createTextNode(array[j]); //text-cell
                            th.appendChild(text);
                            tr.appendChild(th);
                        }
                        thead.appendChild(tr);
                        table.appendChild(thead);
                        table.appendChild(tbody);

                        var campos = ["afiliado", "cantidad", "descripcion", "nota", "precioUnitario", "subtotal"]

                        var ArrayDetalle = JSON.parse(dataPedido[0]["detalle"]);
                        ArrayDetalle.forEach(element => {
                            console.log(element)
                            var tr = document.createElement('tr');

                            for (var j = 0; j < campos.length; j++) {
                                eval('td' + (j + 1) + '= document.createElement("td");');
                                eval('text' + (j + 1) + '= document.createTextNode("' + element[campos[j]] + '");');
                                eval('td' + (j + 1) + '.appendChild(text' + (j + 1) + ');');
                                eval('tr.appendChild(td' + (j + 1) + ');');
                            }

                            tbody.appendChild(tr);
                            /*  afiliado, cantidad, descripcion, idAfiliado, idProducto, imagen, nota, precioUnitario, subtotal */
                        });
                        contenedor.appendChild(table);
                    }
                }
            });
        } catch (error) {
            alert(error)
        }



    });
</script>


