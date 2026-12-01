<?php
include_once 'utils.php';
//header('Content-Type: application/xml; charset=utf-8');

if(!isset($_GET['verbo']) || !isset($_GET['accion'])) die();

$verbo = $_GET['verbo'];
$accion = $_GET['accion'];
if($accion === 'conjugacion') echo '<b>' . conjugacion($verbo) . 'º conjugación</b>';
else if($accion === 'conjugar') echo conjugar($verbo);
?>