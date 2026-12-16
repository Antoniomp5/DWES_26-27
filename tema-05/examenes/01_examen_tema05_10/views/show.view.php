<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Recetas - PDO</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Mostrar Receta</legend>

                <form action="show.php" method="post">
                    <!-- título -->
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título:</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $titulo ?>" maxlength="120" readonly>
                    </div>
                    <!-- desripción --> 
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion" value="<?= $descripcion ?>" readonly>
                    </div>
                    <!-- tiempo en minutos -->
                    <div class="mb-3">
                        <label for="tiempo_minutos" class="form-label">Tiempo (minutos):</label>
                        <input type="number" min="1" step="1" class="form-control" id="tiempo_minutos" name="tiempo_minutos" value="<?= $tiempo_minutos ?>" readonly>
                    </div>
                    <!-- raciones -->
                    <div class="mb-3">
                        <label for="raciones" class="form-label">Raciones:</label>
                        <input type="number" min="1" step="1" value="1" class="form-control" id="raciones" name="raciones" value="<?= $raciones ?>" readonly>
                    </div>
                    <!-- dificultad -->
                    <div class="mb-3">
                        <label for="dificultad" class="form-label">Dificultad:</label>
                        <input type="text" class="form-control" id="dificultad" name="dificultad" value="<?= $dificultad ?>" readonly>
                    </div>
                    <!-- categoría -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <input type="text" class="form-control" id="categoria" name="categoria" value="<?= $categoria ?>" readonly>
                    </div>
                    <!-- ingredientes -->
                    <div class="mb-3">
                        <label for="ingredientes" class="form-label">Ingredientes:</label>
                        <ul class="list-group">
                            <?php foreach ($ingredientes as $ingrediente) : ?>
                                <li class="list-group-item"><?= $ingrediente ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>  
                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-primary" href="index.php" role="button">Volver</a>
                        <a class="btn-solid theme-warning" href="edit.php" role="button">Editar</a>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>