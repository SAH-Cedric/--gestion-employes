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
if(isset($_GET['id_employes'])){
    $id_employes = $_GET['id_employes'];

    $req = $db->prepare("DELETE  FROM employes WHERE id_employes = ? ");
    $req->execute([$id_employes]);

    header("Location: liste.php");
    exit;


}
?>