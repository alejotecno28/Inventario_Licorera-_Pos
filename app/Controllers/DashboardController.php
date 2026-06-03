<?php

require_once __DIR__ . '/../../config/database.php';

class DashboardController
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    public function index()
    {
        // Productos
        $productos = $this->db->query("
            SELECT COUNT(*) total
            FROM productos
        ")->fetch();

        // Clientes
        $clientes = $this->db->query("
            SELECT COUNT(*) total
            FROM clientes
        ")->fetch();

        // Proveedores
        $proveedores = $this->db->query("
            SELECT COUNT(*) total
            FROM proveedores
        ")->fetch();

        // Ventas Hoy
        $ventasHoy = $this->db->query("
            SELECT IFNULL(SUM(total),0) total
            FROM ventas
            WHERE DATE(fecha_venta)=CURDATE()
        ")->fetch();

        // Compras Hoy
        $comprasHoy = $this->db->query("
            SELECT IFNULL(SUM(total),0) total
            FROM compras
            WHERE DATE(fecha_compra)=CURDATE()
        ")->fetch();

        // Stock Bajo
        $stockBajo = $this->db->query("
            SELECT COUNT(*) total
            FROM productos
            WHERE stock_actual <= stock_minimo
        ")->fetch();

        include __DIR__ . '/../Views/dashboard/index.php';
    }
}