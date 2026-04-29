<?php
    include_once("../php_code/ajax_graphics.php");
    $ajax = new NewAjax();
    $resp_graphics = $ajax->DatosGrafica();

    //var_dump($resp_graphics["pedidos-entregados"][0]["cantidad"]); 
    //var_dump($resp_graphics);

    $IngresoDelMesActual = 0;
    $Ingreso30Dias = 0;

    //INGRESO DEL MES ACTUAL -------------------------------------------------------||||
    foreach ($resp_graphics["ingreso-mes-actual"] as $key => $value) {
        $IngresoDelMesActual = $value["total"]; //FECHA
    }

    foreach ($resp_graphics["ingreso-ultimos-30-dias"] as $key => $value) {
        $Ingreso30Dias = $value["total"]; //FECHA
    }

?>

<h1 style="color: black; font-weight: bold;">INGRESOS</h1>
<div style="color: green; margin-bottom: 4%;">
    <h1 class="value" style="font-size: 350%; margin-bottom: 0; ">S/ <?php echo $IngresoDelMesActual ?></h1>
    <div class="label">DEL MES</div>
</div>

<div style="color: purple; margin-top: 4%;">
    <h1 class="value" style="font-size: 350%; margin-bottom: 0;">S/ <?php echo $Ingreso30Dias ?></h1>
    <div class="label">ULTIMOS 30 dias</div>
</div>