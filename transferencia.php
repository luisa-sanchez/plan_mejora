<?php
require_once("db/connection.php");
session_start();
$con = (new Database())->conectar();


$sql = $con->prepare("SELECT cedula, telefono, nombres, apellidos, saldo 
                      FROM usuario 
                      WHERE cedula = :cedula");
$sql->bindParam(":cedula", $_SESSION['cedula'], PDO::PARAM_INT);
$sql->execute();
$usuario = $sql->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
}
$destinatarios = $con->query("SELECT cedula, nombres 
                              FROM usuario 
                              WHERE cedula != " . intval($_SESSION['cedula']))
                    ->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = floatval($_POST['monto']);
    $cedula_destinatario = intval($_POST['destinatario']);
    $fecha = $_POST['fecha'];

    // Obtener datos del destinatario
    $stmt = $con->prepare("SELECT cedula, saldo FROM usuario WHERE cedula = :cedula");
    $stmt->execute([':cedula' => $cedula_destinatario]);
    $destinatario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($monto <= 0) {
        $mensaje = "El monto debe ser mayor a 0";
        $alert = "alert-danger";
    } else
     ($monto > $usuario['saldo']) {
        
        $stmt = $con->prepare("INSERT INTO transferencias (cedula, monto, fecha, estado) 
                               VALUES (:cedula, :monto, :fecha, 'rechazada')");
        $stmt->execute([
            ':cedula' => $usuario['cedula'],
            ':monto' => $monto,
            ':fecha' => $fecha
        ]);
        $mensaje = "Saldo insuficiente para realizar la transferencia.";
        $alert = "alert-danger";
    } else {
       
        $con->beginTransaction();
        $stmt = $con->prepare("INSERT INTO transferencias (cedula, monto, fecha, estado) 
                               VALUES (:cedula, :monto, :fecha, 'exitosa')");
        $stmt->execute([
            ':cedula' => $usuario['cedula'],
            ':monto' => $monto,
            ':fecha' => $fecha
        ]);

        
        $stmt = $con->prepare("UPDATE usuario SET saldo = saldo - :monto WHERE cedula = :cedula");
        $stmt->execute([
            ':monto' => $monto,
            ':cedula' => $usuario['cedula']
        ]);

        $con->commit();

        $mensaje = "Transferencia realizada con éxito.";
        $alert = "alert-success";
    }
}
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Transferencia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <section class="bg-primary text-white text-center py-5 shadow">
        <div class="container">
            <h1 class="display-4 fw-bold">TRANSFERENCIA</h1>
            <p class="lead">Haz tus transferencias con confianza</p>
            <a href="inicio.php" class="cerrar-sesion text-white">Regresar</a>
        </div>  
    </section>

    <div class="container mt-5">
        <div class="card shadow p-4">
            <h3 class="mb-3 text-center">Envia tu dinero</h3>
              
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Destinatario</label>
                    <select name="destinatario" class="form-select" required>
                        <option value="">-- Selecciona --</option>
                        <?php foreach ($destinatarios as $d): ?>
                            <option value="<?= $d['cedula'] ?>"><?= $d['cedula'] ?><?= $d['nombres'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" name="monto" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">fecha</label>
                    <input type="date" name="fecha" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Enviar</button>
            </form>

            <?php if (isset($mensaje)): ?>
                <div class="alert mt-3 <?= $alert ?>"><?= $mensaje ?></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
