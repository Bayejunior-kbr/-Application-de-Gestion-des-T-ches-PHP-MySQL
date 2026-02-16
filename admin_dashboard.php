<?php
require_once "traitement_admin.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - TaskFlow Pro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #7209b7;
            --success: #4cc9f0;
            --warning: #f72585;
            --dark: #2b2d42;
            --light: #f8f9fa;
            --gray: #8d99ae;
            --border: #e2e8f0;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f6f9fc 0%, #edf2f7 100%);
            min-height: 100vh;
            color: var(--dark);
        }
        
        /* Navigation animée */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: scale(1.02);
        }
        
        /* Carte avec animation d'entrée */
        .card {
            border: none;
            border-radius: 16px;
            background: white;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .card:nth-child(4) { animation-delay: 0.4s; }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }
        
        .stat-card {
            height: 100%;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        }
        
        .stat-card.bg-primary::before { background: linear-gradient(90deg, #4361ee 0%, #4895ef 100%); }
        .stat-card.bg-success::before { background: linear-gradient(90deg, #4cc9f0 0%, #3a86ff 100%); }
        .stat-card.bg-warning::before { background: linear-gradient(90deg, #f72585 0%, #ff6b6b 100%); }
        .stat-card.bg-dark::before { background: linear-gradient(90deg, #2b2d42 0%, #4a4e69 100%); }
        
        .stat-card .card-body {
            padding: 1.5rem;
            position: relative;
            z-index: 1;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            background: rgba(255, 255, 255, 0.2);
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        /* Formulaires élégants */
        .form-control, .form-select {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15);
            transform: translateY(-2px);
        }
        
        /* Boutons avec animations */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: 0.5s;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        /* Table avec animation des lignes */
        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }
        
        .table {
            margin-bottom: 0;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .table thead th {
            background: linear-gradient(90deg, var(--dark) 0%, #3a3d5c 100%);
            color: white;
            border: none;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            animation: fadeInRow 0.5s ease forwards;
            opacity: 0;
            transform: translateX(-10px);
        }
        
        @keyframes fadeInRow {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        .table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        .table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        .table tbody tr:nth-child(4) { animation-delay: 0.4s; }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.05) 0%, rgba(72, 149, 239, 0.05) 100%);
            transform: scale(1.005);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        
        /* Badges animés */
        .badge {
            padding: 0.5em 1.2em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85em;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .badge.user {
            background: linear-gradient(135deg, #4cc9f0 0%, #3a86ff 100%) !important;
        }
        
        .badge.admin {
            background: linear-gradient(135deg, #f72585 0%, #ff6b6b 100%) !important;
        }
        
        .badge:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        /* Boutons d'action */
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-action::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            transform: scale(0);
            border-radius: 50%;
            transition: 0.3s;
        }
        
        .btn-action:hover::after {
            transform: scale(2);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #4cc9f0 0%, #3a86ff 100%);
            border: none;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ff9e00 0%, #ffcc00 100%);
            border: none;
        }
        
        .btn-action:hover {
            transform: translateY(-3px) rotate(5deg);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        
        /* Info utilisateur */
        .user-info {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1) 0%, rgba(114, 9, 183, 0.1) 100%);
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-weight: 600;
            color: var(--primary);
            border: 2px solid rgba(67, 97, 238, 0.2);
            transition: all 0.3s ease;
        }
        
        .user-info:hover {
            transform: translateY(-2px);
            border-color: var(--primary);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.2);
        }
        
        /* Section de filtre */
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        /* En-tête de section */
        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 3px solid var(--border);
        }
        
        .section-header h4 {
            margin: 0;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }
        
        .section-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 1rem;
            font-size: 1.2rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stat-card .card-body {
                padding: 1rem;
            }
            
            .table thead th, .table td {
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg px-4">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="bi bi-shield-check me-2"></i>Admin Dashboard
            </span>
            <div class="d-flex align-items-center gap-3">
                <div class="user-info">
                    <i class="bi bi-person-badge me-2"></i>
                    <?php echo htmlspecialchars($_SESSION['nom'] ?? 'Admin'); ?>
                </div>
                <a href="logout.php" class="btn btn-outline-primary btn-sm px-3" 
                   style="border-radius: 20px;">
                    <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="section-header mb-4">
            <div class="section-icon">
                <i class="bi bi-speedometer2"></i>
            </div>
            <h4>Tableau de bord administrateur</h4>
        </div>

        <!-- ================= STATS ================= -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card bg-primary text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h6 class="mb-2">Utilisateurs</h6>
                        <h3><?php echo $users_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-success text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="bi bi-check-all"></i>
                        </div>
                        <h6 class="mb-2">Tâches totales</h6>
                        <h3><?php echo $tasks_count; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-warning">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h6 class="mb-2">En cours</h6>
                        <h3><?php echo $pending_tasks; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-dark text-white">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="bi bi-flag"></i>
                        </div>
                        <h6 class="mb-2">Terminées</h6>
                        <h3><?php echo $completed_tasks; ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= AJOUT USER ================= -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus me-2"></i>
                    Créer un nouvel utilisateur
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person me-1"></i>Nom
                        </label>
                        <input name="nom" class="form-control" placeholder="Nom complet" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i>Email
                        </label>
                        <input name="email" type="email" class="form-control" placeholder="email@exemple.com" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-key me-1"></i>Mot de passe
                        </label>
                        <input name="password" type="password" class="form-control" placeholder="●●●●●●●●" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-shield me-1"></i>Rôle
                        </label>
                        <select name="role" class="form-select">
                            <option value="user">Utilisateur</option>
                            <option value="admin">Administrateur</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button name="add_user" class="btn btn-primary w-100">
                            <i class="bi bi-check-lg me-1"></i>Créer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= USERS ================= -->
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-people-fill me-2"></i>
                    Gestion des utilisateurs
                </h5>
                <span class="badge bg-primary"><?php echo count($users); ?> utilisateurs</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="bi bi-person me-2"></i>Nom</th>
                                <th><i class="bi bi-envelope me-2"></i>Email</th>
                                <th><i class="bi bi-shield me-2"></i>Rôle</th>
                                <th class="text-center"><i class="bi bi-gear me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <form method="POST">
                                        <td>
                                            <input type="text" name="nom" class="form-control form-control-sm"
                                                value="<?php echo htmlspecialchars($u['nom']); ?>" >
                                        </td>
                                        <td>
                                            <input type="email" name="email" class="form-control form-control-sm"
                                                value="<?php echo htmlspecialchars($u['email']); ?>">
                                        </td>
                                        <td>
                                            <select name="role" class="form-select form-select-sm">
                                                <option value="user" <?php echo $u['role'] == 'user' ? 'selected' : ''; ?>>
                                                    Utilisateur
                                                </option>
                                                <option value="admin" <?php echo $u['role'] == 'admin' ? 'selected' : ''; ?>>
                                                    Administrateur
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <button name="update_user" class="btn btn-action btn-warning" 
                                                    onclick="return confirm('Confirmer la modification ?')">
                                                <i class="bi bi-save"></i>
                                            </button>
                                        </td>
                                    </form>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TASKS ================= -->
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-task me-2"></i>
                    Gestion des tâches
                </h5>
            </div>
            <div class="card-body">
                <!-- Filtre -->
                <div class="filter-section mb-4">
                    <form method="GET" class="row g-3 align-items-center">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-funnel me-1"></i>Filtrer par utilisateur
                            </label>
                            <select name="user_id" class="form-select">
                                <option value="">Tous les utilisateurs</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo $u['id']; ?>" 
                                            <?php echo $filter_user == $u['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($u['nom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-funnel me-1"></i>Filtrer
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Table des tâches -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="bi bi-card-heading me-2"></i>Titre</th>
                                <th><i class="bi bi-person me-2"></i>Utilisateur</th>
                                <th><i class="bi bi-flag me-2"></i>Statut</th>
                                <th class="text-center"><i class="bi bi-lightning-charge me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $t): ?>
                                <tr>
                                    <td class="fw-semibold"><?php echo htmlspecialchars($t['titre']); ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <i class="bi bi-person me-1"></i>
                                            <?=  htmlspecialchars($t['user_nom'] ?? 'Non assigné'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $t['statut'] == 'termine' ? 'user' : 'admin'; ?>">
                                            <?= $t['statut'] == 'termine' ? '✅ Terminé' : '⏳ En cours'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-flex gap-2 align-items-center">
                                            <input type="hidden" name="task_id" value="<?= $t['id']; ?>">
                                            <select name="statut" class="form-select form-select-sm w-auto">
                                                <option value="en_cours" <?= $t['statut'] == 'en_cours' ? 'selected' : ''; ?>>
                                                    En cours
                                                </option>
                                                <option value="termine" <?= $t['statut'] == 'termine' ? 'selected' : ''; ?>>
                                                    Terminé
                                                </option>
                                            </select>
                                            <button name="change_statut" class="btn btn-action btn-success">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Animation des lignes du tableau
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
        });
        
        // Effet de survol pour les cartes de stats
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.stat-icon');
                icon.style.transform = 'scale(1.1) rotate(5deg)';
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.stat-icon');
                icon.style.transform = 'scale(1) rotate(0)';
            });
        });
    </script>
</body>

</html>