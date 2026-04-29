<div class="filter--select">
    <h3 class="title-select">SELECCIONAR TIPO DE RECIBO: </h3>
    <select class="ui search selection dropdown typeDOC" id="select-type">
        <option value="repartidor">Repartidor</option>
        <option value="afiliado">Afiliado</option>
    </select>
</div>


<div class="DocumentHTML-Repartidor">

    <!-- Opcion de YAPE => especificar numero -->
    <!-- DNI - periodo - TipoPago - NroYape o NroCta -->
    <div class="section__header">
        <div>
            <h3>Sistema de gestion de pagos</h3>
        </div>
        <div>
            <h3>Recibo de cancelación de pago</h3>
        </div>
    </div>

    <form action="modelos_doc/modelo_recibo_cancelacion.php" method="post" target="_blank">
        <div class="section__content">
            <div class="content__info">
                <h4 class="personal__heading">Datos del repartidor</h4>
                <div class="content--block">
                    <h5 class="first_option">DNI: </h5>
                    <input class="input_DNI" type="text" maxlength="18" placeholder="buscar dni..." name="dni" required>
                    <svg xmlns="http://www.w3.org/2000/svg" class="input-icon" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>

                <div class="content--block">
                    <h5>Nombres y Apellidos: </h5> <input class="input_Nom_Ape" type="text" placeholder="Juan Perez..." name="Nombres_Apellidos" readonly>
                </div>

                <div class="content--block">
                    <h5>Dirección: </h5> <input class="input_Direccion" type="text" placeholder="Av. ejemplo - direccion Y-1 ..." name="direccion" readonly>
                </div>

                <div class="content--block">
                    <h5>Telefono 1: </h5> <input class="input_Telf1" type="text" placeholder="123456789..." name="telefono1" readonly>
                </div>

                <div class="content--block">
                    <h5>Telefono 2: </h5> <input class="input_Telf2" type="text" placeholder="987654321..." name="telefono2" readonly>
                </div>

                <div class="content--block">
                    <h5>Correo: </h5> <input class="input_Correo" type="email" placeholder="ejemplo@gmail.com..." name="correo" readonly>
                </div>
            </div>


            <div class="content__info">
                <h4 class="personal__heading">Información adicional</h4>

                <div class="content--block">
                    <h5>Fecha de inicio: </h5> <input class="input_FechaInicio" type="date" name="fecha_inicio" readonly>
                </div>

                <!-- <div class="content--block">
                    <h5>Periodo de trabajo: </h5>
                    <select class="ui search selection dropdown" id="search-select--1" name="periodo_trabajo" readonly>
                        <option value="semanal">Semanal</option>
                        <option value="quincenal">Quincenal</option>
                        <option value="mensual">Mensual</option>
                    </select>
                </div> -->

                <div class="content--block">
                    <h5>Fecha de cancelación: </h5> <input class="input_FechaFin" type="date" placeholder="dd/mm/aaaa" name="fecha_fin" readonly>
                </div>

                <div class="content--block">
                    <h5>Nro de Cuenta: </h5>
                    <input class="input_NroCuenta" type="number" placeholder="1234567890" name="nro_cuenta" readonly>
                </div>

                <div class="content--block">
                    <h5>Monto recaudado: </h5> <input class="input_MontoRecaudado" type="number" step="0.01" placeholder="S/00.00" name="monto_recaudado" readonly>
                </div>

                <div class="content--block">
                    <h5>Saldo adeudado: </h5> <input class="input_SaldoAdeudado" type="number" step="0.01" placeholder="S/00.00" name="saldo_adeudado" readonly>
                </div>

                <div class="content--block">
                    <h5>Monto Total: </h5> <input class="input_MontoTotal" type="number" step="0.01" placeholder="S/00.00" name="monto_total" readonly>
                </div>

                <input class="pst_Id" type="hidden" name="post_Id">
                <input class="pst_Periodo" type="hidden" name="periodo_trabajo">
                <input class="post_numOperacion" type="hidden" name="numero_operacion_">
                <input class="post_fechaOperacion" type="hidden" name="fecha_operacion_">
                <input class="post_adOperacion" type="hidden" name="adicional_operacion_">
                <input id="postPedidos" type="hidden" name="pedidos">

            </div>

            <div class="content__info--pedidos">
                <h4 class="personal__heading">Pedidos realizados</h4>
                <div class="content--block" id="divTable">
                </div>
            </div>

            <div class="section__actions">
                <button class="ui purple basic button btn_ConfirmarPago"><i class="ui check icon"></i>Confirmación de pago</button>
                <button class="ui green basic button btn_GenerarRecibo" disabled="true"><i class="ui download icon"></i> Generar recibo</button>
            </div>
        </div>
    </form>
