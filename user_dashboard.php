<?php
require_once "traitement_user.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Tâches - Gestionnaire professionnel</title>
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
        
        .card-header {
            background: linear-gradient(90deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            padding: 1.25rem 1.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .card-header:hover::before {
            left: 100%;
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
        
        .badge.bg-success {
            background: linear-gradient(135deg, var(--success) 0%, #3a86ff 100%) !important;
        }
        
        .badge.bg-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #ff6b6b 100%) !important;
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
            background: linear-gradient(135deg, var(--success) 0%, #3a86ff 100%);
            border: none;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--warning) 0%, #ff6b6b 100%);
            border: none;
        }
        
        .btn-action:hover {
            transform: translateY(-3px) rotate(5deg);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }
        
        /* Section vide animée */
        .empty-state {
            padding: 4rem 2rem;
            text-align: center;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }
        
        .empty-icon {
            font-size: 4rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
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
        
        /* Responsive */
        @media (max-width: 768px) {
            .card-header, .table th, .table td {
                padding: 1rem;
            }
            
            .btn-primary {
                padding: 0.6rem 1.5rem;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg px-4">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="bi bi-check-all me-2"></i>TaskFlow Pro
            </span>
            <div class="d-flex align-items-center gap-3">
                <div class="user-info">
                    <i class="bi bi-person-circle me-2"></i>
                    <?= htmlspecialchars($_SESSION['nom']) ?>
                </div>
                <a href="logout.php" class="btn btn-outline-primary btn-sm px-3" 
                   style="border-radius: 20px;">
                    <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Formulaire -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-<?= $ligne ? 'pencil' : 'plus-circle' ?> me-2"></i>
                    <?= $ligne ? 'Éditer la tâche' : 'Créer une nouvelle tâche' ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-4">
                    <input type="hidden" name="action" value="<?= $ligne ? 'modifier' : 'ajouter' ?>">
                    
                    <?php if ($ligne): ?>
                        <input type="hidden" name="id" value="<?= $ligne['id'] ?? '' ?>">
                    <?php endif; ?>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-card-heading me-1"></i>Titre
                        </label>
                        <input type="text" name="titre" class="form-control" required
                            value="<?= $ligne['titre'] ?? '' ?>" 
                            placeholder="Nom de la tâche"
                            style="padding-left: 2.5rem;">
                        <i class="bi bi-card-heading" style="position: absolute; left: 1rem; top: 2.5rem; color: var(--gray);"></i>
                    </div>
                    
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-text-paragraph me-1"></i>Description
                        </label>
                        <input type="text" name="description" class="form-control" required
                            value="<?= $ligne['description'] ?? '' ?>" 
                            placeholder="Détails de la tâche"
                            style="padding-left: 2.5rem;">
                        <i class="bi bi-text-paragraph" style="position: absolute; left: 1rem; top: 2.5rem; color: var(--gray);"></i>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-flag me-1"></i>Statut
                        </label>
                        <select name="statut" class="form-select" style="padding-left: 2.5rem;">
                            <option value="en_cours" <?= isset($ligne) && $ligne['statut'] == "en_cours" ? "selected" : "" ?>>
                                ⏳ En cours
                            </option>
                            <option value="termine" <?= isset($ligne) && $ligne['statut'] == "termine" ? "selected" : "" ?>>
                                ✅ Terminée
                            </option>
                        </select>
                        <i class="bi bi-flag" style="position: absolute; left: 1rem; top: 2.5rem; color: var(--gray);"></i>
                    </div>
                    
                    <div class="col-12 d-flex gap-3 mt-3">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-<?= $ligne ? 'check-lg' : 'plus-lg' ?> me-2"></i>
                            <?= $ligne ? 'Mettre à jour' : 'Créer la tâche' ?>
                        </button>
                        
                        <?php if ($ligne): ?>
                            <a href="user_dashboard.php" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-x-lg me-2"></i> Annuler
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des tâches -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-list-task me-2"></i>
                    Mes Tâches
                </h5>
                <span class="badge bg-dark">
                    <i class="bi bi-clipboard-data me-1"></i>
                    <?= count($tasks) ?> tâche<?= count($tasks) > 1 ? 's' : '' ?>
                </span>
            </div>
            <div class="card-body p-0">
                <?php if (count($tasks) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-card-heading me-2"></i>Titre</th>
                                    <th><i class="bi bi-text-paragraph me-2"></i>Description</th>
                                    <th><i class="bi bi-flag me-2"></i>Statut</th>
                                    <th class="text-center"><i class="bi bi-gear me-2"></i>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tasks as $index => $task): ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <i class="bi bi-<?= $task['statut'] == 'termine' ? 'check-circle' : 'circle' ?> me-2 text-<?= $task['statut'] == 'termine' ? 'success' : 'warning' ?>"></i>
                                            <?= htmlspecialchars($task['titre']) ?>
                                        </td>
                                        <td class="text-muted">
                                            <?= htmlspecialchars($task['description']) ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $task['statut'] == 'termine' ? 'success' : 'warning' ?>">
                                                <?= $task['statut'] == 'termine' ? '✅ Terminée' : '⏳ En cours' ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="user_dashboard.php?modifier=<?= $task['id'] ?>"
                                                    class="btn btn-action btn-success"
                                                    title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="traitement.php?supprimer=<?= $task['id'] ?>" 
                                                    class="btn btn-action btn-danger" 
                                                    onclick="return confirm('Supprimer définitivement cette tâche ?')"
                                                    title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <h4 class="fw-semibold mb-2">Aucune tâche pour le moment</h4>
                        <p class="text-muted mb-0">Commencez par créer votre première tâche !</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animation supplémentaire au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
        
        // Effet de confirmation pour les boutons
        document.querySelectorAll('.btn-action').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!this.classList.contains('btn-danger')) return;
                
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="bi bi-check-lg"></i>';
                this.classList.add('btn-success');
                this.classList.remove('btn-danger');
                
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                    this.classList.remove('btn-success');
                    this.classList.add('btn-danger');
                }, 1000);
            });
        });
    </script>
</body>

</html>