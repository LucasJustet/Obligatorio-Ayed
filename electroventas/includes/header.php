<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$paginaActual = isset($paginaActual) ? $paginaActual : 'inicio';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo : 'Electroventas'; ?></title>
    <link rel="stylesheet" href="/ObligatorioElectroventas/electroventas/css/style.css">
</head>
<body>
    <!-- BARRA DE NAVEGACIÓN -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <a href="../index.php">
                    <span class="brand-icon">🏢</span>
                    <span class="brand-text">Electroventas</span>
                </a>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item <?php echo $paginaActual === 'inicio' ? 'active' : ''; ?>">
                    <a href="../index.php">
                        <span class="nav-icon">🏠</span>
                        Inicio
                    </a>
                </li>
                <li class="nav-item <?php echo $paginaActual === 'proveedores' ? 'active' : ''; ?>">
                    <a href="/ObligatorioElectroventas/electroventas/modulos/proveedores.php">
                        <span class="nav-icon">👥</span>
                        Proveedores
                    </a>
                </li>
                <li class="nav-item <?php echo $paginaActual === 'categorias' ? 'active' : ''; ?>">
                    <a href="/ObligatorioElectroventas/electroventas/modulos/categorias.php">
                        <span class="nav-icon">📦</span>
                        Categorias
                    </a>
                </li>
                <li class="nav-item <?php echo $paginaActual === 'productos' ? 'active' : ''; ?>">
                    <a href="/ObligatorioElectroventas/electroventas/modulos/productos.php">
                        <span class="nav-icon">🏢</span>
                        Producto
                    </a>
                </li>
                <li class="nav-item <?php echo $paginaActual === 'stocks' ? 'active' : ''; ?>">
                    <a href="/ObligatorioElectroventas/electroventas/modulos/stocks.php">
                        <span class="nav-icon">📊</span>
                        Stock
                    </a>
                </li>
                <li class="nav-item <?php echo $paginaActual === 'pedido' ? 'active' : ''; ?>">
                    <a href="/ObligatorioElectroventas/electroventas/modulos/pedido.php">
                        <span class="nav-icon">📊</span>
                        Pedido
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <div class="content">