<?php
require_once __DIR__.'/../Models/User.php';
class AuthController{
    public function login(){
        session_start();
        $user=(new User())->findByUsername($_POST['usuario']);
        if($user && password_verify($_POST['password'],$user['password'])){
            $_SESSION['id']=$user['id'];
            $_SESSION['nombre']=$user['nombre'];
            header('Location: index.php?page=dashboard');
            exit;
        }
        header('Location: index.php');
    }
    public function logout(){
        session_start();
        session_destroy();
        header('Location: index.php');
    }
}
