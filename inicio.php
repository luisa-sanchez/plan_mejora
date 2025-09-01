<?php
session_start();
require_once("db/connection.php");
$db = new database;
$con = $db->conectar();
$telefono = $_SESSION['telefono'];
$sql = $con->prepare("SELECT * FROM usuario WHERE telefono = :telefono");
$sql->bindParam(':telefono', $telefono);
$sql->execute();
$fila = $sql->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista usuario </title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/stilo.css">
</head>
<body class="bg-light">

<section class="bg-primary text-white text-center py-5 shadow">
    <div class="container">
        <h1 class="display-4 fw-bold">TRANSFERENCIA</h1>
        <p class="lead">haz tus trasferencias con confianza</p>
        <h2 class="display-6">Bienvenido <?php echo $fila ['nombres']; ?>, tu saldo es de $<?php  echo number_format( $fila ['saldo']) ?></h2>
        <a href="../../controller/cerrar_sesion.php" class="cerrar-sesion">Cerrar sesión</a>
    </div>
</section>
<div class="container my-5">
    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <a href="consulta.php" class="btn btn-success w-100 py-4 card-btn">
                <i class="bi bi-box-seam"></i> actualizar datos
            </a>
        </div>
        <div class="col-md-4">
            <a href="transferencia.php" class="btn btn-warning w-100 py-4 card-btn">
                <i class="bi bi-cart4"></i> Realizar transferencia
            </a>    