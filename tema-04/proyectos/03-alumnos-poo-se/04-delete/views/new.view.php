<!doctype html>
<html lang="es">

<head>
    <!-- Cargar la cabecera de la aplicación -->
    <?php require_once __DIR__ . '/layouts/head.layout.php'; ?>
    <title>Proyecto 4.3 - CRUD Alumnos - POO Sin Encapsulación</title>
</head>

<body>
    <!-- capa principal de la aplicación -->
    <div class="container mt-3">

        <!-- cabecera de la aplicación -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>

        <!-- contenido principal de la aplicación -->
        <main>
            <div class="content">
                <legend>Formulario de Creación de Alumno</legend>

                <form action="create.php" method="post">
                    <!-- Nombre -->
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $alumno->nombre ?? '' ?>" required>
                    </div>

                    <!-- Apellidos -->
                    <div class="mb-3">
                        <label for="apellidos" class="form-label">Apellidos:</label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?= $alumno->apellidos ?? '' ?>" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= $alumno->email ?? '' ?>" required>
                    </div>

                    <!-- Fecha de Nacimiento -->
                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                        <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= $alumno->fecha_nacimiento ?? '' ?>" required>
                    </div>

                    <!-- Curso -->
                    <div class="mb-3">
                        <label for="curso" class="form-label">Curso:</label>
                        <button class="form-control combobox-toggle" type="button"
                            data-bs-toggle="combobox"
                            data-bs-name="curso"
                            data-bs-placeholder="Seleccione curso …">
                            <span class="combobox-value"><?= $cursos[$alumno->curso ?? ''] ?? 'Seleccione Curso ...' ?></span>
                            <svg class="combobox-caret" width="10" height="16" viewBox="0 0 10 16" fill="none" xmlns="http://w3.org">
                                <path d="M0.46967 5.46967C0.762563 5.17678 1.23744 5.17678 1.53033 5.46967L5 8.93934L8.46967 5.46967C8.76256 5.17678 9.23744 5.17678 9.53033 5.46967C9.82322 5.76256 9.82322 6.23744 9.53033 6.53033L5.53033 10.5303C5.23744 10.8232 4.76256 10.8232 4.46967 10.5303L0.46967 6.53033C0.176777 6.23744 0.176777 5.76256 0.46967 5.46967Z" fill="currentcolor" />
                            </svg>
                        </button>
                        <div class="menu">
                            <?php foreach ($cursos as $indice => $curso) : ?>
                                <button class="menu-item <?= (($alumno->curso ?? null) === $indice) ? 'selected' : '' ?>"
                                    type="button"
                                    data-bs-value="<?= $indice ?>">
                                    <?= $curso ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Asignaturas -->
                    <!-- Genera dinámicamente una lista checkbox de asignaturas a partir del array $asignaturas -->
                    <div class="mb-3">
                        <label for="asignaturas" class="form-label">Asignaturas:</label>
                        <?php foreach ($asignaturas as $indice => $asignatura) : ?>
                            <div class="form-check">
                                <div class="form-field">
                                    <input type="checkbox" id="check_<?= $indice ?>" class="check theme-secondary" name="asignaturas[]" value="<?= $indice ?>" <?= in_array($indice, $alumno->asignaturas ?? []) ? 'checked' : '' ?> />
                                    <label for="check_<?= $indice ?>"><?= $asignatura ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <br>
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <a class="btn-solid theme-danger" href="index.php" role="button">Cancelar</a>
                        <button type="reset" class="btn-solid theme-warning">Borrar</button>
                        <button type="submit" class="btn-solid theme-primary">Actualizar Alumno</button>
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