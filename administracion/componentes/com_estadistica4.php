<script>
    //GRAFICO 4 ************************************************************************************************************|
    var chart = new CanvasJS.Chart("myChart4", {
        animationEnabled: true,
        theme: "light2", // "light1", "light2", "dark1", "dark2"
        title: {
            text: "Distritos con mayor demanda"
        },
        axisY: {
            title: "Growth Rate (in %)",
            suffix: "%"
        },
        axisX: {
            title: "Countries"
        },
        data: [{
            type: "column",
            yValueFormatString: "#,##0.0#\"%\"",
            dataPoints: [{
                    label: "Paucarpata",
                    y: 7.1
                },
                {
                    label: "JLBR",
                    y: 6.70
                },
                {
                    label: "Miraflores",
                    y: 5.00
                },
                {
                    label: "Pachacutec",
                    y: 2.50
                },
                {
                    label: "Mexico",
                    y: 2.30
                },
                {
                    label: "UK",
                    y: 3.80
                },
                {
                    label: "United States",
                    y: 1.60
                },
                {
                    label: "Japan",
                    y: 6.60
                }

            ]
        }]
    });
    chart.render();
    
</script>

<div id="myChart4" style="width:100%; max-width: 100%; height: 100%;"></div>
<div class="hiddenMarkAqua" style="width: 61px; height: 16px; background-color: white; position: relative; bottom:100%;"></div>