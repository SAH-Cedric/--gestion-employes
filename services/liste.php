<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}
require  __DIR__.'/../config/database.php';
//Affichage des données dans la base de données
$req = $db->query("SELECT * FROM  services ");
$services = $req->fetchAll(PDO::FETCH_ASSOC);


$keywords = $_GET['keywords'] ?? '';
$search = $_GET['search'] ?? '';
if(!empty($search) && !empty(trim($keywords))){
    $search_sql = "%". $keywords . "%";
    $req = $db->prepare("SELECT *  FROM  services WHERE service_name LIKE ?  ORDER BY  service_name");
    $req->execute([$search_sql]);
    $services = $req->fetchAll(PDO:: FETCH_ASSOC);
}
?>
<?php include __DIR__. '/../includes/header.php'; ?>

<div class="d-flex justify-content-between  align-items-center mb-4" style="margin-top: 90px; gap: 20rem; ">
    <a href="ajouter.php" class="btn btn-primary row g-3" >Ajouter un service</a>
    <form method="GET" action="" class="flex-grow-1 d-flex" >
        <input type="search" name="keywords"  class="form-control w-50 me-4" placeholder="Rechercher un service" value="<?= htmlspecialchars($keywords)?>">
        <input type="submit" name="search" class="btn btn-primary flex-shrink-0" value="Rechercher">
    </form>


</div>
<table class="table  table-striped">
    <thead>
        <tr>
            <th scope="col">Nom du service</th>
            <th scope="col">Description</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($services as $service):      ?>
            <tr>
                <td><?= htmlspecialchars($service['service_name']) ?></td>
                <td><?= htmlspecialchars($service['description']) ?></td>
                <td>
                <a href="modifier.php?id_service=<?= $service['id_service'] ?>" class="btn btn-sm btn-warning">Modifier</a>
                <a href="" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmSuppr<?= $service['id_service'] ?>">Supprimer</a>
                </td>
                
            </tr>
            <div class="modal fade" id="confirmSuppr<?= $service['id_service'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmer la suppresion</h5>
                            <button type="button" class="btn-close" data-bs-dsimiss = "modal"></button>
                        </div>
                        <div class="modal-body">
                            Voulez-vous vraiment supprimer
                            <strong><?= htmlspecialchars($service['service_name']) ?>
                             ?
                            </strong>
                        </div>  
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss = "modal">Annuler</button>
                            <?php if ($_SESSION['role'] === 'responsable_rh'): ?>
                                <a href="supprimer.php?id_service=<?= $service['id_service'] ?>" class="btn btn-danger">Confirmer la suppresion</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include __DIR__ .'/../includes/footer.php'; ?>

