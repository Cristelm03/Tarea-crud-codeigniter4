<!DOCTYPE html>
<html>
<head>
    <title>Asignaciones</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
<div class="container">
    <!-- Botón para regresar al layout principal -->
    <div class="row">
        <div class="col s12">
            <a href="<?= site_url('/') ?>" class="btn blue waves-effect">
                <i class="material-icons left">arrow_back</i>Regresar al Inicio
            </a>
        </div>
    </div>

    <h4 class="center-align">Asignaciones</h4>

    <!-- Formulario para asignar curso a alumno -->
    <div class="card-panel grey lighten-4">
        <form action="<?= site_url('asignaciones/create') ?>" method="post">
            <div class="row">
                <div class="input-field col s6">
                    <select name="alumno" required>
                        <option value="" disabled selected>Selecciona Alumno</option>
                        <?php foreach ($alumnos as $alumno): ?>
                        <option value="<?= $alumno['alumno'] ?>"><?= $alumno['nombre'] . ' ' . $alumno['apellido'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Alumno</label>
                </div>
                <div class="input-field col s6">
                    <select name="curso" required>
                        <option value="" disabled selected>Selecciona Curso</option>
                        <?php foreach ($cursos as $curso): ?>
                        <option value="<?= $curso['curso'] ?>"><?= $curso['nombre'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label>Curso</label>
                </div>
            </div>
            <button type="submit" class="btn waves-effect green">
                <i class="material-icons left">assignment</i>Asignar
            </button>
        </form>
    </div>

    <!-- Tabla de asignaciones existentes -->
    <table class="striped highlight responsive-table">
        <thead>
            <tr>
                <th>ID Alumno</th>
                <th>Alumno</th>
                <th>ID Curso</th>
                <th>Curso</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($asignaciones as $asig): ?>
            <tr>
                <td><?= $asig['alumno'] ?></td>
                <td><?= $asig['nombre_alumno'] ?></td>
                <td><?= $asig['curso'] ?></td>
                <td><?= $asig['nombre_curso'] ?></td>
                <td>
                    <a class="btn-small red" href="<?= site_url('asignaciones/delete/' . $asig['id']) ?>" onclick="return confirm('¿Deseas eliminar esta asignación?')">
                        <i class="material-icons">delete</i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);
});
</script>
</body>
</html>