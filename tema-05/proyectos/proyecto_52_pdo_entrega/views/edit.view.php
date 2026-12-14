<!doctype html>
<html lang="es">

<head>
    <!-- Incluye metadatos y hojas de estilo de Bootstrap -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 5.2 - Productos - clase PDO</title>
</head>

<body>
    <div class="container mt-3">

        <!-- Incluye la cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <main>
            <div class="content">
                <legend>Formulario Editar Producto</legend>

                <!-- Formulario que envía los datos actualizados por POST a update.php pasando el ID por GET -->
                <form action="update.php?id=<?= $producto->id ?>" method="post">
                    <!-- Campo: Nombre del producto -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre"
                            value="<?= htmlspecialchars((string) $producto->nombre) ?>" required>
                    </div>
                    <!-- Campo: Descripción del producto -->
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <input type="text" class="form-control" id="descripcion" name="descripcion"
                            value="<?= htmlspecialchars((string) $producto->descripcion) ?>" required>
                    </div>
                    <!-- Campo: Unidades en stock (entero >= 0) -->
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" min="0" step="1" class="form-control" id="stock" name="stock"
                            value="<?= $producto->stock ?>" required>
                    </div>
                    <!-- Campo: Precio con dos decimales (>= 0) -->
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" min="0" step="0.01" class="form-control" id="precio" name="precio"
                            value="<?= $producto->precio ?>" required>
                    </div>
                    <!-- Selector desplegable dinámico de categorías a partir del array $categorias -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="categoria_id"
                            data-bs-value="<?= $producto->categoria_id ?>"
                            data-bs-placeholder="Seleccione Categoría …">
                            <span class="combobox-value"><?= htmlspecialchars((string) ($categorias[$producto->categoria_id] ?? 'Seleccione Categoría ...')) ?></span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://w3.org">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <!-- Genera un elemento de menú por cada categoría disponible -->
                            <?php foreach ($categorias as $id => $categoria) : ?>
                                <button class="menu-item <?= ($id == $producto->categoria_id) ? 'active' : '' ?>"
                                    type="button"
                                    data-bs-value="<?= $id ?>">
                                    <?= htmlspecialchars((string) $categoria) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <!-- Listado de checkboxes dinámico de etiquetas a partir del array $etiquetas -->
                    <div class="mb-3">
                        <label class="form-label">Etiquetas:</label>
                        <div class="checkbox-group">
                            <!-- Genera un checkbox por cada etiqueta disponible y marca las que ya tiene el producto -->
                            <?php foreach ($etiquetas as $id => $etiqueta) : ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="etiquetas[]"
                                        value="<?= $id ?>" id="etiqueta_<?= $id ?>"
                                        <?= in_array($id, $etiquetasProducto ?? []) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="etiqueta_<?= $id ?>"><?= htmlspecialchars((string) $etiqueta) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <br>
                    <!-- Botones de acción del formulario -->
                    <div class="btn-group" role="group">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Restaurar</button>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Producto</button>
                    </div>
                </form>
            </div>
        </main>

        <!-- Incluye el pie de página y el script JS de Bootstrap -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>