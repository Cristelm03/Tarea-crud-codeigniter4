<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Colegio - <?= isset($title) ? $title : 'Dashboard' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Materialize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body { display: flex; min-height: 100vh; flex-direction: column; }
        main { flex: 1 0 auto; padding: 20px; }
        .nav-wrapper { padding: 0 20px; }
        .brand-logo { font-size: 1.8rem; }
        .sidenav li a { font-size: 1.1rem; }
        footer.page-footer { background-color: #dd4814; }
        .modal { max-height: 80%; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="blue darken-2">
            <div class="nav-wrapper">
                <a href="<?= base_url('/') ?>" class="brand-logo">Mi Colegio</a>
                <a href="#" data-target="mobile-menu" class="sidenav-trigger">
                    <i class="material-icons">menu</i>
                </a>
                <ul class="right hide-on-med-and-down">
                    <li><a href="<?= base_url('/alumnos') ?>">Alumnos</a></li>
                </ul>
            </div>
        </nav>

        <!-- Mobile menu -->
        <ul class="sidenav" id="mobile-menu">
            <li><a href="<?= base_url('/alumnos') ?>">Alumnos</a></li>
            <li><a href="<?= base_url('/cursos') ?>">Cursos</a></li>
            <li><a href="<?= base_url('/asignaciones') ?>">asignaciones</a></li>
        </ul>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="card-panel green lighten-4 green-text text-darken-4">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="card-panel red lighten-4 red-text text-darken-4">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <div class="row">
        <h1 class="center-align">Florecita Cristel Morales Lux</h1>
        <h2 class="center-align">5190-21-9572</h2>
    </div>

    <!-- FOOTER -->
    <footer class="page-footer">
        <div class="container">
            <div class="row">
                <div class="col s12">
                    <p class="white-text center-align">
                        &copy; <?= date('Y') ?> Mi Colegio. Todos los derechos reservados.
                    </p>
                    <p class="white-text center-align">
                        Entorno: <?= ENVIRONMENT ?> | Renderizado en {elapsed_time} segundos | Memoria usada: {memory_usage} MB
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Materialize JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializar Sidenav
            var elems = document.querySelectorAll('.sidenav');
            M.Sidenav.init(elems);

            // Inicializar Modals
            var modals = document.querySelectorAll('.modal');
            M.Modal.init(modals);
        });
    </script>

</body>
</html>