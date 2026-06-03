<?php
require_once __DIR__.'/../../config/database.php';
class User{
    private $db;
    public function __construct(){ $this->db=(new Database())->connect(); }
    public function findByUsername($username){
        $stmt=$this->db->prepare("SELECT * FROM usuarios WHERE usuario=? LIMIT 1");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
}