</div>


<!-- ********************************************************************************* -->
<!-- SEGUNDO DOCUMENTO *********************************************************************************************************************-->

<div class="DocumentHTML-Afiliado">

    <div class="section__header">
        <div>
            <h3>Sistema de gestion de pagos</h3>
        </div>
        <div>
            <h3>Recibo de cancelación de pago</h3>
        </div>
    </div>

    <form action="modelos_doc/modelo_recibo_cancelacion_afiliado.php" method="post" target="_blank">
        <div class="section__content">
            <div class="content__info">
                <h4 class="personal__heading">Datos del afilidado</h4>
                <div class="content--block">
                    <h5 class="first_option">RUC: </h5>
                    <input class="input_RUC" name="ruc" type="text" maxlength="18" placeholder="buscar ruc..." required>
                    <svg xmlns="http://www.w3.org/2000/svg" class="input-icon" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                </div>

                <div class="content--block">
                    <h5>Nombre Comercial: </h5> <input class="input_NombreComercial" name="nombreComercial" type="text" placeholder="Empresa Ejemplo..." readonly>
                </div>

                <div class="content--block">
                    <h5>Razon Social: </h5> <input class="input_RazonSocial" name="razonSocial" type="text" placeholder="S.A..." readonly>
                </div>

                <div class="content--block">
                    <h5>Dirección: </h5> <input class="input_Direccion_" name="direccion_" type="text" placeholder="Av. ejemplo - direccion Y-1 ..." readonly>
                </div>

                <div class="content--block">
                    <h5>Telefono 1: </h5> <input class="input_Telf1_" name="telefono1_" type="text" placeholder="123456789..." readonly>
                </div>

                <div class="content--block">
                    <h5>Telefono 2: </h5> <input class="input_Telf2_" name="telefono2_" type="text" placeholder="987654321..." readonly>
                </div>


            </div>


            <div class="content__info">
                <h4 class="personal__heading">Información adicional</h4>

                <div class="content--block">
                    <h5>Correo: </h5> <input class="input_Correo_" name="email_" type="email" placeholder="ejemplo@gmail.com..." readonly>
                </div>

                <div class="content--block">
                    <h5>Fecha de inicio: </h5> <input class="input_FechaInicio_" name="fecha_inicio_" type="date" placeholder="dd/mm/aaaa" readonly>
                </div>

                <div class="content--block">
                    <h5>Fecha de cancelación: </h5> <input class="input_FechaFin_" name="fecha_fin_" type="date" placeholder="dd/mm/aaaa" readonly>
                </div>

                <div class="content--block">
                    <h5>Nro de Cuenta: </h5>
                    <input class="input_NroCuenta_" name="" type="number" placeholder="1234567890" name="nro_cuenta_" readonly>
                </div>

                <div class="content--block">
                    <h5>Monto Total: </h5> <input class="input_MontoTotal_" type="text" placeholder="S/00.00" name="monto_total_" readonly>
                </div>

                <input class="pst_Id_" type="hidden" name="post_Id_">
                <input class="input_MontoRecaudado_" type="hidden" name="monto_recaudado_">
                <input class="input_SaldoAdeudado_" type="hidden" name="saldo_adeudado_">
                <input class="post_numOperacion" type="hidden" name="numero_operacion_">
                <input class="post_fechaOperacion" type="hidden" name="fecha_operacion_">
                <input class="post_adOperacion" type="hidden" name="adicional_operacion_">
                <input type="hidden" value="" name="pedidos_" id="postPedidos_">
            </div>

            <div class="content__info--pedidos">
                <h4 class="personal__heading">Pedidos realizados</h4>
                <div class="content--block" id="divTable2">
                </div>
            </div>

            <div class="section__actions">
                <button class="ui purple basic button btn_ConfirmarPago"><i class="ui check icon"></i>Confirmación de pago</button>
                <button class="ui green basic button btn_GenerarRecibo" disabled="true"><i class="ui download icon"></i> Generar recibo</button>
            </div>

        </div>
    </form>
