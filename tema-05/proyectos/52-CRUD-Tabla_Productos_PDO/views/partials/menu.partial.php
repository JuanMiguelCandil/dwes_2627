<!-- Menú principal de navegación, ordenación y búsqueda -->
<nav class="navbar md:navbar-expand bg-1 mb-3">
    <div class="container-fluid">
        <div class="navbar-nav flex-row me-auto align-items-center">
            <a class="nav-link px-2 fw-bold text-dark">Productos</a>
            <a class="nav-link px-2 text-primary" href="index.php">Listado</a>
            <a class="nav-link px-2 text-primary" href="new.php">Nuevo</a>

            <!-- Desplegable de ordenación por número de columna (1 a 7) -->
            <div class="nav-item">
                <button class="nav-link text-primary border-0 bg-transparent" type="button" data-bs-toggle="menu" aria-expanded="false">
                    Ordenar
                </button>
                <div class="menu">
                    <a class="menu-item" href="order.php?criterio=1">1. ID</a>
                    <a class="menu-item" href="order.php?criterio=2">2. Nombre</a>
                    <a class="menu-item" href="order.php?criterio=3">3. Descripción</a>
                    <a class="menu-item" href="order.php?criterio=4">4. Categoría</a>
                    <a class="menu-item" href="order.php?criterio=5">5. Etiquetas</a>
                    <a class="menu-item" href="order.php?criterio=6">6. Stock</a>
                    <a class="menu-item" href="order.php?criterio=7">7. Precio</a>
                </div>
            </div>
        </div>

        <!-- Formulario GET para filtrar por expresión en cualquier campo -->
        <form class="d-flex gap-2" method="GET" action="filter.php">
            <input
                class="form-control"
                type="search"
                name="expresion"
                placeholder="Buscar..."
                value="<?= htmlspecialchars((string) ($_GET['expresion'] ?? $expresion ?? '')) ?>"
                aria-label="Buscar">
            <button class="btn-solid theme-primary" type="submit">Buscar</button>
        </form>
    </div>
</nav>