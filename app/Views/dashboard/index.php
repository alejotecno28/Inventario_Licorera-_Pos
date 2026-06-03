<?php
require_once __DIR__.'/../../Middleware/AuthMiddleware.php';

include __DIR__.'/../layouts/header.php';
include __DIR__.'/../layouts/sidebar.php';
?>

<div class="content-wrapper">

<section class="content">

<div class="container-fluid mt-3">

<div class="row">

<!-- Productos -->
<div class="col-lg-2">

<div class="small-box bg-info">

<div class="inner">

<h3><?= $productos['total']; ?></h3>

<p>Productos</p>

</div>

<div class="icon">

<i class="fas fa-box"></i>

</div>

</div>

</div>

<!-- Clientes -->
<div class="col-lg-2">

<div class="small-box bg-success">

<div class="inner">

<h3><?= $clientes['total']; ?></h3>

<p>Clientes</p>

</div>

<div class="icon">

<i class="fas fa-users"></i>

</div>

</div>

</div>

<!-- Proveedores -->
<div class="col-lg-2">

<div class="small-box bg-warning">

<div class="inner">

<h3><?= $proveedores['total']; ?></h3>

<p>Proveedores</p>

</div>

<div class="icon">

<i class="fas fa-truck"></i>

</div>

</div>

</div>

<!-- Ventas -->
<div class="col-lg-3">

<div class="small-box bg-primary">

<div class="inner">

<h3>
$<?= number_format($ventasHoy['total'],0,',','.'); ?>
</h3>

<p>Ventas Hoy</p>

</div>

<div class="icon">

<i class="fas fa-cash-register"></i>

</div>

</div>

</div>

<!-- Compras -->
<div class="col-lg-3">

<div class="small-box bg-danger">

<div class="inner">

<h3>
$<?= number_format($comprasHoy['total'],0,',','.'); ?>
</h3>

<p>Compras Hoy</p>

</div>

<div class="icon">

<i class="fas fa-cart-plus"></i>

</div>

</div>

</div>

</div>

<!-- Segunda Fila -->

<div class="row">

<div class="col-lg-4">

<div class="small-box bg-secondary">

<div class="inner">

<h3><?= $stockBajo['total']; ?></h3>

<p>Productos Bajo Stock</p>

</div>

<div class="icon">

<i class="fas fa-exclamation-triangle"></i>

</div>

</div>

</div>

</div>

</div>

</section>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>