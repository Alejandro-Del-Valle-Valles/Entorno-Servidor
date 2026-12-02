<?php R::aliases(['vive' => 'pais', 'nace' => 'pais']); ?>
<div class="container">
    <div class="row">
        <h1>Personas</h1>
    </div>

    <div class="row">
        <form action="<?= site_url('persona/create_update_view') ?>">
            <button type="submit" class="btn btn-primary">Crear</button>
        </form>
    </div>

    <div class="row">
        <table>
            <thead>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>Nació</th>
                <th>Vive</th>
                <th>Gustos</th>
                <th>Odios</th>
                <th>Actualizar</th>
                <th>Eliminar</th>
            </thead>
            <tbody>
                <?php foreach($personas as $persona): ?>
                    <tr>
                        <td><?= $persona->nombre ?></td>
                        <td><?= $persona->apellido ?></td>
                        <td><?= $persona->tlf ?></td>
                        <td><?= $persona->nace->nombre ?></td>
                        <td><?= $persona->vive->nombre ?></td>
                        <td>
                            <ul>
                                <?php foreach($persona->ownGustoList as $gusto): ?>
                                    <li><?= $gusto->aficion->nombre ?></li>
                                <?php endforeach ?>
                            </ul>
                        </td>
                        <td>
                            <ul>
                                <?php foreach($persona->ownOdioList as $odio): ?>
                                    <li><?= $odio->aficion->nombre ?></li>
                                <?php endforeach ?>
                            </ul>
                        </td>
                        <td>
                            <form action="<?= site_url('persona/create_update_view/' . $persona->id) ?>">
                                <button type="submit" class="btn btn-info"><i class="bi bi-pen"></i></button>
                            </form>
                        </td>
                        <td>
                            <form action="<?= site_url('persona/delete') ?>" method="POST">
                                <input type="text" value="<?= $persona->id ?>" name="id" hidden>
                                <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>