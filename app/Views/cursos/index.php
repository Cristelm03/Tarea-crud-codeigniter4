<!DOCTYPE html>
<html>
<head>
    <title>Lista de Cursos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h4><?= $titulo ?></h4>

        <div class="row">
            <a class="btn waves-effect green" href="<?= site_url('alumnos') ?>">🏠 Volver al Inicio</a>
            <a class="btn waves-effect blue" href="<?= site_url('cursos/create') ?>">➕ Nuevo Curso</a>
        </div>

        <table class="striped highlight responsive-table">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Profesor</th>
                <th>Inactivo</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($cursos as $row): ?>
            <tr>
                <td><?= $row['curso'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['profesor'] ?></td>
                <td><?= $row['inactivo'] ? 'Sí' : 'No' ?></td>
                <td>
                    <a class="btn-small blue" href="<?= site_url('cursos/edit/' . $row['curso']) ?>">✏️ Editar</a>
                    <a class="btn-small red" href="<?= site_url('cursos/delete/' . $row['curso']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>