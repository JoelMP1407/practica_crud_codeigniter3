<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehiculo - Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <h2><?= isset($vehiculo) ? 'Editar' : 'Nuevo' ?></h2>
    <?php 
        $accion = isset($vehiculo)
            ? site_url('vehiculos/actualizar/'.$vehiculo['id'])
            : site_url('vehiculos/guardar');
    ?>

    <?= form_open($accion)?>
    <div class="mb-3">
        <label for="">Marca</label>
        <input class="form-control" type="text" name="marca" 
              value="<?= isset($vehiculo) ? $vehiculo['marca']: set_value('marca')?>" required> <br>
        <label for="">Modelo</label>
        <input class="form-control" type="text" name="modelo" 
              value="<?= isset($vehiculo) ? $vehiculo['modelo']: set_value('modelo')?>" required> <br>
        <label for="">Placa</label>
        <input class="form-control" type="text" name="placa" 
              value="<?= isset($vehiculo) ? $vehiculo['placa']: set_value('placa')?>" required> <br>
        <label for="">Año de Fabricación</label>
        <input class="form-control" type="text" name="anio_fabricacion" 
              value="<?= isset($vehiculo) ? $vehiculo['anio_fabricacion']: set_value('anio_fabricacion')?>" required> <br>
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="<?= site_url('vehiculos') ?>" class="btn btn-secondary ms-2">Cancelar</a>
    </div>
    <?= form_close() ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>