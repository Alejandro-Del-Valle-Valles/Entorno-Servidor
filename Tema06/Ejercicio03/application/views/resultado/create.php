<div class="container">
    <div class="row">
        <h1>Crear Resultado</h1>
    </div>
    <div class="row m-2">
        <form action="<?= base_url() . 'resultado/create' ?>" method="POST">
            <div class="container">
                <div class="row m-2 col-3">
                    <label class="form-label" for="numero">Número de jornada: </label>
                    <select name="jornadaId" class="formSelect">
                        <?php foreach($jornadas as $jornada): ?>
                            <option value="<?= $jornada->id ?>"><?= $jornada->numero ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row m-2 col-3">
                    <label class="form-label" for="equipoLocal">Equipo Local: </label>
                    <select name="equipoLocal" class="equipoLocal">
                        <?php foreach($equipos as $equipo): ?>
                            <option value="<?= $equipo->id ?>"><?= $equipo->nombre ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label" for="golesLocal">Equipo Local: </label>
                    <input type="number" class="form-input" name="golesLocal" required min="0">
                </div>
                <div class="row m-2 col-3">
                    <label class="form-label" for="equipoVisitante">Equipo Visitante: </label>
                    <select name="equipoVisitante" class="equipoVisitante">
                        <?php foreach($equipos as $equipo): ?>
                            <option value="<?= $equipo->id ?>"><?= $equipo->nombre ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="form-label" for="golesVisitante">Equipo Visitante: </label>
                    <input type="number" class="form-input" name="golesVisitante" required min="0">
                </div>
                <div class="row m-2 col-1">
                    <input type="submit" class="btn btn-success" value="Crear">
                </div>
            </div>
        </form>
    </div>
    <div class="row m-2">
        <a class="btn btn-primary" href="<?= base_url() ?>">Volver</a>
    </div>
</div>