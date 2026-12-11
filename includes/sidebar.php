<div class="sidebar bg-dark text-white p-3 d-flex flex-column"
     style="width: 200px; position: fixed; height: 100vh; left: 0; top: 0; overflow-y: auto;">

    <ul class="nav flex-column mt-5 py-3">
        <li class="nav-item mb-3"><a href="/dashboard.php" class="nav-link text-white fs-5 px-3 py-3">Dashboard</a></li>
        <li class="nav-item mb-3"><a href="/employes/liste.php" class="nav-link text-white fs-5 px-3 py-3">Employés</a></li>
        <?php if ($_SESSION['role'] === 'responsable_rh'): ?>
            <li class="nav-item mb-3"><a href="/services/liste.php" class="nav-link text-white fs-5 px-3 py-3">Services</a></li>
        <?php endif; ?>
    </ul>

    <div class="mt-auto border-top border-secondary pt-3">
        <a href="/auth/logout.php" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center">
            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
        </a>
    </div>

</div>