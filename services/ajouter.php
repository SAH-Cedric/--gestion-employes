<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}
if($_SESSION['role'] !== 'responsable_rh'){
    header("Location: liste.php");
    exit;
}

require '../config/database.php';
if(isset($_POST['btn'])){
    $req= $db->prepare('INSERT INTO services(service_name, description) VALUE(?, ?)');
    $req->execute([
        $_POST['service_name'],
        $_POST['description']
    ]);
    header("Location: liste.php");
    exit;

}
include __DIR__. '/../includes/header.php'; ?>

<h2> Ajout Services</h2>
<form action="" method="POST">
    <input class="form-control control" type="text" name="service_name" placeholder="Nom"><br>

    <textarea class="form-control control" name="description" id="description">Description: </textarea><br><br>
    <input class="btn btn-primary" type="submit" name="btn" value="Ajouter">
</form>