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

$id_service = $_GET['id_service'];
//Afficher les valeurs actuelles
$req = $db->prepare("SELECT * FROM services WHERE id_service = ?");
$req->execute([$id_service]);
$services = $req->fetch(PDO:: FETCH_ASSOC);

//Mettre à jour
if(isset($_POST['btn'])){
    $service_name = $_POST['service_name'];
    $description = $_POST['description'];
    $req = $db->prepare("UPDATE  services SET service_name = ?, description = ?  where id_service = ?");
    $req->execute([$service_name, $description, $id_service]);

    header("Location:  liste.php");
    exit;
}
?>
<?php include '../includes/header.php'; ?><br><br><br><br>
<h2> Infos Services</h2><br><br>
<form action="" class="form" method="POST">
    <input class="form-control control" type="text" name="service_name" value="<?= htmlspecialchars($services['service_name']) ?>" placeholder="Nom"><br>

    <textarea name="description" class="form-control control" id="description">Description: <?= htmlspecialchars($services['description']) ?> </textarea><br><br><br>
    <input type="submit" class="btn btn-primary" name="btn" value="Enregistrer">
</form>