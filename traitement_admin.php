<?php
require_once "db.php";
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
// ================= STATS =================
$users_count = $pdo->query("SELECT COUNT(*) FROM user")->fetchColumn();
$tasks_count = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$completed_tasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE statut='termine'")->fetchColumn();
$pending_tasks = $pdo->query("SELECT COUNT(*) FROM tasks WHERE statut='en_cours'")->fetchColumn();

// ================= AJOUT USER =================
if (isset($_POST['add_user'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $stmt = $pdo->prepare("INSERT INTO user(nom,email,password,role) VALUES(?,?,?,?)");
    $stmt->execute([$nom, $email, $password, $role]);
}
// ================= MODIF USER =================
if (isset($_POST['update_user'])) {
    $id = $_POST['user_id'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $stmt = $pdo->prepare("UPDATE user SET nom=?, email=?, role=? WHERE id=?");
    $stmt->execute([$nom, $email, $role, $id]);
}
// ================= STATUT TACHE =================
if (isset($_POST['change_statut'])) {
    $stmt = $pdo->prepare("UPDATE tasks SET statut=? WHERE id=?");
    $stmt->execute([$_POST['statut'], $_POST['task_id']]);
}
// ================= FILTRE =================
$filter_user = $_GET['user_id'] ?? '';

$users = $pdo->query("SELECT * FROM user ORDER BY id DESC")->fetchAll();

if ($filter_user) {
    $stmt = $pdo->prepare("SELECT t.*, u.nom as user_nom FROM tasks t 
        LEFT JOIN user u ON u.id=t.user_id WHERE t.user_id=? ORDER BY t.id DESC");
    $stmt->execute([$filter_user]);
    $tasks = $stmt->fetchAll();
} else {
    $tasks = $pdo->query("SELECT t.*, u.nom as user_nom FROM tasks t 
        LEFT JOIN user u ON u.id=t.user_id ORDER BY t.id DESC")->fetchAll();
}

?>