</div>


<!--MODAL-1--------------------------- -->
<div class="ui mini modal Ventana1">

    <form class="ui form segment">
        <div class="field">

            <div class="header">Confirmación de la operación de pago</div>
            <div class="content">
                <div class="iu items">

                    <div class="content__info">
                        <div class="content--block">
                            <h5>Numero de operación: </h5> <input class="input_NumOperacion" type="number" placeholder="012345678910..." name="numero_operacion">
                        </div>

                        <div class="content--block">
                            <h5>Fecha de operación: </h5> <input class="input_FechaOperacion" type="date" placeholder="dd/mm/aaaa" name="fecha_operacion">
                        </div>

                        <div class="content--block">
                            <h5>Informacion adicional de la operación: </h5> <input class="input_AdOperacion" type="text" placeholder="abcdefg hijkl..." name="adicional_operacion">
                        </div>
                    </div>
                </div>

                <div class="actions">
                    <div class="ui buttons">
                        <button class="ui negative button AccionCancelarOperacion">Cancelar</button>
                        <div class="or"></div>
                        <button class="ui submit green button AccionConfirmarOperacion">Confirmar Operación</button>
                    </div>
                </div>
                <div class="ui error message"></div>
            </div>
        </div>
    </form>
</div>
<!--___________________________________________-->




