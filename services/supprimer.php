<?php 
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}
if($_SESSION['role'] !== 'responsable_rh'){
    header("Location: liste.php");
    exit;
}
require '../config/database.php';
if(isset($_GET['id_service'])){
    $id_service = $_GET['id_service'];
    
    $req= $db->prepare("DELETE  FROM services WHERE id_service = ?");
    $req->execute([$id_service]);

    header("Location: liste.php");
    exit;
}







?>