<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehiculos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container py-4">
    <h2 class="fw-bold">Lista de Vehículos</h2>
    <a href="<?= site_url('vehiculos/crear')?>" class="btn btn-primary">+ Nuevo Vehículo</a> <br> <br>  
    <table class="table table-bordered">
        <thead>
            <tr class="table-dark">
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Placa</th>
                <th>Anio de Fabricacion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vehiculos as $v): ?>
                <tr class="table-info">
                    <td><?=  $v['id'] ?></td>
                    <td><?=  $v['marca'] ?></td>
                    <td><?=  $v['modelo'] ?></td>
                    <td><?=  $v['placa'] ?></td>
                    <td><?=  $v['anio_fabricacion'] ?></td>
                    <td>
                        <a href="<?= site_url('vehiculos/editar/' . $v['id']) ?>" class="btn btn-warning">Editar</a>
                        <a href="<?= site_url('vehiculos/eliminar/' . $v['id']) ?>" onclick="return confirm('Quieres eliminar este vehiculo?')" class="btn btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>