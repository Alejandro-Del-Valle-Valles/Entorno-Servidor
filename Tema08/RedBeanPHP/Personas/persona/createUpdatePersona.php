<?php
include_once '../../lib/rb.php';
R::setup('mysql:host=localhost;dbname=test', 'root', '');

$persona;
$id = $_POST['id'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$tlf = $_POST['tlf'];
$naceId = $_POST['nace'];
$viveId = $_POST['vive'];
$gustos = $_POST['gustos'];
$odios = $_POST['odios'];

$vive = R::load('pais', $viveId);
$nace = R::load('pais', $naceId);
if(!$vive->id || !$nace->id) header('Location: indexPersonas.php');
if($id != '') $persona = R::load('persona', $id);
else $persona = R::dispense('persona');

$persona->nombre = $nombre;
$persona->apellido = $apellido;
$persona->tlf = $tlf;
$persona->vive = $vive;
$persona->nace = $nace;

$persona->ownGustoList = [];
foreach($gustos as $gustoId) {
    $aficion = R::load('aficion', $gustoId);
    $gusto = R::dispense('gusto');
    $gusto->aficion = $aficion;
    $gusto->persona = $persona;
    R::store($gusto);
}

$persona->ownOdioList = [];
foreach($odios as $odioId) {
    $aficion = R::load('aficion', $odioId);
    $odio = R::dispense('odio');
    $odio->aficion = $aficion;
    $odio->persona = $persona;
    R::store($odio);
}
R::store($persona);

header('Location: indexPersonas.php');
?>