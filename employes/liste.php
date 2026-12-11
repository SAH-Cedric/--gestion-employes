<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}
require __DIR__. '/../config/database.php';
//Affichage des données dans la base de données
$req = $db->query("SELECT employes.*, service_name FROM employes, services WHERE employes.service_id = services.id_service ORDER BY  service_name");
$employes = $req->fetchAll(PDO::FETCH_ASSOC);

$keywords = $_GET['keywords'] ?? '';
$search = $_GET['search'] ?? '';
if(isset($search) && !empty(trim($keywords))){
    $search_sql = "%". $keywords . "%";
    $req = $db->prepare("SELECT employes.*, service_name FROM employes, services WHERE employes.service_id = services.id_service 
    AND (name_employe LIKE ? OR first_name LIKE ?) ORDER BY  service_name");
    $req->execute([$search_sql, $search_sql]);
    $employes = $req->fetchAll(PDO:: FETCH_ASSOC);
    
}
?>

<?php include __DIR__. '/../includes/header.php'; ?>
<div class="d-flex justify-content-between  align-items-center mb-4" style="margin-top: 90px; gap: 20rem; ">
    <a href="ajouter.php" class="btn btn-primary row g-3" >Ajouter un employé</a>
    <form method="GET" action="" class="flex-grow-1 d-flex" >
        <input type="search" name="keywords"  class="form-control w-50 me-4" placeholder="Rechercher par nom ou prénom.." value="<?= htmlspecialchars($keywords)?>">
        <input type="submit" name="search" class="btn btn-primary flex-shrink-0" value="Rechercher">
    </form>


</div>


<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th scope="col">Photo</th>
            <th scope="col">Nom</th>
            <th scope="col">Prenom</th>
            <th scope="col">Sexe</th>
            <th scope="col">Service</th>
            <th scope="col">Fonction</th>
            <th scope="col">Telephone</th>
            <th scope="col">Email</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($employes as $employe):      ?>
        <tr>
            <td class="text-center align-middle">
                <?php if($employe['picture']): ?>
                <img src="../assets/images/<?= htmlspecialchars($employe['picture'])?>" class="rounded-circle" style="width: 45px; height: 45px; object-fit : cover; ">
                <?php else: ?>
                    <span class="d-inline-flex align-items-center justify-content-center bg-secondary text-black rounded-circle" style="width: 45px; height: 45px;">
                        <?= strtoupper(substr($employe['name_employe'], 0, 1)) ?>
                    </span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($employe['name_employe'])?></td>
            <td><?= htmlspecialchars($employe['first_name']) ?></td>
            <td><?= htmlspecialchars($employe['sexe']) ?></td>
            <td><?= htmlspecialchars($employe['service_name']) ?></td>
            <td><?= htmlspecialchars($employe['fonction']) ?></td>
            <td><?= htmlspecialchars($employe['phone']) ?></td>
            <td><?= htmlspecialchars($employe['email']) ?></td>
            <td class="text-center">
                <a href="modifier.php?id_employes=<?= $employe['id_employes'] ?>" class="btn btn-sm btn-outline-warning">Modifier</a>
                <?php if ($_SESSION['role'] === 'responsable_rh'): ?>
                    <a href="supprimer.php" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmSuppr<?= $employe['id_employes'] ?>">
                        <i class="bi bi-trash"></i>Supprimer</a>
                <?php endif; ?>

            </td>
        </tr>

        <div class="modal fade" id="confirmSuppr<?= $employe['id_employes'] ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppresion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss = "modal"></button>
                    </div>
                    <div class="modal-body">
                        Voulez-vous vraiment supprimer
                        <strong><?= htmlspecialchars($employe['name_employe']. ' '. $employe['first_name']) ?></strong> ?
                    </div>  
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss = "modal">Annuler</button>
                        <a href="supprimer.php?id_employes=<?= $employe['id_employes'] ?>" class="btn btn-danger">
                        Confirmer la suppresion</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include __DIR__ .'/../includes/footer.php'; ?>