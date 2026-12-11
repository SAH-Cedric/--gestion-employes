<?php 
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: auth/login.php");
    exit;
}
include '../config/database.php';

$erreurs = [];

if(isset($_POST['btn'])){
    $name_employe = trim($_POST['name_employe']);
    $first_name = trim($_POST['first_name']);
    $sexe = trim($_POST['sexe']);
    $date_naissance = trim($_POST['date_naissance']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $service_id = trim($_POST['service_id']);
    $fonction = trim($_POST['fonction']);
    $salary= $_POST['salary'];
    $date_embauche =$_POST['date_embauche'];

    //validation des infos
    if(empty($name_employe) || empty($first_name) || empty($date_naissance) ){
        $erreurs[] = "Veuillez remplir le champ";
    }
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $erreurs[] = "L'email nest pas valide ";
    }
    if(!is_numeric($salary) || $salary <= 0){
        $erreurs[] = "Le salaire n'est pas valide" ;
    }
    if(empty($erreurs)){   
        $nomPhoto = null;
            if(!empty($_FILES['picture']['name'])){
                $nomPhoto = uniqid(). '-' . basename($_FILES['picture']['name']);
                move_uploaded_file($_FILES['picture']['tmp_name'], '../assets/images/'. $nomPhoto);
            }
        
    //Insertion des données dans la base de données
        $req = $db->prepare("INSERT INTO employes(name_employe, first_name, sexe, date_naissance, phone, email, service_id, fonction,  salary, date_embauche, picture)  
        VALUES (?, ?, ?, ? ,?, ?, ?, ?, ?, ?, ? )");
        $req->execute([ 
            $name_employe, $first_name, $sexe, $date_naissance, $phone, $email, $service_id, $fonction, $salary, $date_embauche, $nomPhoto]);
        header("Location: liste.php");
        exit;

    }
    

}
$service = $db->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);

?>
<?php include __DIR__. '/../includes/header.php'; ?>
<h2> Ajout Employé</h2><br><br><br>
<?php if(!empty($erreurs)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach($erreurs as $erreur): ?>
                <li><?= htmlspecialchars($erreur) ?></li>
            <?php endforeach ; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="" style= "margin-left: 150px;" enctype="multipart/form-data" method="POST">
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="name_employe" class="form-label"><strong>Nom de l'employé :</strong> </label>
            <input class="form-control control" type="text" name="name_employe" value= "<?=htmlspecialchars($_POST['name_employe']  ?? '' )?>">
        </div >
        <div class="col-md-6">
            <label for="first_name" class="form-label"><strong>Prenom de l'employé : </strong></label>
            <input class="form-control control" type="text" name="first_name" value= "<?=htmlspecialchars($_POST['first_name']  ?? '' )?>" >
        </div>

    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="sexe" class="form-label"><strong>Sexe : </strong></label>
            <input class="form-control control" type="text" name="sexe" value= "<?=htmlspecialchars($_POST['sexe']  ?? '' )?>" >
        </div>
        <div class="col-md-6">
            <label for="" class="form-label"><strong>Date de naissance : </strong></label>
            <input class="form-control control" type="date" name="date_naissance" value= "<?=htmlspecialchars($_POST['date_naissance']  ?? '' )?>" >
        </div>

    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="" class="form-label"><strong>Courriel : </strong></label>
            <input class="form-control control" type="email"  name="email" value= "<?=htmlspecialchars($_POST['email']  ?? '' )?>">
        </div>
        <div class="col-md-6">
            <label for="" class="form-label"><strong> Telephone: </strong></label>
            <input type="tel"  class="form-control control" name="phone"  value= "<?=htmlspecialchars($_POST['phone'] ?? '')?>">
        </div>
    </div>
    
    
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="fonction"><strong>Fonction: </strong></label>
            <input type="text" class="form-control control" name="fonction" value= "<?=htmlspecialchars($_POST['fonction']  ?? '' )?>">
        </div>
        <div class="col-md-6">
            <label for="" class="form-label"><strong>Selectionnez le service : </strong></label>
            <select class="form-control control" name="service_id" id="service">
                <option value="06" selected>Informatiques</option>
                <option value="02">Ressources Humaines</option>
                <option value="03">Comptabilité</option>
                <option value="04">Marketing</option>
                <option value="05">Direction Générale</option>
                
            
            </select>
                
        </div>
        
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="salary"><strong>Salaire : </strong></label>
            <input type="text" class="form-control control" name="salary" value= "<?=htmlspecialchars($_POST['salary']  ?? '' )?>">
        </div>
        <div class="col-md-6">
            <label for="date_embauche" class="form-label"><strong>Date d'embauche : </strong></label>
            <input type="date" class="form-control control" name="date_embauche" value= "<?=htmlspecialchars($_POST['date_embauche'] ?? '' )?>">
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="picture" class="form-label"><strong>Envoyez votre photo: </strong></label>
            <input type="file" class="form-control control" name= "picture" >
        </div>
    </div>
    <input type="submit" class="btn btn-primary" name="btn" value="Ajouter">
</form>