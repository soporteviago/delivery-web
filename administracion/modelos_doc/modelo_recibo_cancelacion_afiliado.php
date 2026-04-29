<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!--Libreria SWEET-->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Recibo de cancelación</title>

    <style>
        html {
            font-size: 16px;
            height: 100%;
            background: aliceblue;
        }

        body {
            height: auto;
        }

        #document--generated {
            width: 50%;
            position: relative;
            left: 25%;
            border: silver 1px solid;
            padding: 0 0 25px 0;
        }

        .actions-sections {
            width: 50%;
            position: relative;
            left: 25%;
            margin: 15px 0;
        }

        .section__header {
            display: flex;
            flex-flow: column;
            align-items: center;
            text-transform: uppercase;
        }

        .section__header h3,
        h4 {
            margin: 5px 0px 15px 0px;
        }

        .section__content {
            display: flex;
            justify-content: space-between;
        }

        .content--block {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            flex-basis: 50%;
        }

        .content--block-desc {
            text-align: justify;
            padding: 15px;
        }

        .content--block h5 {
            width: 25%;
            margin: 0px 0px 0px 15px;
        }

        .content--block p {
            margin: 0;
        }

        .personal__heading {
            margin: 0px 15px 15px 15px;
        }

        .Header_DOC {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-evenly;
            margin: 15px 0 15px 0;
        }

        .img_logo {
            box-shadow: red 1px 0px 10px;
            padding: 15px;
            border-radius: 15px;
            width: 20%;
        }

        .header__orders {
            margin: 20px 0 10px 15px;
            font-weight: bold;
        }

        .Generate__NumDoc {
            display: flex;
            flex-wrap: wrap;
        }

        #TablaPedidos {
            margin: 0 15px;
        }

        .btnEnviarCorreo {
            width: 100%;
            height: 40px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            font-family: monospace;
            font-size: 1rem;
            background-color: #1b618124;
            box-shadow: black -1px 3px 3px;
            border: 1px silver solid;
            transform: scale(1);
            cursor: pointer;
            transition: all 0.5s linear;
        }

        .btnEnviarCorreo:hover,
        .icon-button {
            transform: scale(1.02);
            filter: hue-rotate(50deg);
            transition: all 0.5s linear;
        }

        .icon-button {
            width: 25px;
            margin-right: 10px;
            background-color: lightskyblue;
            filter: hue-rotate(0deg);
            border-radius: 16%;
        }

        table {
            text-align: center;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 14px;
            width: 100%;
            border: silver 2px solid;
        }

        td,
        th {
            padding: 5px;
        }

        th {
            font-family: Arial, Helvetica, sans-serif;
        }

        tr:nth-child(even) {
            background: silver;
        }
    </style>

    <script>
        let docPDF = "";
        let NumRecibo = "";
        window.onload = function() {
            var contenedor = document.getElementById("TablaPedidos");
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

            var ArrayDetalle = JSON.parse('<?php echo $_POST["pedidos_"]; ?>');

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


            $.ajax({
                method: "POST",
                url: "../php_code/ajax_docs.php",
                data: {
                    funcion: "GenerarRecibo",
                    text: "<?php echo $_POST["ruc"]; ?>",
                    text2: "<?php echo $_POST["fecha_inicio_"]; ?>",
                    text3: "<?php echo $_POST["fecha_fin_"]; ?>",
                    text4: "<?php echo $_POST["monto_recaudado_"]; ?>",
                    text5: "<?php echo $_POST["saldo_adeudado_"]; ?>",
                    text6: "<?php echo $_POST["post_Id_"]; ?>",
                    text7: "<?php echo $_POST["numero_operacion_"]; ?>",
                    text8: "<?php echo $_POST["fecha_operacion_"]; ?>",
                    text9: "<?php echo $_POST["adicional_operacion_"]; ?>"
                },
                success: function(response) {
                    var datos = JSON.parse(response);
                    console.log(datos);
                    if (!datos.error) {
                        $(".title__numRecibo").after("<h4>" + datos.data + "</h4>");
                        Swal.fire({
                            title: "Recibo de cancelación generado!",
                            text: "presiona OK para continuar...",
                            icon: "success",
                            showConfirmButton: true
                        });
                        GenerarArchviPDF();
                    } else {
                        Swal.fire({
                            title: "No se pudo emitir el recibo!",
                            html: '<a href="../adm_recibo_repartidor.php"> Presiona aqui para regresar </a>',
                            icon: "error",
                            showConfirmButton: true
                        });
                    }

                }
            });


            $(document).ready(function() {
                console.log("<?php echo $_POST["ruc"]; ?>");

                $(".btnEnviarCorreo").click(function() {
                    let timerInterval;
                    Swal.fire({
                        title: "enviando correo...!",
                        width: 300,
                        allowOutsideClick: false,
                        timerProgressBar: true,
                        didOpen: () => {
                            Swal.showLoading()
                            const b = Swal.getHtmlContainer().querySelector('b')
                            timerInterval = setInterval(() => {
                                b.textContent = Swal.getTimerLeft()
                            }, 100)
                        },
                        willClose: () => {
                            clearInterval(timerInterval)
                        }
                    });

                    $.ajax({
                        method: "POST",
                        url: "../php_code/mailer.php",
                        data: {
                            funcion: "EnviarCorreo",
                            ajax_correo: '<?php echo $_POST["email_"] ?>',
                            ajax_nom_ape: '<?php echo $_POST["nombreComercial"] ?>',
                            ajax_pdf: docPDF,
                            ajax_fecha: '<?php echo $_POST["fecha_fin_"]; ?>'
                        },
                        success: function(response) {
                            if (!response.error) {
                                //console.log(btoa(docPDF));
                                Swal.fire({
                                    title: "Correo enviado!",
                                    text: "presiona OK para continuar...",
                                    icon: "success",
                                    showConfirmButton: true
                                });
                            }
                        }
                    });
                    //console.log("asdasdasd");
                });

            });

        }

        function GenerarArchviPDF() {
            var convertPDF = $("#document--generated").html();
            html2pdf()
                .set({
                    margin: 0.5,
                    filename: 'recibo_cancelación.pdf',
                    image: {
                        type: 'jpeg',
                        quality: 1
                    },
                    html2canvas: {
                        scale: 3, // A mayor escala, mejores gráficos, pero más peso
                        letterRendering: true,
                    },
                    jsPDF: {
                        unit: "in",
                        format: "a4",
                        orientation: 'portrait' // landscape o portrait
                    }
                })
                .from(convertPDF)
                .outputPdf()
                .then(function(pdf) {
                    //docPDF_B64 = "data:application/pdf;base64,"+btoa(pdf);
                    docPDF = btoa(pdf);

                    $.ajax({
                        method: "POST",
                        url: "../php_code/ajax_docs.php",
                        data: {
                            funcion: "GuardarPDF",
                            text: "data:application/pdf;base64," + docPDF,
                            text2: NumRecibo,
                            text3: "<?php echo $_POST["ruc"]; ?>"
                        },
                        success: function(response) {
                            console.log("Recibo Guardado!");
                        }
                    });
                    //console.log(docPDF);
                })
                .catch(err => console.log(err));
        }
    </script>
