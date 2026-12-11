<?php 
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}
require 'config/database.php';
//Total employés
$nbrEmployes = $db->query("SELECT COUNT(*) FROM employes")->fetchColumn();
// Employés Actif

$nbrActif = $db->query("SELECT COUNT(*) FROM employes WHERE statut= 'actif' ")->fetchColumn();
if($_SESSION['role'] == 'responsable_rh'){
    //Nombres de services
    $nbrServices = $db->query("SELECT COUNT(*) FROM services")->fetchColumn();
    //Employés du mois
    $nbrRecruitMonth = $db->query("SELECT COUNT(*) FROM employes WHERE YEAR(date_embauche) = YEAR(CURRENT_DATE())AND MONTH(date_embauche) = MONTH(CURRENT_DATE())")->fetchColumn();
}
//Employes par services
$employeServices = $db->query("SELECT service_name, COUNT(employes.id_employes)  as total 
FROM services, employes WHERE services.id_service = employes.service_id 
GROUP BY services.id_service, service_name ")->fetchAll(PDO::FETCH_ASSOC);
$labels = array_column($employeServices, 'service_name');
$valeurs = array_column($employeServices, 'total');
//if($_SESSION['role'] == 'responsable_rh'){
//Salaire moyen par service
    $salaireServices = $db->query("SELECT service_name, AVG(salary) as moyenne 
    FROM services, employes WHERE services.id_service = employes.service_id 
    GROUP BY services.id_service, service_name")->fetchAll(PDO::FETCH_ASSOC);
    $labelsSalaire = array_column($salaireServices, 'service_name');
    $valeursSalaire = array_column($salaireServices, 'moyenne');
//}  
//Dernier employe
$dernierEmploye = $db->query("SELECT name_employe, first_name, date_embauche
FROM employes ORDER BY id_employes DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
?>
<?php 
include 'includes/header.php';
include 'includes/navbar.php'; 
?>

<div class= "container" style="margin: left 220px; padding-top 80px;">
    <h2 class="mt-1">Dashboard</h2>
    <div class="row my-4 mb-4">
        <div class="col-12 <?= $_SESSION['role'] == 'responsable_rh' ? 'col-md-6 col-xl-3' : 'col-md-6' ?>">
            <div class="card h-100 shadow rounded-4">
                <div class= "d-flex align-items-center justify-content-between">
                    <div>
                        <div class="card-body">
                            <p class="text-muted fw-semibold mb-1 small text-uppercase tracking-wider">Total employés</p>
                            <h3 class="fw-bold text-dark mb-0"><?= $nbrEmployes ?></h3>
                        </div>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style= "width:50px; height:50px;">
                            <i class="bi bi-people-fill fs-4"></i>
                    </div>

                </div>
                
            </div>
        </div>
        <?php if($_SESSION['role'] == 'responsable_rh'): ?>
            <div class="col">
                <div class="card h-100 shadow rounded-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="card-body">
                                <p class="text-muted fw-semibold mb-1 small text-uppercase tracking-wider">Nombre de services</p>
                                <h3 class="fw-bold text-dark mb-0"><?= $nbrServices ?></h3>
                            </div>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-purple rounded-3 p-3 d-flex align-items-center justify-content-center" style= "width:50px; height:50px; color: #6F42C1; background-color : rgba(111, 66, 193, 0.1;">
                                <i class="bi bi-briefcase-fill fs-4"></i>
                        </div>
                    </div>    
                </div>
            </div>

            <div class="col">
                <div class="card h-100 shadow rounded-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="card-body">
                                <p class="text-muted fw-semibold mb-1 small text-uppercase tracking-wider">Recruits du mois</p>
                                <h3 class="fw-bold text-dark mb-0"><?= $nbrRecruitMonth ?></h3> 
                            </div>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-success rounded-3 p-3 d-flex align-items-center justify-content-center" style= "width:50px; height:50px;">
                                <i class="bi bi-person-plus-fill fs-4"></i>
                        </div>

                    </div>
                    
                </div>

            </div>
        <?php endif; ?>


        <div class="col">
            <div class="card h-100 shadow rounded-4 ">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="card-body">
                            <p class="text-muted fw-semibold mb-1 small text-uppercase tracking-wider">Employés actifs</p>
                            <h3 class="fw-bold text-dark mb-0"><?= $nbrActif ?></h3>
                        </div>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style= "width:50px; height:50px;">
                            <i class="bi bi-person-check-fill fs-4"></i>
                    </div>

                </div>
                
            </div>
        </div>
    </div>
</div>
<div class="row g-4 my-2">

    <div class="col-12 <?= $_SESSION['role'] == 'responsable_rh' ? 'col-lg-7' : '' ?>">
        <div class="card border-O shadow rounded-4 bg-white h-100">
            <h5 class="fw-bold text-dark mb-4 ms-3 mt-3"> Répartition & Nombres d'employés par service</h5>
            <div class="relative" style="height: 300px;">
                <canvas id="employeesChart"></canvas>

            </div>
        </div>
    </div>


    <?php if($_SESSION['role'] === 'responsable_rh') : ?>
        <div class="col-12 col-lg-5">
            <div class="d-flex flex-column gap-4 h-100">
                <div class="card border-O shadow rounded-4 bg-white h-100">
                    <h5 class="fw-bold text-dark mb-4 ms-3 mt-3">Salaire moyen par service</h5>
                    <div class="relative" style="height: 300px;">
                        <canvas id="salaryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="card border-O shadow rounded-4 bg-white">
        <h5 class="fw-bold text-dark mb-2 ms-3 mt-3">Denier employé ajouté</h5>
        <div class="d-flex align-items-center gap-3 mt-2">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height:48px;">
                <i class="bi bi-person-fill-check fs-4"></i>
            </div>
            <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($dernierEmploye['name_employe']. ' '. $dernierEmploye['first_name'])?></h6>
            <small class="text-muted">Inscrit le <?= htmlspecialchars($dernierEmploye['date_embauche']) ?></small>
        </div>
    </div>

</div>
<script src="assets/js/chart.umd.min.js"></script>
<script>
    const employe_service = document.getElementById('employeesChart').getContext('2d');
    new Chart(employe_service, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels) ?>,

            datasets: [{
                label: "Nombre d'employés",

                data: <?= json_encode($valeurs) ?>,
                backgroundColor : 'rgba(13, 110, 253, 0.85)',
                borderRadius: 6,
                borderWidth:0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {display: false}
            },
            scales: {
                y: {beginAtZero: true, ticks: {stepSize: 1}}
            }
        }
    });

    const salaire_service = document.getElementById('salaryChart').getContext('2d');
    new Chart(salaire_service, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($labelsSalaire) ?>,
            datasets: [{
                label: "Salaire moyen",
                data: <?= json_encode($valeursSalaire) ?>,
                backgroundColor: [
                    'rgba(13, 110, 253, 0.85)',
                    'rgba(111, 66, 193, 0.85)',
                    'rgba(25, 135, 84, 0.85)',
                    'rgba(255, 193, 7, 0.85)',
                    'rgba(220, 53, 69, 0.85)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
<?php include 'includes/footer.php'?>;
