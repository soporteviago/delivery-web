<script>
    $(document).ready(function() {
        //GRAFICO 2 ************************************************************************************************************|

        var xValues = ["Pizza Hawaina", "Spagueti de Motzarela", "Chijaukai", "Brassas", "Pa´Picarte"]; //Afiliados
        var yValues = [70, 30, 36, 44, 39]; //Total de pedidos por afiliado
        var barColors = [
            "red",
            "blue",
            "grey",
            "green",
            "skyblue"
        ];

        new Chart("myChart2", { // 5 Productos mas pedidos  --- Cantidad
            type: "pie",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                }]
            },
            options: {
                // title: {
                //     display: true,
                //     text: "Restaurantes"
                // }
            }
        });
    });
</script>

<canvas id="myChart2" style="width:100%; height: 95%;"></canvas>