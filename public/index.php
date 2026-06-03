<?php
require_once '../app/Controllers/AuthController.php';
require_once '../app/Controllers/DashboardController.php';
$page=$_GET['page']??'';
$action=$_GET['action']??'';
if($action==='login'){ (new AuthController())->login(); exit; }
if($action==='logout'){ (new AuthController())->logout(); exit; }
if($page==='dashboard'){ (new DashboardController())->index(); exit; }
require '../app/Views/auth/login.php';
if($page==='dashboard')
{
    require_once '../app/Controllers/DashboardController.php';

    (new DashboardController())->index();

    exit;
}