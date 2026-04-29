<?php
include_once("../ajax/ajax.php");
$ajax = new NewAjax();
$resp_Reclamos = $ajax->DatosListaReclamos();

$datosReclamo ="";

//var_dump($resp_Reclamos); 
?>

<table class="ui red compact celled selectable structured table center aligned">
    <thead>
        <tr>
            <th rowspan="2" Style="width: 2%;">ID</th>
            <th rowspan="2" Style="width: 8%;">Fecha de reclamo</th>
            <th rowspan="2" Style="width: 20%;">Nombres y Apellidos</th>
            <th rowspan="2" Style="width: 4%;">Ver info adicional</th>
            <th rowspan="2" Style="width: 7%;">Tipo de bien</th>
            <th rowspan="2" Style="width: 6%;">Documentos</th>
            <th rowspan="2" Style="width: 48%;">Reclamo</th>
            <th colspan="4" Style="width: 5%;">Acción</th>
        </tr>

        <tr>
            <th>Atender</th>
        </tr>
    </thead>

    <tbody>

        <?php

        foreach ($resp_Reclamos as $key => $val) {

            $datosReclamo ='<tr>'.
                                '<td>'.$val["id_reclamo"].'</td>'.
                                '<td>'.$val["fechaRegistro"].'</td>'.
                                '<td>'.$val["nombres"]. " " .$val["apellidos"].'</td>'.
                                '<td><i class="eye link icon btnVerInfoCliente" 
                                    data-title="Información adicional del cliente" 
                                    data-content="'.
                                        $val["tipo_doc"].': '.$val["documento"].'
                                        '.'Teléfono: '.$val["telefono"].'
                                        '.'Email: '.$val["email"].
                                    '"></i></td>'.
                                '<td>'.$val["tipo_bien"].'</td>';

                                $PATHDB = parse_url("https://www.aqupe.com/data/doc/reclamos/".$val["doc1"]);
                                $PATHDB2 = parse_url("https://www.aqupe.com/data/doc/reclamos/".$val["doc2"]);
                                $PATHDB3 = parse_url("https://www.aqupe.com/data/doc/reclamos/".$val["doc3"]);
                                $scheme = $PATHDB['scheme'];
                                $scheme2 = $PATHDB2['scheme'];
                                $scheme3 = $PATHDB3['scheme'];
                                $datosReclamo .= "<td>";

                                if($val["doc1"] != "undefined" && $val["doc1"] != "" && $scheme === 'https') {
                                    $datosReclamo .= '<a href="'."https://www.aqupe.com/data/doc/reclamos/".$val["doc1"].'" title="doc 1" target="_blank"><i class="large file alternate link icon"></i></a>';
                                }
                                if($val["doc2"] != "undefined" && $val["doc2"] != "" && $scheme2 === 'https') {
                                    $datosReclamo .= '<a href="'."https://www.aqupe.com/data/doc/reclamos/".$val["doc2"].'" title="doc 2" target="_blank"><i class="large file alternate link icon"></i></a>';
                                }
                                if($val["doc3"] != "undefined" && $val["doc3"] != "" && $scheme3 === 'https') {
                                    $datosReclamo .= '<a href="'."https://www.aqupe.com/data/doc/reclamos/".$val["doc3"].'" title="doc 3" target="_blank"><i class="large file alternate link icon"></i></a>';
                                }else{
                                    $datosReclamo .= '<a title="No registra documentos en la base de datos"><i class="file excel outline icon"></i></a>';
                                }
                        
                                $datosReclamo .= "</td>";


            $datosReclamo .= '<td>'.$val["tipo_reclamo"]. ": " .$val["detalle"].'</td>'.
                                '<td><i class="big podcast link icon btnAtenderReclamo" data-idreclamo="'.$val["id_reclamo"].'" data-respuesta="'.$val["respuesta"].'"></i></td>'
                            .'</tr>';

            echo $datosReclamo;
        }
        
        ?>

    </tbody>

</table>
<!--___________________________________________-->

<script>
    //POPUP para visualizar el correo
    $('.btnVerInfoCliente').popup({
        on    : 'click'
    });

    //ATENDER RECLAMO --------------------------------------------------------------------------|
    $(".btnAtenderReclamo").click(function(){

        var IDReclamo = this.dataset.idreclamo;
        var Respuesta = this.dataset.respuesta;

        console.log(IDReclamo+" -- "+Respuesta);

        $.ajax({
                method: "POST",
                url: "ajax/ajax.php",
                data: {funcion: "atenderReclamo", text: IDReclamo, text2: Respuesta},
                success: function(response) {
                    if (response.error === true) {
                        alert(response.message);
                    }else{
                        console.log(response);
                        swal({
                            title: "Reclamo atendido!",
                            text: "redireccionando en 2 segundos...",
                            type: "success",
                            timer: 1000,
                            showConfirmButton: false
                            }, function(){
                                reloadTable();
                                swal.close();
                            });
                        //console.log(response);
                        
                    }
                }
            });
    });

</script>
