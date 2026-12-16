<div class="container">
    <div class="row">
        <h1>Lista de Jornadas</h1>
    </div>
    <div class="row">
        <table class="table">
            <thead>
                <th class="col">Número</th>
                <th class="col">Fecha de Inicio</th>
                <th class="col">Fecha de fin</th>
                <th class="col">Resultados</th>
            </thead>
            <tbody>
                <?php foreach($jornadas as $jornada): ?>
                    <tr>
                        <td><?= $jornada->numero ?: $jornada->id ?></td>
                        <td><?= $jornada->fechaInicio ?></td>
                        <td><?= $jornada->fechaFin ?></td>
                        <td><a class="btn btn-info" href="<?= base_url() . 'resultado/list?numero=' . $jornada->numero ?>">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="row">
        <a class="btn btn-primary" href="<?= base_url() ?>">Volver</a>
    </div>
</div>