<?php
include('db_connection.php');
session_start();

if ($_SESSION['role'] != 'admin') {
    header('Location: index.php');
    exit;
}

$form_id = $_POST['form_id'];
$action = $_POST['action'];
$status = ($action == 'accept') ? 'accepted' : 'rejected';

$stmt = $conn->prepare("UPDATE marriage_forms SET status = ? WHERE id = ?");
$stmt->execute([$status, $form_id]);

header('Location: admin_dashboard.php');
?>
