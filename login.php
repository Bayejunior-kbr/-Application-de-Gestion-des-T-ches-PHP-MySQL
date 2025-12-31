<?php
require_once "db.php";
session_start();

$error_message = "";

if (isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user WHERE email=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user){
        // Vérification du mot de passe
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] === 'admin'){
                header('location: admin_dashboard.php');
                exit;
            } else {
                header('location: user_dashboard.php');
                exit;
            }
        } else {
            $error_message = "Mot de passe incorrect";
        }
    } else {
        $error_message = "Email non trouvé";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - TaskFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
        
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .login-container {
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
        }
        .login-card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .card-header {
            background: linear-gradient(90deg, #4361ee 0%, #3a0ca3 100%);
            padding: 2rem 1.5rem;
            text-align: center;
            color: white;
            border-bottom: none;
        }
        .card-header h4 {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .card-header .subtitle {
            opacity: 0.9;
            font-size: 0.95rem;
        }
        .card-body {
            padding: 2rem;
            background-color: #ffffff;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 2px solid #eef2f7;
            transition: all 0.3s;
            font-size: 1rem;
        }
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }
        .btn-login {
            background: linear-gradient(90deg, #4361ee 0%, #3a0ca3 100%);
            border: none;
            border-radius: 10px;
            padding: 0.875rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            width: 100%;
            color: white;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #8d99ae;
            z-index: 10;
        }
        .input-icon .form-control {
            padding-left: 45px;
        }
        .alert-danger {
            border-radius: 10px;
            border: none;
            background-color: rgba(255, 107, 107, 0.1);
            color: #e63946;
            padding: 1rem;
            border-left: 4px solid #e63946;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .test-info {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1.5rem;
            border: 1px dashed #dee2e6;
            font-size: 0.875rem;
        }
        .brand-logo {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            width: 70px;
            height: 70px;
            line-height: 70px;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card card">
            <div class="card-header">
                <div class="brand-logo">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h4 class="mb-1">TaskFlow Pro</h4>
                <p class="subtitle mb-0">Gestion des tâches</p>
            </div>
            <div class="card-body">
                <?php if(!empty($error_message)): ?>
                    <div class="alert alert-danger mb-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= $error_message ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-4 input-icon">
                        <i class="bi bi-envelope"></i>
                        <label for="email" class="form-label fw-semibold">Adresse email</label>
                        <input type="email" class="form-control" id="email" name="email" required 
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                               placeholder="votre@email.com">
                    </div>
                    
                    <div class="mb-4 input-icon">
                        <i class="bi bi-lock"></i>
                        <label for="password" class="form-label fw-semibold">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required
                               placeholder="Votre mot de passe">
                    </div>
                    
                    <button type="submit" class="btn btn-login mb-3" name="login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Se connecter
                    </button>
                </form>
                
                <div class="test-info text-center">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Comptes de test :</strong><br>
                        Admin: admin@test.com / admin123<br>
                        Utilisateur: user@test.com / user123
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Petite animation pour les champs au focus
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>