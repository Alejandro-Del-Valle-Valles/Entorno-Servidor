<div class="container">
    <div class="row">
        <h1>Jornada número <?= $jornada->numero ?></h1>
    </div>
    <div class="row">
        <table class="table">
            <thead>
                <th class="col">Equipos</th>
                <th class="col">Resultado</th>
            </thead>
            <tbody>
                <?php foreach($resultados as $resultado): ?>
                <tr>
                    <td><?= $resultado->equipoLocal->nombre ?> - <?= $resultado->equipoVisitante->nombre ?></td>
                    <td><?= $resultado->golesLocal ?> - <?= $resultado->golesVisitante ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="row">
        <a class="btn btn-primary" href="<?= base_url() ?>">Volver</a>
    </div>
</div>