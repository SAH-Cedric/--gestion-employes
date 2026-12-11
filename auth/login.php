
<?php 
session_start();
require_once'../config/database.php';
$error = "";
if(isset($_POST['btn'])){
    $email_user = trim($_POST['email_user']);
    $pword = $_POST['pword'];
    $user = $db->prepare("SELECT id_user,name_user ,email_user, pword, `role` FROM  utilisateurs where email_user = ?");
    $user->execute([$email_user]);
    $user= $user->fetch(PDO:: FETCH_ASSOC);

    if($user && password_verify($pword, $user['pword'])){
        $_SESSION['user_id']= $user['id_user'];
        $_SESSION['name_user'] = $user['name_user'];
        $_SESSION['email_user'] = $user['email_user'];
        $_SESSION['role']= $user['role'];
        header("Location: ../dashboard.php");
        exit;
    }
    else{
        $error = "Email ou Mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <title> Connexion -Gestion Employes</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family : 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow : hidden;
        }
        .split-container{
            height: 100vh;
            width:100%;
            display: flex;
        }
        .left-panel{
            width: 50%;
            height: 100%;
            background: linear-gradient(135deg, #4E3423 0%, #6b3e26 100% );
            color : #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem;

        }
        .right-panel{
            width: 50%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9FA;
        }
        .login-form{
            width: 100%;
            max-width : 400px;
            background: #ffff;
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0, 0.1);
        }
        .btn-primary{
            background-color: #6b3e26 ;
            border-color : #4E3423;
            width: 100%;
            padding : 12px;
        }
        .btn-primary:hover{
            background-color: #4E3423;
            border-color: #6b3e26;
        }
        .form-control{
            padding: 12px;
        }
        .form-control: focus{
            border-color: #6b3e26;
            box-shadow: 0 0 0 0.2rem rgba(107, 62, 38, 0.25);
        }
        @media (max-width: 768 px){
            .split-container{flex-direction: column;}
            .left-panel, .right-panel{width: 100%; height: 50vh; }
        }
    </style>
    
</head>
<body>
<div class=" split-container">

        <div class="left-panel">
            <div>
                    <i class="bi bi-bulding-fill"> </i>
                    <h1 class="display-5 fw-bold">GLOBALBOX SARL</h1>
                    <h3 class="fw-light mt-2">Ressources Human </h2>
                    <p class="mt-4 opacity-75 fs-5">La solution complète pour la gestion de votre personnel</p>
            </div>
        </div>
            

        <div class=" right-panel">
            <div class="login-form">
                <h2 class=" mb-2 text-center fw-bold">Bienvenue</h2>
                <p class="text-muted text-center mb-4">Connectez-vous à votre</p>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Adresse Email</label>
                        <div class="input-group">
                            <input type="email" name= "email_user" class="form-control form-control-lg" placeholder="joel@gmail.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Mot de passe</label>
                        <div class="input-group">
                            <input type="password" name = "pword" class="form-control form-control-lg" placeholder="Mot de passe" required/><br>
                        </div>
                    </div>
                    <div class=" d-grid">
                        <div class="input-group">
                            <input type="submit" name = "btn" class="btn btn-primary btn-lg fw-semibold" value= "Se connecter">
                        </div>
                    </div>
                </form>
                <p class="text-center text-muted mt-4 small">© 2026 GBOBALBOX SARL - Tous droits réservés</p>
            </div>
        </div>



    </div>
        
</div>
<script src="/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>