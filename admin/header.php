<?php
    session_start();
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../../index.php");
        exit;
    }
    // Connexion PDO
    $pdo = new PDO("mysql:host=localhost;dbname=ecole;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Administration</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar {
    height: 100vh;
    background-color: #343a40;
    color: white;
    position: fixed;
    padding-top: 20px;
    width: 250px;
}
.sidebar a {
    display: block;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
}
.sidebar a:hover, .sidebar a.active {
    background-color: #0d6efd;
    font-weight: bold;
}
.content {
    margin-left: 250px;
    padding: 20px;
}


.submenu a {
    display: block;
    padding: 10px 30px;
    text-decoration: none;
    color: #007bff;
    cursor: pointer;
}
.submenu a.btn:hover {
    transform: translateX(5px);
    box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
}
.submenu a:hover {
    text-decoration: underline;
}


table {
     width: 100%; border-collapse: collapse; margin-top: 20px;
}
th, td {
    border: 1px solid #ddd; padding: 8px; text-align: left;
}
th {
    background-color: #343a40; color: white;
}


#resultSearch div {
    padding: 5px;
    cursor: pointer;
}
#resultSearch div:hover {
    background-color: #f0f0f0;
}
</style>
</head>
<body>
