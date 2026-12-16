<div class="container">
    <div class="row">
        <h1>Crear Jornada</h1>
    </div>
    <div class="row m-2">
        <form action="<?= base_url() . 'jornada/create' ?>" method="POST">
            <div class="container">
                <div class="row m-2 col-3">
                    <label class="form-label" for="numero">Número: </label>
                    <input type="number" class="form-input" name="numero" required min="1">
                </div>
                <div class="row m-2 col-3">
                    <label class="form-label" for="fechaInicio">Fecha de Inicio: </label>
                    <input type="date" class="form-input" name="fechaInicio" required>
                </div>
                <div class="row m-2 col-3">
                    <label class="form-label" for="fechaFin">Fecha Fin: </label>
                    <input type="date" class="form-input" name="fechaFin" required>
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