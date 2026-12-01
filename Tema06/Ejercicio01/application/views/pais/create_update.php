<?php
$name = $id != null ? R::load('pais', $id)->nombre : '';
?>
<div class="container">
    <div class="row">
        <h1>Crear | Actualizar País</h1>
    </div>

    <div class="row">
        <form 
        action="<?= $id != null ? site_url('pais/update') : site_url('pais/create') ?>" method="POST">
            <input type="text" value="<?= $id != null ? $id : '' ?>" name="id" hidden>
            <lable for="name">Nombre: </lable>
            <input type="text" name="name" value="<?= $name ?>" required><br>
            <button type="submit" class="btn btn-primary">Crear</button>
        </form>
    </div>
    <div class="row">
        <form action="<?= site_url('pais/index') ?>">
            <button type="submit" class="btn btn-secondary">Volver</button>
        </form>
    </div>
</div>