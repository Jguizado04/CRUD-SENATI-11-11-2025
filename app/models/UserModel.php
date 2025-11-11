<?php

require_once 'connection.php';

class UserModel {
    private $pdo;

    public function __construct() {
      $this->pdo = Conecction::conectar();
      
    }

    public function getALLUser(){
      $stmt = $this->pdo->query("SELECT * FROM User");
      return $stmit->fetchaAll();  
    }

}
?>