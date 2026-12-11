<?php 
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}
require '../config/database.php';

$id_employes = $_GET['id_employes'];

//Recuperer les infos actuelles
 $req = $db->prepare("SELECT * FROM employes WHERE id_employes = ?");
 $req->execute([$id_employes]);
 $employe= $req->fetch(PDO::FETCH_ASSOC);
// Mettre à jour
//var_dump($_GET, $_POST);
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id_employes = $_POST['id_employes'];
    $name_employe = $_POST['name_employe'];
    $first_name = $_POST['first_name'];
    $sexe = $_POST['sexe'];
    $date_naissance = $_POST['date_naissance'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $salary = $_POST['salary'];
    $fonction = $_POST['fonction'];
    $service_id = $_POST['service_id']; 
    $req = $db->prepare("UPDATE employes SET name_employe = ?, first_name = ?, sexe = ?, date_naissance = ?, phone = ?, email = ?, salary = ?, service_id = ?, fonction = ? WHERE id_employes = ?");
    $req->execute([$name_employe, $first_name, $sexe, $date_naissance, $phone, $email, $salary, $service_id, $fonction, $id_employes]);

    header("Location: liste.php");
    exit;
}
$services = $db->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include __DIR__. '/../includes/header.php'; ?>
<h2> Infos Employé</h2>

<form class="form" action="" enctype="multipart/form-data" method="POST">
    <input type="hidden" name="id_employes" value="<?= htmlspecialchars($id_employes) ?>">
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="name_employe" class="form-label"><strong>Nom de l'employé :</strong> </label>
            <input class="form-control control" type="text" name="name_employe" value= "<?=htmlspecialchars($employe['name_employe'])?>">
        </div >
        <div class="col-md-6">
            <label for="first_name" class="form-label"><strong>Prenom de l'employé : </strong></label>
            <input class="form-control control" type="text" name="first_name" value= "<?=htmlspecialchars($employe['first_name'])?>" >
        </div>

    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="sexe" class="form-label"><strong>Sexe : </strong></label>
            <input class="form-control control" type="text" name="sexe" value= "<?=htmlspecialchars($employe['sexe'])?>" >
        </div>
        <div class="col-md-6">
            <label for="" class="form-label"><strong>Date de naissance : </strong></label>
            <input class="form-control control" type="date" name="date_naissance" value= "<?=htmlspecialchars($employe['date_naissance'])?>" >
        </div>

    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="" class="form-label"><strong>Courriel : </strong></label>
            <input class="form-control control" type="email"  name="email" value= "<?=htmlspecialchars($employe['email'])?>">
        </div>
        <div class="col-md-6">
            <label for="" class="form-label"><strong> Telephone: </strong></label>
            <input type="tel"  class="form-control control" name="phone"  value= "<?=htmlspecialchars($employe['phone'])?>">
        </div>

    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="fonction"><strong>Fonction: </strong></label>
            <input type="text" class="form-control control" name="fonction" value= "<?=htmlspecialchars($employe['fonction'])?>">
        </div>
        <div class="col-md-6">
            <label for="" class="form-label"><strong>Selectionnez le service : </strong></label>
            <select class="form-control control" name="service_id" id="service_id">
                 <?php  foreach ($services as $service): ?>
                    <option value="<?= $service['id_service'] ?>" 
                        <?= $service['id_service'] == $employe['service_id']? 'selected' : '' ?>>
                        <?= htmlspecialchars($service['service_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

    </div>
    <div class="row mb-3">
        
        <div class="col-md-6">
            <label for="salary"><strong>Salaire : </strong></label>
            <input type="text" class="form-control control" name="salary" value= "<?=htmlspecialchars($employe['salary'])?>">
        </div>
        <div class="col-md-6">
            <label for="date_embauche" class="form-label"><strong>Date d'embauche : </strong></label>
            <input type="date" class="form-control control" name="date_embauche" value= "<?=htmlspecialchars($employe['date_embauche'])?>">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label for="picture" class="form-label"><strong>Envoyez votre photo: </strong></label>
            <input type="file" class="form-control control" name= "picture" >
        </div>

    </div>

    <input type="submit"  class="btn btn-primary" name="btn" value="Enregistrer">
</form>