<script>
    $(".btn_EnviarCorreo").click(function() {
        event.preventDefault();
    });

    $(".btn_ConfirmarPago").click(function() {
        event.preventDefault();
    });

    //ACCIONES DEL FORMULARIO DE DATOS --------------------------------------------------------------|||||

    // $('#search-select--2')
    //     .dropdown({
    //         onChange: function(value, text, $selectedItem) {
    //             if (value == "depositoCuenta") {
    //                 $(".option__selected").css({
    //                     "display": "block"
    //                 });
    //                 $(".option__selected").attr("placeholder", "ingresar numero de cuenta...");
    //             } else if (value == "depositoYape") {
    //                 $(".option__selected").css({
    //                     "display": "block"
    //                 });
    //                 $(".option__selected").attr("placeholder", "ingresar numero de celular...");
    //             } else {
    //                 $(".option__selected").css("display", "none");
    //             }
    //         }
    //     });


    let tipoDoc = "repartidor";
    //SELECCION DE DOCUMENTO PARA REPARTIDOR o AFILIADO -----------------------------------|||||||||||
    $('#select-type')
        .dropdown({
            onChange: function(value, text, $selectedItem) {
                if (value == "repartidor") {
                    $(".DocumentHTML-Repartidor").css({
                        "display": "block"
                    });
                    $(".DocumentHTML-Afiliado").css({
                        "display": "none"
                    });
                    tipoDoc = value;
                } else {
                    $(".DocumentHTML-Repartidor").css({
                        "display": "none"
                    });
                    $(".DocumentHTML-Afiliado").css({
                        "display": "block"
                    });
                    tipoDoc = value;
                }
                Limpiar();
            }
        });


    //ACCIONES DE BUSQUEDA DE DATOS --------------------------------------------------------------|||||
    $(document).ready(function() {

        $(".btn_GenerarRecibo").click(function() {
            $(".input_NumOperacion").val("");
            $(".input_FechaOperacion").val("");
            $(".input_AdOperacion").val("");

            $.ajax({
                method: "POST",
                url: "php_code/ajax_docs.php",
                data: {
                    funcion: "ResetearToken"
                },
                success: function(response) {
                    if(!response.error){
                        console.log("Token reseteado!");
                    }
                }
            });
        });
        //$(".btn_GenerarRecibo").attr("disable",true);


        $('.ui.form')
            .form({
                fields: {
                    numero_operacion: {
                        identifier: 'numero_operacion',
                        rules: [{
                            type: 'empty',
                            prompt: 'Numero de operación obligatorio'
                        }]
                    },
                    fecha_operacion: {
                        identifier: 'fecha_operacion',
                        rules: [{
                            type: 'empty',
                            prompt: 'fecha de operación obligatorio'
                        }]
                    },
                    adicional_operacion: {
                        identifier: 'adicional_operacion',
                        rules: [{
                            type: 'empty',
                            prompt: 'información adicional de operación obligatorio'
                        }]
                    },
                },
                onSuccess: function(event, fields) {
                    event.preventDefault();
                }
            });

        $(".btn_ConfirmarPago").click(function() {
            $(".btn_GenerarRecibo").attr('disabled', true);
            $('.mini.modal.Ventana1').modal('setting', 'closable', false).modal('show');
        });

        $(".AccionConfirmarOperacion").click(function() {

            if ($(".input_NumOperacion").val() != "" && $(".input_FechaOperacion").val() != "" && $(".input_AdOperacion").val() != "") {
                $('.mini.modal.Ventana1').modal('hide');
                // $(".btn_GenerarRecibo").attr('disabled', false);
                // $(".btn_EnviarCorreo").attr('disabled', false);

                $(".post_numOperacion").val($(".input_NumOperacion").val());
                $(".post_fechaOperacion").val($(".input_FechaOperacion").val());
                $(".post_adOperacion").val($(".input_AdOperacion").val());

                if (tipoDoc == "repartidor") {
                    if ($(".input_DNI").val() == "") {
                        swal({
                            title: "No puede confirmar el campo DNI vacio",
                            text: "presiona OK para continuar...",
                            type: "error",
                            showConfirmButton: true
                        });
                        $(".input_DNI").focus();
                    } else {
                        ActivateDesactive();
                        $(".btn_GenerarRecibo").attr('disabled', false);
                    }
                } else {
                    if ($(".input_RUC").val() == "") {
                        swal({
                            title: "No puede confirmar el campo RUC vacio",
                            text: "presiona OK para continuar...",
                            type: "error",
                            showConfirmButton: true
                        });
                        $(".input_RUC").focus();
                    } else {
                        ActivateDesactive();
                        $(".btn_GenerarRecibo").attr('disabled', false);
                    }
                }
            } else {
                $('.ui.error.message').css("display", "block");
            }
        });

        $(".AccionCancelarOperacion").click(function() {
            $('.mini.modal.Ventana1').modal('hide');
        });


        $(".input_DNI").change(function() {
            let dni = $(".input_DNI").val();
            console.log(dni);
            $.ajax({
                method: "POST",
                url: "php_code/ajax_docs.php",
                data: {
                    funcion: "GenerarDocRepartidor",
                    text: dni,
                    text2: "quincenal"
                },
                success: function(response) {
                    var datos = JSON.parse(response);
                    $("table").remove();
                    //console.log(datos.error);
                    try {
                        if (response == "null" || $(".input_DNI").val() == "" || datos.error) {
                            $(".input_Nom_Ape").val("");
                            $(".input_Telf1").val("");
                            $(".input_Telf2").val("");
                            $(".input_Correo").val("");
                            $(".input_FechaInicio").val("");
                            $(".input_MontoRecaudado").val("");
                            $(".input_SaldoAdeudado").val("");
                            $(".input_MontoTotal").val("");
                            $(".input_Direccion").val("");
                            $(".input_FechaFin").val("");
                            $(".input_NroCuenta").val("");
                        } else {
                            console.log(datos.data[0]);
                            $(".input_Nom_Ape").val(datos.data[0]["nombres"]);
                            $(".input_Direccion").val(datos.data[0]["direccion"]);
                            $(".input_Telf1").val(datos.data[0]["telefono"]);
                            $(".input_Telf2").val(datos.data[0]["telefono2"]);
                            $(".input_Correo").val(datos.data[0]["email"]);

                            $(".input_FechaInicio").val(datos.data[0]["fechaInicio"].split(" ")[0]);
                            $(".input_MontoRecaudado").val(datos.data[0]["recaudado"]);
                            $(".input_SaldoAdeudado").val(datos.data[0]["adeudado"]);
                            $(".input_MontoTotal").val(datos.data[0]["totalPagar"]);
                            $(".input_FechaFin").val(datos.data[0]["fechaFin"]);
                            $(".input_NroCuenta").val(datos.data[0]["numeroCuenta"]);


                            //INPUTS OCULTOS -----------------------------------------------------------|||||
                            $(".pst_Id").val(datos.data[0]["idRepartidor"]);
                            $(".pst_Periodo").val("quincenal");


                            var contenedor = document.getElementById("divTable");
                            var table = document.createElement('table');
                            var thead = document.createElement('thead');
                            var tbody = document.createElement('tbody');
                            table.appendChild(thead);

                            var tr = document.createElement('tr');
                            var array = ["Pedido", "Hora", "Medio de pago", "Fecha del Pedido", "Fecha de Entrega", "Delivery", "Recaudado"];
                            for (var j = 0; j < array.length; j++) {
                                var th = document.createElement('th'); //column
                                var text = document.createTextNode(array[j]); //text-cell
                                th.appendChild(text);
                                tr.appendChild(th);
                            }
                            thead.appendChild(tr);
                            table.appendChild(thead);
                            table.appendChild(tbody);

                            var campos = ["pedido", "hora", "medio_pago", "fechaPedido", "fechaEntrega", "delivery", "recaudado"];

                            var ArrayDetalle = datos.data[0]["pedidos"];

                            const detalleJson = JSON.stringify(ArrayDetalle);
                            $("#postPedidos").val(detalleJson);
                            //console.log($("#postPedidos").val());

                            ArrayDetalle.forEach(element => {
                                var tr = document.createElement('tr');

                                for (var j = 0; j < campos.length; j++) {
                                    eval('td' + (j + 1) + '= document.createElement("td");');

                                    if (j >= 5) {
                                        eval('text' + (j + 1) + '= document.createTextNode("S/' + element[campos[j]] + '");');
                                    } else {
                                        eval('text' + (j + 1) + '= document.createTextNode("' + element[campos[j]] + '");');
                                    }

                                    eval('td' + (j + 1) + '.appendChild(text' + (j + 1) + ');');
                                    eval('tr.appendChild(td' + (j + 1) + ');');
                                }

                                tbody.appendChild(tr);
                            });
                            contenedor.appendChild(table);
                        }
                    } catch (error) {

                    }
                }
            });
        });


        //AFILIADOOOOOOOOOOOOO|||||||||||||-----------------------||||||||||||||
        $(".input_RUC").change(function() {
            let ruc = $(".input_RUC").val();
            console.log(ruc);
            $.ajax({
                method: "POST",
                url: "php_code/ajax_docs.php",
                data: {
                    funcion: "GenerarDocAfiliado",
                    text: ruc,
                },
                success: function(response) {
                    var datos = JSON.parse(response);
                    $("table").remove();
                    //console.log(datos);
                    try {
                        if (response == "null" || $(".input_RUC").val() == "" || datos.error) {
                            $(".input_NombreComercial").val("");
                            $(".input_RazonSocial").val("");
                            $(".input_Direccion_").val("");
                            $(".input_Telf1_").val("");
                            $(".input_Telf2_").val("");
                            $(".input_Correo_").val("");
                            $(".input_FechaInicio_").val("");
                            $(".input_FechaFin_").val("");
                            $(".input_NroCuenta_").val("");
                            $(".input_MontoTotal_").val("");

                        } else {
                            console.log(datos.data[0]);
                            $(".input_NombreComercial").val(datos.data[0]["nombreComercial"]);
                            $(".input_RazonSocial").val(datos.data[0]["razonSocial"]);
                            $(".input_Direccion_").val(datos.data[0]["direccion"]);
                            $(".input_Telf1_").val(datos.data[0]["telefono"]);
                            $(".input_Telf2_").val(datos.data[0]["telefono2"]);
                            $(".input_Correo_").val(datos.data[0]["email"]);
                            $(".input_FechaInicio_").val(datos.data[0]["fechaInicio"].split(" ")[0]);
                            $(".input_FechaFin_").val(datos.data[0]["fechaFin"]);
                            $(".input_NroCuenta_").val(datos.data[0]["numeroCuenta"]);
                            $(".input_MontoTotal_").val(datos.data[0]["totalPagar"]);
                            $(".pst_Id_").val(datos.data[0]["idProveedor"]);

                            $(".input_MontoRecaudado_").val(datos.data[0]["recaudado"]);
                            $(".input_SaldoAdeudado_").val(datos.data[0]["adeudado"]);


                            var contenedor = document.getElementById("divTable2");
                            var table = document.createElement('table');
                            var thead = document.createElement('thead');
                            var tbody = document.createElement('tbody');
                            table.appendChild(thead);

                            var tr = document.createElement('tr');
                            var array = ["Pedido", "Hora", "Medio de pago", "Fecha del Pedido", "Fecha de Entrega", "Delivery", "Recaudado"];
                            for (var j = 0; j < array.length; j++) {
                                var th = document.createElement('th'); //column
                                var text = document.createTextNode(array[j]); //text-cell
                                th.appendChild(text);
                                tr.appendChild(th);
                            }
                            thead.appendChild(tr);
                            table.appendChild(thead);
                            table.appendChild(tbody);

                            var campos = ["pedido", "hora", "medio_pago", "fechaPedido", "fechaEntrega", "delivery", "recaudado"];

                            var ArrayDetalle = datos.data[0]["pedidos"];

                            const detalleJson = JSON.stringify(ArrayDetalle);
                            $("#postPedidos_").val(detalleJson);

                            ArrayDetalle.forEach(element => {
                                var tr = document.createElement('tr');

                                for (var j = 0; j < campos.length; j++) {
                                    eval('td' + (j + 1) + '= document.createElement("td");');

                                    if (j >= 5) {
                                        eval('text' + (j + 1) + '= document.createTextNode("S/' + element[campos[j]] + '");');
                                    } else {
                                        eval('text' + (j + 1) + '= document.createTextNode("' + element[campos[j]] + '");');
                                    }

                                    eval('td' + (j + 1) + '.appendChild(text' + (j + 1) + ');');
                                    eval('tr.appendChild(td' + (j + 1) + ');');
                                }

                                tbody.appendChild(tr);
                            });
                            contenedor.appendChild(table);
                        }
                    } catch (error) {

                    }
                }
            });
        });

    });


    function Limpiar() {
        $(".input_DNI").val("");
        $(".input_Nom_Ape").val("");
        $(".input_Telf1").val("");
        $(".input_Telf2").val("");
        $(".input_Correo").val("");
        $(".input_FechaInicio").val("");
        $(".input_MontoRecaudado").val("");
        $(".input_SaldoAdeudado").val("");
        $(".input_MontoTotal").val("");
        $(".input_Direccion").val("");
        $(".input_FechaFin").val("");

        $(".input_RUC").val("");
        $(".input_NombreComercial").val("");
        $(".input_RazonSocial").val("");
        $(".input_Telf1_").val("");
        $(".input_Telf2_").val("");
        $(".input_Correo_").val("");
        $(".input_FechaInicio_").val("");
        $(".input_MontoRecaudado_").val("");
        $(".input_SaldoAdeudado_").val("");
        $(".input_MontoTotal_").val("");
        $(".input_Direccion_").val("");
        $(".input_FechaFin_").val("");

        $("table").remove();

        $(".input_NumOperacion").val("");
        $(".input_FechaOperacion").val("");
        $(".input_AdOperacion").val("");

        $('.field').removeClass("error");
        $('.ui.error.message').css("display", "none");
    }

    function ActivateDesactive() {
        $(".btn_ConfirmarPago").attr('disabled', false);

        $(".input_NumOperacion").attr('readonly', false);
        $(".input_FechaOperacion").attr('readonly', false);
        $(".input_AdOperacion").attr('readonly', false);
    }
</script>