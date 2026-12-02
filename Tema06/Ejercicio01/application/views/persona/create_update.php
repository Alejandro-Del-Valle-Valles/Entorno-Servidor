<?php
$persona = $id != null ? R::load('persona', $id) : null;
R::aliases(['vive' => 'pais', 'nace' => 'pais']);
$likesIds = [];
$dislikesIds = [];

if ($persona !== null) {
    $likesIds = array_map(
        fn($gusto) => (int) $gusto->aficion_id,
        $persona->ownGustoList
    );

    $dislikesIds = array_map(
        fn($odio) => (int) $odio->aficion_id,
        $persona->ownOdioList
    );
}
?>
<div class="container">
    <div class="row">
        <h1>Crear | Actualizar Persona</h1>
    </div>
    <div class="row">
        <form action="<?= site_url('persona/index')?>">
            <button type="submit" class="btn btn-secondary">Volver</button>
        </form>
    </div>
    <div class="row">
        <div class="container">
        <form action="<?= $persona != null ? site_url('persona/update') : site_url('persona/create')?>" method="POST">
            <div class="row">
                <div class="col">
                    <input type="text" classize="form-control" name="id" value="<?= $id != null ? $id : '' ?>" hidden>
                    <label for="name" class="form-label">Nombre: </label>
                    <input type="text" class="form-control" name="name" value="<?= $persona != null ? $persona->nombre : ''?>" placeholder="Nombre" required><br>
                    <label for="surname" class="form-label">Apellido: </label>
                    <input type="text" class="form-control" name="surname" value="<?= $persona != null ? $persona->apellido : ''?>" placeholder="Apellidos" required><br>
                    <label for="tlf" class="form-label">Teléfono: </label>
                    <input type="text" class="form-control" name="tlf" value="<?= $persona != null ? $persona->tlf : ''?>" placeholder="Número de teléfono" required><br>
                    <label for="bornId" class="form-label">Nació: </label>
                    <select name="bornId" class="form-select" aria-label="País de Nacimiento" required>
                        <?php foreach($paises as $pais): ?>
                            <option value="<?= $pais->id ?>" <?= $persona != null && $persona->nace->id == $pais->id ? 'selected' : '' ?>><?= $pais->nombre ?></option>
                        <?php endforeach ?>
                    </select><br>
                    <label for="liveId" class="form-label">Vive: </label>
                    <select name="liveId" class="form-select" aria-label="Pais donde vivie" required>
                        <?php foreach($paises as $pais): ?>
                            <option value="<?= $pais->id ?>" <?= $persona != null && $persona->vive->id == $pais->id ? 'selected' : '' ?>><?= $pais->nombre ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label">Gustos: </label><br>
                    <?php foreach ($aficiones as $aficion): ?>
                        <label class="form-check-label">
                            <?= html_escape($aficion->nombre) ?>:

                            <input
                                type="checkbox"
                                class="form-check-input"
                                name="likesId[]"
                                value="<?= $aficion->id ?>"
                                <?= in_array((int) $aficion->id, $likesIds, true) ? 'checked' : '' ?>
                            >
                        </label>
                    <?php endforeach; ?>

                    <br>
                    <label class="form-label">Odios:</label>
                    <br>

                    <?php foreach ($aficiones as $aficion): ?>
                        <label class="form-check-label">
                            <?= html_escape($aficion->nombre) ?>:
                            <input
                                type="checkbox"
                                class="form-check-input"
                                name="dislikesId[]"
                                value="<?= $aficion->id ?>"
                                <?= in_array((int) $aficion->id, $dislikesIds, true) ? 'checked' : '' ?>
                            >
                        </label>
                    <?php endforeach; ?>
                    <div class="row">
                        <button type="submit" class="btn btn-success">Crear</button>
                    </div>
                </div>
            </div>
        </form>
        </div>
    </div>
</div>