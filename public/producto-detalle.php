<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioProductos.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$repositorio = new RepositorioProductos(__DIR__ . '/../datos/datos.json');
$idSolicitado = (int) filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$productoEncontrado = true;
try {
    $producto = $repositorio->buscarPorId($idSolicitado);
} catch (OutOfBoundsException $error) {
    $productoEncontrado = false;
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>
            <?= $productoEncontrado ? 'Concensionario Pegassu - ' . escapar($producto->obtenerNombre()) : 'Auto no encontrado - Concensionario Pegassu' ?>
        </title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Bienvenido a Concensionario Pegassu</h1>
            <nav aria-label="Principal">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php" aria-current="page">Autos</a></li>
                    <li><a href="contacto.php">Contacto</a></li>    
                </ul>
            </nav>
        </header>

        <main>
            <nav class="migas" aria-label="Ruta de navegacion">
                <ol>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Autos</a></li>
                    <li aria-current="page">
                        <?= $productoEncontrado ? escapar($producto->obtenerNombre()) : 'No encontrado' ?>
                    </li>
                </ol>
            </nav>

            <?php if ($productoEncontrado): ?>
                <article>
                    <img src="<?= escapar($producto->obtenerImagen()) ?>" alt="Foto de <?= escapar($producto->obtenerNombre()) ?>">
                    <h3><?= escapar($producto->obtenerNombre()) ?></h3>
                    <p>Categoría: <?= escapar($producto->obtenerCategoria()->obtenerNombre()) ?></p>
                    <p>Precio: <?= $producto->obtenerPrecioFormateado() ?></p>
                    <p><?= escapar($producto->obtenerDescripcion()) ?></p>
                    <?php mostrarDisponibilidad($producto); ?>
                    <a href="productos.php">Volver al catálogo</a>
                </article>
            <?php else: ?>
                <article>
                    <h3>Auto no encontrado</h3>
                    <p>El vehículo que buscas no existe o ya no está disponible.</p>
                    <a href="productos.php">Volver al catálogo</a>
                </article>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; 2026 Mi Tienda Tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>