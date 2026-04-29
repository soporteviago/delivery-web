	

<?php 
/**
 * [head description]
 * @param  string $title [description]
 * @return [type]        [description]
 */
function head($title = "Inicio AQUPE"){
	$head =  '<meta charset="utf-8">
	<meta name="viewport" content="width=device-width">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>' .$title. '</title>
	<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<script type="text/javascript" src="../public/js/all.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="../public/css/all.css">';

	return $head;
}
 ?>
