<?php
$id = $_POST['requestItemId'];

function AddToCart($id)
{
    require_once("curl.php");

    $header = array('Content-Type: application/x-www-form-urlencoded');
    $url = 'https://api.aqupe.com/v1/public/getItemDetalle/'.$id;

    $curl = new newCurl();
    $request = $curl->curlGet($url, $header);
    $response = $request;
    $getData = array();

    if (!$response["error"]) {
        $getData = $response["data"];
    }

    return json_encode($getData);
}

if(isset($_POST['requestItemId']) && !empty($_POST['requestItemId'])) {
    echo AddToCart($id);
}
?>