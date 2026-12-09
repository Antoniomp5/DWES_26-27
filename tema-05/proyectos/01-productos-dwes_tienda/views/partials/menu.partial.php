<!-- Menú principal de la aplicación con buscador (Bootstrap 6) -->
<nav class="navbar md:navbar-expand bg-1">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Productos</a>
        
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menú</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
            </div>
            
            <div class="drawer-body d-flex flex-column md:flex-row md:items-center gap-3">
                <ul class="nav navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Listado</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="new.php">Nuevo</a>
                    </li>
                        <li class="nav-item">
                        <a class="nav-link" href="order.php">Ordenar</a>
                    </li>
                </ul>

                <!-- Formulario de búsqueda -->
                <form class="d-flex gap-2" role="search" action="filter.php" method="GET">
                    <input class="form-control" type="search" name="q" placeholder="Buscar producto..." aria-label="Buscar">
                    <button class="btn btn-outline-primary" type="submit">Buscar</button>
                </form>
            </div>
        </dialog>
    </div>
</nav>