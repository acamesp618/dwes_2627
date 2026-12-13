<!-- Menú principal de la aplicación -->
<nav class="navbar md:navbar-expand bg-1">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Productos</a>
        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDrawer" aria-controls="navbarDrawer" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>
        <dialog class="drawer drawer-end" tabindex="-1" id="navbarDrawer" aria-labelledby="navbarDrawerLabel">
            <div class="drawer-header">
                <h5 class="drawer-title" id="navbarDrawerLabel">Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
            </div>
            <div class="drawer-body mb-2 md:mb-0">
                <ul class="nav navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Listado</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="new.php">Nuevo</a>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" type="button" data-bs-toggle="menu" aria-expanded="false">
                            Ordenar
                        </button>
                        <div class="menu">
                            <a class="menu-item" href="order.php?criterio=1">Id</a>
                            <a class="menu-item" href="order.php?criterio=2">Nombre</a>
                            <a class="menu-item" href="order.php?criterio=3">Descripción</a>
                            <a class="menu-item" href="order.php?criterio=4">Categoría</a>
                            <a class="menu-item" href="order.php?criterio=5">Etiquetas</a>
                            <a class="menu-item" href="order.php?criterio=6">Stock</a>
                            <a class="menu-item" href="order.php?criterio=7">Precio</a>
                        </div>
                    </li>
                </ul>
                <!-- Formulario de búsqueda que envía la expresión por GET a filter.php -->
                <form class="hstack gap-2" role="search" action="filter.php" method="get">
                    <input class="form-control" type="search" placeholder="Buscar" aria-label="Buscar" name="expresion">
                    <button class="btn-solid theme-secondary" type="submit">Buscar</button>
                </form>
            </div>
        </dialog>
    </div>
</nav>