</head>

<body>
    <div class="actions-sections">
        <button class="btnEnviarCorreo">
            <img class="icon-button" src="../img/messenger.png"> Enviar al correo</button>
    </div>

    <div id="document--generated">
        <div class="Header_DOC">
            <img class="img_logo" src="../img/logo_aqupe.png" width="150" height="40">
            <div class="section__header">
                <h3>Sistema de gestion de pagos</h3>
                <h3>Recibo de cancelación de pago</h3>
                <div class="Generate__NumDoc">
                    <h4 class="title__numRecibo">AQUPE - Recibo N°: 0000000 </h4>
                </div>
            </div>
        </div>

        <div class="content--block-desc">
            <p>AQUPE autoriza el pago correspondiente a <?php echo $_POST["nombreComercial"] ?> con ruc <?php echo $_POST["ruc"] ?>
                ubicado en <?php echo $_POST["direccion_"] ?>, iniciando el <?php echo $newDate = date("d/m/Y", strtotime($_POST["fecha_inicio_"])); ?> y
                finalizando el <?php echo $newDate2 = date("d/m/Y", strtotime($_POST["fecha_fin_"])); ?>, por el monto correspondiente de S/ <?php echo $_POST["monto_total_"] ?> soles.</p>
        </div>

        <h4 class="personal__heading">Datos adicionales del afiliado</h4>

        <div class="section__content">
            <div class="content--block">
                <h5>Razón Social: </h5>
                <p> <?php echo $_POST["razonSocial"] ?> </p>
            </div>

            <div class="content--block">
                <h5>Correo: </h5>
                <p> <?php echo $_POST["email_"] ?> </p>
            </div>

        </div>

        <div class="section__content">

            <div class="content--block">
                <h5>Telefono 1: </h5>
                <p> <?php echo $_POST["telefono1_"] ?> </p>
            </div>

            <div class="content--block">
                <h5>Telefono 2: </h5>
                <p> <?php echo $_POST["telefono2_"] ?> </p>
            </div>

        </div>

        <div class="section__footer">
            <h4 class="header__orders">Historial de pedidos</h4>
            <div id="TablaPedidos"></div>
        </div>
    </div>

</body>

</html>