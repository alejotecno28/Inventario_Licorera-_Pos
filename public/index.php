<?php

require_once '../app/Controllers/AuthController.php';
require_once '../app/Controllers/DashboardController.php';

$page   = $_GET['page']   ?? '';
$action = $_GET['action'] ?? '';

// LOGIN
if($action === 'login'){
    (new AuthController())->login();
    exit;
}

// LOGOUT
if($action === 'logout'){
    (new AuthController())->logout();
    exit;
}

// DASHBOARD
if($page === 'dashboard'){
    (new DashboardController())->index();
    exit;
}

// PRODUCTOS
if($page === 'products'){
    echo "<h1>Modulo Productos</h1>";
    exit;
}

// CATEGORIAS
if($page === 'categorias'){
    echo "<h1>Modulo Categorias</h1>";
    exit;
}

// MARCAS
if($page === 'marcas'){
    echo "<h1>Modulo Marcas</h1>";
    exit;
}

// CLIENTES
if($page === 'clientes'){
    echo "<h1>Modulo Clientes</h1>";
    exit;
}

// PROVEEDORES
if($page === 'proveedores'){
    echo "<h1>Modulo Proveedores</h1>";
    exit;
}

// INVENTARIO
if($page === 'inventario'){
    echo "<h1>Modulo Inventario</h1>";
    exit;
}

// VENTAS
if($page === 'ventas'){
    echo "<h1>Modulo Ventas POS</h1>";
    exit;
}

// COMPRAS
if($page === 'compras'){
    echo "<h1>Modulo Compras</h1>";
    exit;
}

// REPORTES
if($page === 'reportes'){
    echo "<h1>Modulo Reportes</h1>";
    exit;
}

// USUARIOS
if($page === 'usuarios'){
    echo "<h1>Modulo Usuarios</h1>";
    exit;
}

// LOGIN POR DEFECTO
require '../app/Views/auth/login.php';