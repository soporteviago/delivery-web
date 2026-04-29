<?php
include_once("../php_code/ajax_graphics.php");
$ajax = new NewAjax();
$resp_graphics = $ajax->DatosGrafica();

$pedidosEntregados = 0;
$pedidosCancelados = 0;

$cont = 0;
$cont2 = 0;

//PEDIDOS ENTREGADOS -------------------------------------------------------||||
foreach ($resp_graphics["pedidos-entregados"] as $key => $value) {
    $pedidosEntregados += $value["cantidad"]; //41
    $cont++;
}

//PEDIDOS CANCELADOS -------------------------------------------------------||||
foreach ($resp_graphics["pedidos-cancelados"] as $key => $value) {
    $pedidosCancelados += $value["cantidad"]; //32
    $cont2++;
}

?>

<script>
    let _pedidosEntregados = <?php echo ($pedidosEntregados); ?>; //Total de Completados ****
    let _pedidosCancelados = <?php echo ($pedidosCancelados); ?>; //Total de Cancelados ****

    var chart = new CanvasJS.Chart("chartContainer8", {
	animationEnabled: true,
	title:{
		text: "Total de pedidos",
		horizontalAlign: "center"
	},
	data: [{
		type: "doughnut",
		startAngle: 60,
		//innerRadius: 60,
		indexLabelFontSize: 17,
		indexLabel: "{label} - #percent%",
		toolTipContent: "<b>{label}:</b> {y} (#percent%)",
		dataPoints: [
			{ y: _pedidosEntregados, label: "Pedidos entregados" },
			{ y: _pedidosCancelados, label: "Pedidos cancelados" }
		]
	}]
});
chart.render();
</script>

<div id="chartContainer8" style="width: 100%; height: 100%;"></div>
<div class="hiddenMarkAqua" style="width: 63px; height: 16px; background-color: white; position: relative; bottom: 380px;"></div>