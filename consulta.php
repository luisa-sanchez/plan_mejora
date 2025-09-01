<?php
session_start();
require_once("db/connection.php");
$db = new database;
$con = $db->conectar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f2f2f2;
    }
    table {
      background-color: white;
    }
    th {
      text-align: center;
    }
    td {
      vertical-align: middle;
    }
    .btn {
      padding: 4px 10px;
      font-size: 14px;
    }
    input {
      border: none;
      background: transparent;
      width: 100%;
    }
  </style>
</head>
<body>
    <section class="bg-primary text-white text-center py-5 shadow">
        <div class="container">
            <h1 class="display-4 fw-bold">TRANSFERENCIA</h1>
            <p class="lead">haz tus trasferencias con confianza</p>
            <a href="inicio.php" class="cerrar-sesion">Regresar</a>
        </div>  
    </section>
  <div class="container my-5">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>cedula</th>
            <th>nombres</th>
            <th>apellidos</th>
            <th>telefono</th>
            <th>saldo</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $sql = "SELECT u.cedula, u.nombres, u.apellidos, u.telefono, u.saldo
                    FROM usuario u
                    ORDER BY u.nombres ASC";

            $stmt = $con->prepare($sql);
            $stmt->execute();

            $usuario = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($usuario as $row) {
          ?>
          <tr>
            <td>
              <input name="Cedula" type="number" value="<?php echo $row['cedula']; ?>" readonly>
            </td>
            <td>
              <input name="Nombre" type="text" value="<?php echo $row['nombres']; ?>" readonly>
            </td>
            <td>
              <input name="apellidos" type="text" value="<?php echo $row['apellidos']; ?>" readonly>
            </td>
            <td>
              <input name="telefono" type="number" value="<?php echo $row['telefono']; ?>" readonly>
            </td>
            <td>
              <input name="saldo" type="number" value="<?php echo $row['saldo']; ?>" readonly>
            </td>
            <td class="text-center">
              <a href="" class="btn btn-primary btn-sm"
                 onclick="window.open('update.php?id=<?php echo $row['cedula']; ?>','','width=700,height=500,toolbar=NO'); return false;">
                 Editar
              </a>
              <a href="delete.php?id=<?php echo $row['cedula']; ?>" class="btn btn-danger btn-sm"
                 onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">
                 Eliminar
              </a>
            </td>
          </tr>
          <?php 
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
