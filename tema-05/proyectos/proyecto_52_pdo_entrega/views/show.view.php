<!doctype html>
<html lang="es">

<head>
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.1 - Detalle de Producto</title>
</head>

<body>
    <div class="container mt-3">

        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Detalles del Producto</legend>

                <form>
                    <!-- ID -->
                    <div class="mb-3">
                        <label for="id" class="form-label">ID:</label>
                        <input type="text" class="form-control" id="id" value="<?= $producto->id ?>" disabled>
                    </div>

                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" value="<?= htmlspecialchars((string) $producto->nombre) ?>" disabled>
                    </div>

                    <!-- Descripción -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" value="<?= htmlspecialchars((string) $producto->descripcion) ?>" disabled>
                    </div>

                    <!-- Categoría -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <input type="text" class="form-control" id="categoria" value="<?= htmlspecialchars((string) $producto->categoria) ?>" disabled>
                    </div>

                    <!-- Etiquetas -->
                    <div class="mb-3">
                        <label for="etiquetas" class="form-label">Etiquetas:</label>
                        <input type="text" class="form-control" id="etiquetas" value="<?= htmlspecialchars((string) ($producto->etiquetas ?? 'Sin etiquetas')) ?>" disabled>
                    </div>

                    <!-- Stock -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" class="form-control" id="stock" value="<?= $producto->stock ?>" disabled>
                    </div>

                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio (€):</label>
                        <input type="text" class="form-control" id="precio" value="<?= number_format((float) $producto->precio, 2, ',', '.') ?>" disabled>
                    </div>

                    <br>
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-primary" href="index.php" role="button">Volver al listado</a>
                        <a class="btn-solid theme-warning" href="edit.php?id=<?= $producto->id ?>" role="button">Editar</a>
                    </div>
                </form>
            </div>
        </main>

        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>
