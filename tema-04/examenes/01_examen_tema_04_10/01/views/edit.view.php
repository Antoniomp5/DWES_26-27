<!doctype html>
<html lang="es">

<head>
    <!-- Cargar la cabecera de la aplicación -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Examen 4.1 - CRUD Libros - POO Sin Encapsulación</title>
</head>

<body>
    <!-- capa principal de la aplicación -->
    <div class="container mt-3">

        <!-- cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- contenido principal de la aplicación -->
        <main>
            <div class="content">
                <legend>Tabla de Libros</legend>

                <form action="update.php?id=<?= $id ?? '' ?>" method="post">
                    <!-- Titulo -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Título:</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" value="<?= $libro->titulo ?? '' ?>" required>
                    </div>

                    <!-- Fecha de Publicacion -->
                    <div class="mb-3">
                        <label for="fecha_publicacion" class="form-label"></label>
                        <input type="date" class="form-control" id="fecha_publicacion" name="fecha_publicacion" value="<?= $libro->fecha_pubicacion ?? '' ?>" required>
                    </div>

                    <!-- Autor -->
                    <div class="mb-3">
                        <label for="autor" class="form-label"></label>
                        <input type="text" class="form-control" id="autor" name="autor" value="<?= $libro->autor ?? '' ?>" required>
                    </div>

                    <!-- Categoria -->
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoira:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="curso"
                            data-bs-placeholder="Seleccione curso …">
                            <span class="combobox-value"><?= $categorias[$libro->categoria ?? ''] ?? 'Seleccione Curso ...' ?></span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://w3.org">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <?php foreach ($categorias as $indice => $categoria) : ?>
                                <button class="menu-item <?= (($libro->categoria ?? null) === $indice) ? 'selected' : '' ?>"
                                    type="button"
                                    data-bs-value="<?= $indice ?>">
                                    <?= $curso ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Etiquetas -->
                    <!-- Genera dinámicamente una lista checkbox de etiquetas a partir del array $etiquetas-->
                    <div class="mb-3">
                        <label for="asignaturas" class="form-label">Etiquetas:</label>
                        <?php foreach ($etiquetas as $indice => $etiqueta) : ?>
                            <div class="form-check">
                                <div class="form-field">
                                    <input type="checkbox" id="check_<?= $indice ?>" class="check theme-secondary" name="asignaturas[]" value="<?= $indice ?>" <?= in_array($indice, $libro->etiquetas ?? []) ? 'checked' : '' ?> />
                                    <label for="check_<?= $indice ?>"><?= $etiquetas ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Número Páginas -->
                    <div class="mb-3">
                        <label for="numero_paginas" class="form-label"></label>
                        <input type="email" class="form-control" id="numero_paginas" name="numero_paginas" value="<?= $libro->numero_paginas  ?? '' ?>" required>
                    </div>

                    <!-- Precio -->
                    <div class="mb-3">
                        <label for="precio" class="form-label"></label>
                        <input type="email" class="form-control" id="precio" name="precio" value="<?= $libro->precio ?? '' ?>" required>
                    </div>
                    <br>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <a class="btn-solid theme-secondary" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Borrar</button>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Libro</button>
                    </div>

                </form>
            </div>

        </main>

        <!-- pie de página de la aplicación -->
        <?php require_once __DIR__ . '/partials/footer.partial.php'; ?>

        <!-- js bootstrap básico 6.0 -->
        <?php require_once __DIR__ . '/layouts/js_bootstrap.php'; ?>
    </div>
</body>

</html>