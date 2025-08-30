<!DOCTYPE html>
<html>
<head>
    <title>Lista de Alumnos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="nav-wrapper blue">
            <a href="<?= site_url('/') ?>" class="brand-logo">&nbsp;Sistema Escolar</a>
            <ul class="right hide-on-med-and-down">
                <li><a href="<?= site_url('/') ?>"><i class="material-icons left">people</i>Menu</a></li>
                <li><a href="<?= site_url('alumnos') ?>"><i class="material-icons left">people</i>Alumnos</a></li>
                <li><a href="<?= site_url('cursos') ?>"><i class="material-icons left">book</i>Cursos</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h4 class="center-align">Alumnos</h4>

        <div class="row">
            <a class="btn waves-effect blue" href="<?= site_url('alumnos/create') ?>">
                <i class="material-icons left">add</i>Nuevo Alumno
            </a>
        </div>

        <table class="striped highlight responsive-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Dirección</th>
                    <th>Móvil</th>
                    <th>Email</th>
                    <th>Asignar Cursos</th>
                    <th>Ver Cursos</th>
                    <th>Inactivo</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $alumno): ?>
                <tr>
                    <td><?= $alumno['alumno'] ?></td>
                    <td><?= $alumno['nombre'] ?></td>
                    <td><?= $alumno['apellido'] ?></td>
                    <td><?= $alumno['direccion'] ?></td>
                    <td><?= $alumno['movil'] ?></td>
                    <td><?= $alumno['email'] ?></td>
                    <td>
                        <!-- Botón Asignar -->
                        <a href="#modalAsignar<?= $alumno['alumno'] ?>" class="modal-trigger btn-small 
                           <?= count($alumno['cursos_asignados']) > 0 ? 'orange' : 'grey' ?>">
                            <i class="material-icons">add_circle</i>
                        </a>
                    </td>
                    <td>
                         <!-- Botón Ver cursos -->
                        <?php if (count($alumno['cursos_asignados']) > 0): ?>
                        <a href="#modalVer<?= $alumno['alumno'] ?>" class="modal-trigger btn-small green">
                            <i class="material-icons">visibility</i>
                        </a>
                        <?php endif; ?>
                    </td>
                    <td><?= $alumno['inactivo'] ? 'Sí' : 'No' ?></td>
                    <td>
                        <a class="btn-small blue" href="<?= site_url('alumnos/edit/' . $alumno['alumno']) ?>">✏️ Editar</a>
                    </td>
                    <td>
                        <a class="btn-small red" href="<?= site_url('alumnos/delete/' . $alumno['alumno']) ?>" onclick="return confirm('¿Seguro que quieres eliminar?')">🗑️ Eliminar</a>
                    </td>
                </tr>

                <!-- Modal Asignar Cursos -->
                <div id="modalAsignar<?= $alumno['alumno'] ?>" class="modal">
                    <div class="modal-content">
                        <h5>Asignar Cursos a <?= $alumno['nombre'] . " " . $alumno['apellido'] ?></h5>

                        <form method="post" action="<?= site_url('asignaciones/create') ?>">
                            <!-- Alumno + Curso en un solo campo -->
                            <input type="hidden" name="asignacion" id="asignacion_<?= $alumno['alumno'] ?>">

                            <div class="input-field">
                                <select id="cursoSelect_<?= $alumno['alumno'] ?>" required>
                                    <option value="" disabled selected>Selecciona un curso</option>
                                    <?php foreach ($cursos as $curso): ?>
                                        <option value="<?= $curso['curso'] ?>"><?= $curso['nombre'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="cursoSelect_<?= $alumno['alumno'] ?>">Curso</label>
                            </div>

                            <button type="submit" class="btn green">
                                <i class="material-icons left">check</i>Asignar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Modal Ver Cursos -->
                <div id="modalVer<?= $alumno['alumno'] ?>" class="modal">
                    <div class="modal-content">
                        <h5>Cursos Asignados a <?= $alumno['nombre'] ?></h5>
                        <ul class="collection">
                            <?php foreach ($alumno['cursos_asignados'] as $cursoNombre): ?>
                                <li class="collection-item"><?= $cursoNombre ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var elems = document.querySelectorAll('.modal');
            M.Modal.init(elems);

            var elems = document.querySelectorAll('select');
            M.FormSelect.init(elems);

            document.querySelectorAll('select[id^="cursoSelect_"]').forEach(select => {
                select.addEventListener('change', function() {
                    let alumnoId = this.id.split("_")[1];
                    let cursoId  = this.value;

                    document.getElementById('asignacion_' + alumnoId).value = alumnoId + "|" + cursoId;
                });
            });
        });
    </script>
</body>
</html>