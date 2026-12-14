<div class="container">
    <div class="row">
        <h1>Lista de Equipos</h1>
    </div>
    <div class="row">
        <table class="table">
            <thead>
                <th class="col">Nombre del equipo</th>
            </thead>
            <tbody>
                <?php foreach($equipos as $equipo): ?>
                    <tr>
                        <td><?= $equipo->nombre ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="row">
        <a class="btn btn-primary" href="<?= base_url() .'home/index' ?>">Volver</a>
    </div>
</div>