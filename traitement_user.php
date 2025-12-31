<?php
require_once "db.php";
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user'){
    header('location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$sql="SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();


if(isset($_POST['action'])&& $_POST['action'] === 'ajouter'){
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];
    $sql = "INSERT INTO tasks (user_id, titre, description, statut) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $titre, $description, $statut]);
    
    header('location: user_dashboard.php');
    exit;
}
if(isset($_GET['supprimer'])){
    $id=$_GET['supprimer'];
    $sql="DELETE FROM tasks where id=?";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$id]);
    header('location:user_dashboard.php');
    exit;
}

$ligne=NULL;
if(isset($_GET['modifier'])){
    $id=$_GET['modifier'];
    $sql="SELECT * FROM tasks where id=?";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$id]);
    $ligne=$stmt->fetch();
}

if(isset($_POST['action'])&& $_POST['action'] === 'modifier'){
    $id=$_POST['id'];
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];
    $sql="UPDATE tasks set titre=?,description=?,statut=? where id= ? ";
    $stmt=$pdo->prepare($sql);
    $stmt->execute([$titre, $description, $statut,$id]);
    header("Location: user_dashboard.php");
    exit;
}



?>