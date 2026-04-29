<?php
    include_once("../php_code/ajax_graphics.php");
    $ajax = new NewAjax();
    $resp_graphics = $ajax->DatosGrafica();

    //var_dump($resp_graphics["pedidos-entregados"][0]["cantidad"]); 
    //var_dump($resp_graphics);

    $Afiliados = array();
    $CantidadPedidos = array();

    $cont = 0;

    //AFILIADOS Y SUS PEDIDOS - CANTIDADES -------------------------------------------------------||||
    foreach ($resp_graphics["cantidad-pedidos-afiliado"] as $key => $value) {
        $Afiliados[$cont] = $value["nombreComercial"];
        $CantidadPedidos[$cont] = $value["cantidad"];
        $cont++;
    }

    //Enviar con otro formato
    $json_Afiliados = json_encode($Afiliados);
    $json_CantidadPedidos = json_encode($CantidadPedidos);

?>



<script>
    $(document).ready(function() {

        let _xAfiliados = <?php echo ($json_Afiliados); ?>;
        let _yCantidadPedidos = <?php echo ($json_CantidadPedidos); ?>;
        var myRandomColor = [];

        for (let index = 0; index < _xAfiliados.length; index++) {
            myRandomColor[index] = '#'+Math.floor(Math.random()*16777215).toString(16);
        }
        

        //GRAFICO 1 ************************************************************************************************************|

        new Chart("myChart", {
            type: "bar",
            margin: 0,
            data: {
                labels: _xAfiliados,
                datasets: [{
                    backgroundColor: myRandomColor,
                    data: _yCantidadPedidos
                }]
            },
            options: {
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true
                        }
                    }],
                }
            }
        });

    });
</script>