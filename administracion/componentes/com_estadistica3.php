<?php
include_once("../php_code/ajax_graphics.php");
$ajax = new NewAjax();
$resp_graphics = $ajax->DatosGrafica();

//var_dump($resp_graphics["pedidos-entregados"][0]["cantidad"]); 
//var_dump($resp_graphics);


$pedidosEntregadosMES = array();
$fechaPedidosCompletados = array();

$pedidosCanceladosMES = array();
$fechapedidosCancelados = array();

$cont = 0;
$cont2 = 0;
//PEDIDOS ENTREGADOS -------------------------------------------------------||||
foreach ($resp_graphics["pedidos-entregados"] as $key => $value) {
    $pedidosEntregadosMES[$cont] = $value["cantidad"];
    $fechaPedidosCompletados[$cont] = $value["mes"]; //FECHA
    $cont++;
}

//PEDIDOS CANCELADOS -------------------------------------------------------||||
foreach ($resp_graphics["pedidos-cancelados"] as $key => $value) {
    $pedidosCanceladosMES[$cont2] = $value["cantidad"];
    $fechapedidosCancelados[$cont2] = $value["mes"]; //FECHA
    $cont2++;
}

//Enviar con otro formato
$json_pedidosEntregadosMES = json_encode($pedidosEntregadosMES);
$json_fechaPedidosCompletados = json_encode($fechaPedidosCompletados);

$json_pedidosCanceladosMES = json_encode($pedidosCanceladosMES);
$json_fechaPedidosCancelados = json_encode($fechapedidosCancelados);

?>

<script>
    //GRAFICO 3 ************************************************************************************************************|
    

    let _pedidosEntregadosMES = <?php echo $json_pedidosEntregadosMES; ?>; //Cantidad por MES
    let _fechaPedidosEntregados = <?php echo $json_fechaPedidosCompletados; ?>; //Fecha de cada pedido


    let _pedidosCanceladosMES = <?php echo $json_pedidosCanceladosMES; ?>; //Cantidad por MES
    let _fechaPedidosCancelados = <?php echo $json_fechaPedidosCancelados; ?>; //Fecha de cada pedido

    //console.log(_pedidosCancelados);
    //console.log(_fechaPedidosEntregados);

    var dpsCompletados = [];
    var dpsCancelados = [];
    

    //DATA POINTS X - Y -> FUNCION PARA GENERAR LOS DATOS DE LA GRAFICA SEGUN SU FECHA --------------------|
    function parseDataPoints() {
        for (var i = 0; i < _fechaPedidosEntregados.length; i++) {
            let fecha = _fechaPedidosEntregados[i].split("-");

            dpsCompletados.push({
                x: new Date(toMonthName(fecha[0]) + " " + fecha[1]),
                y: parseInt(_pedidosEntregadosMES[i])
            });
        }

        for (var i = 0; i < _fechaPedidosCancelados.length; i++) {
            let fecha = _fechaPedidosCancelados[i].split("-");

            dpsCancelados.push({
                x: new Date(toMonthName(fecha[0]) + " " + fecha[1]),
                y: parseInt(_pedidosCanceladosMES[i])
            });
        }

        console.log(_pedidosEntregadosMES);
        console.log(_pedidosCanceladosMES);
    };

    parseDataPoints();
    chart.options.data[0].dataPoints = dpsCompletados;
    chart.options.data[0].dataPoints = dpsCancelados;

    //CONVERSION DE NUMERO A STRING DEL MES -----------------------------------------|||
    function toMonthName(monthNumber) {
        const date = new Date();
        date.setMonth(monthNumber - 1);

        return date.toLocaleString('en-US', {
            month: 'short',
        });
    }


    var chart = new CanvasJS.Chart("chartContainer", {
        animationEnabled: true,
        theme: "light2",
        title: {
            text: "Completados y Cancelados"
        },
        axisX: {
            valueFormatString: "MM YYYY",
            crosshair: {
                enabled: true,
                snapToDataPoint: true
            }
        },
        axisY: {
            title: "Cantidad de pedidos",
            crosshair: {
                enabled: true
            }
        },
        toolTip: {
            shared: true
        },
        legend: {
            cursor: "pointer",
            verticalAlign: "bottom",
            horizontalAlign: "center",
            dockInsidePlotArea: false,
            itemclick: toogleDataSeries
        },
        data: [{
                type: "spline",
                showInLegend: true,
                name: "Pedidos entregados",
                markerType: "square",
                xValueFormatString: "MM YYYY",
                color: "#26b40a",
                dataPoints: dpsCompletados
            },
            {
                type: "spline",
                showInLegend: true,
                name: "Pedidos cancelados",
                color: "#F08080",
                dataPoints: dpsCancelados
            }
        ]
    });
    chart.render();


    function toogleDataSeries(e) {
        if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
            e.dataSeries.visible = false;
        } else {
            e.dataSeries.visible = true;
        }
        chart.render();
    }

</script>

<style>
    a.canvasjs-chart-credit {
        display: none;
    }

    canvas.canvasjs-chart-title {
        display: none;
    }
</style>

<div id="chartContainer" style="width: 100%; height: 100%;"></div>
<div class="hiddenMarkAqua" style="width: 63px; height: 16px; background-color: white; position: relative; bottom: 380px;"></div>