<div class="container-sm">
    <div class="row">
        <h1>Aficiones</h1>
    </div>
    <div class="row">
        <form action="<?= site_url('aficion/create_update_view') ?>">
            <button type="submit" class="btn btn-primary">Crear</button>
        </form>
    </div>
    <div class="row">
        <table>
            <thead>
                <th>Nombre</th>
                <th>Actualizar</th>
                <th>Eliminar</th>
            </thead>
            <tbody>
            <?php foreach($aficiones as $aficion): ?>
                <tr>
                    <td><?= $aficion->nombre ?></td>
                    <td>
                        <form action="<?= site_url('aficion/create_update_view/' . $aficion->id) ?>" method="GET">
                            <button type="submit" class="btn btn-info"><i class="bi bi-pen"></i></button>
                        </form>
                    </td>
                    <td>
                        <form action="<?= site_url('aficion/delete') ?>" method="POST">
                            <input type="text" value="<?= $aficion->id ?>" name="id" hidden>
                            <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Author Lua DeVV -->