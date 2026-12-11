
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top shadow-sm py-3" style="box-shadow: 0 1px 3px rgba(0,0,0, .05);">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold fs-4">GLOBAL-BOX</span>

        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="dropdown">
                <button class="btn btn-outline-secondary rounded-circle p-0 d-flex align-items-center justify-content-center"
                        type="button" data-bs-toggle="dropdown" style="width: 42px; height: 42px;">
                    <i class="bi bi-person-fill fs-5"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow p-3">
                    <li class="mb-2"><strong><?= htmlspecialchars($_SESSION['name_user'] ?? '') ?></strong></li>
                    <li class="mb-2"><small class="text-muted"><?= htmlspecialchars($_SESSION['email_user'] ?? '') ?></small></li>
                    <li class="mb-2"><span class="badge bg-primary"><?= htmlspecialchars($_SESSION['role'] ?? '') ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</nav>