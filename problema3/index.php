<?php
require_once 'classes/Libro.php';

session_start();

// Inicializar catálogo de libros en la sesión si no existe
if (!isset($_SESSION['libros'])) {
    $_SESSION['libros'] = [];
}

// Limpiar catálogo
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $_SESSION['libros'] = [];
    header('Location: index.php');
    exit;
}

$page_title = "Biblioteca Virtual";
$mensaje = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libro = new Libro();
    
    $libro->setIsbn($_POST['isbn'] ?? '');
    $libro->setTitulo($_POST['titulo'] ?? '');
    $libro->setAutor($_POST['autor'] ?? '');
    $libro->setAnioPublicacion($_POST['anio_publicacion'] ?? date('Y'));
    
    // Guardar el libro en la sesión (guardamos la información estructurada de su método mostrarInformacion)
    $_SESSION['libros'][] = $libro->mostrarInformacion();
    $mensaje = "¡Libro registrado exitosamente!";
}

include '../includes/header.php';
?>

<div class="row g-4">
    <!-- Título y Regreso -->
    <div class="col-12 d-flex justify-content-between align-items-center mb-2">
        <div>
            <h1 class="glow-text mb-0"><i class="bi bi-book me-2"></i>Biblioteca Virtual</h1>
            <p class="text-muted mb-0">Catálogo interactivo de libros. Registra y visualiza colecciones literarias usando POO.</p>
        </div>
        <div class="d-flex gap-2">
            <?php if (!empty($_SESSION['libros'])): ?>
                <a href="index.php?action=clear" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Vaciar Biblioteca</a>
            <?php endif; ?>
            <a href="../index.php" class="btn btn-outline-light border-secondary"><i class="bi bi-arrow-left"></i> Volver al Inicio</a>
        </div>
    </div>

    <!-- Mensaje de confirmación -->
    <?php if ($mensaje): ?>
        <div class="col-12">
            <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-30 text-success alert-dismissible fade show rounded-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $mensaje; ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Formulario de Entrada -->
    <div class="col-md-4">
        <div class="glass-card p-4 sticky-top" style="top: 90px; z-index: 100;">
            <h3 class="mb-4 text-primary"><i class="bi bi-plus-circle me-2"></i>Registrar Libro</h3>
            <form action="index.php" method="POST">
                <div class="mb-3">
                    <label for="isbn" class="glass-label">ISBN</label>
                    <input type="text" class="form-control glass-input" id="isbn" name="isbn" placeholder="Ej. 978-3-16-148410-0" required value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="titulo" class="glass-label">Título del Libro</label>
                    <input type="text" class="form-control glass-input" id="titulo" name="titulo" placeholder="Ej. Cien Años de Soledad" required value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="autor" class="glass-label">Autor</label>
                    <input type="text" class="form-control glass-input" id="autor" name="autor" placeholder="Ej. Gabriel García Márquez" required value="<?php echo htmlspecialchars($_POST['autor'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="anio_publicacion" class="glass-label">Año de Publicación</label>
                    <input type="number" max="<?php echo date('Y') + 5; ?>" min="0" class="form-control glass-input" id="anio_publicacion" name="anio_publicacion" placeholder="Ej. 1967" required value="<?php echo htmlspecialchars($_POST['anio_publicacion'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn btn-glow-primary w-100 mt-3">
                    <i class="bi bi-journal-plus me-2"></i>Añadir a Biblioteca
                </button>
            </form>
        </div>
    </div>

    <!-- Catálogo de Libros -->
    <div class="col-md-8">
        <div class="glass-card p-4 min-h-100">
            <h3 class="mb-4 text-pink"><i class="bi bi-bookmark-star me-2"></i>Catálogo de Obras</h3>
            
            <?php if (!empty($_SESSION['libros'])): ?>
                <div class="row g-3">
                    <?php foreach ($_SESSION['libros'] as $idx => $lib): ?>
                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 bg-dark bg-opacity-40 border border-secondary border-opacity-30 h-100 d-flex flex-column justify-content-between transition" style="box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge badge-indigo text-xs">Libro #<?php echo $idx + 1; ?></span>
                                        <span class="text-teal small"><i class="bi bi-calendar3 me-1"></i><?php echo htmlspecialchars($lib['anio_publicacion']); ?></span>
                                    </div>
                                    <h5 class="text-white fw-bold mb-1 mt-2 text-truncate" title="<?php echo htmlspecialchars($lib['titulo']); ?>">
                                        <?php echo htmlspecialchars($lib['titulo']); ?>
                                    </h5>
                                    <p class="text-muted small mb-3"><i class="bi bi-person me-1"></i><?php echo htmlspecialchars($lib['autor']); ?></p>
                                </div>
                                <div class="pt-2 border-top border-secondary border-opacity-20 d-flex align-items-center justify-content-between">
                                    <span class="text-muted text-xs">ISBN:</span>
                                    <span class="text-white small fw-mono"><?php echo htmlspecialchars($lib['isbn']); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 my-5">
                    <i class="bi bi-book-half text-muted fs-1 mb-3 d-block"></i>
                    <h5 class="text-muted">La biblioteca está vacía</h5>
                    <p class="text-muted small px-4">Utilice el formulario del panel izquierdo para registrar el primer libro de la colección y ver cómo se organiza el catálogo virtual.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
