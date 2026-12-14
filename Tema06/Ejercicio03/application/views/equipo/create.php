<div class="container">
    <div class="row">
        <h1>Crear Equipo</h1>
    </div>
    <div class="row m-2">
        <form action="<?= base_url() . 'equipo/create' ?>" method="POST">
            <div class="container">
                <div class="row m-2 col-3">
                    <label class="form-label" for="nombre">Nombre: </label>
                    <input type="text" class="form-input" name="nombre" required min="1">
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