<?php
session_start();
require_once("db/connection.php");
$db = new database;
$con = $db->conectar();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["update"])) {
        $cedula = $_POST['cedula'];
        $nombres = $_POST['nombres'];
        $apellidos = $_POST['apellidos'];
        $telefono = $_POST['telefono']; 
        $saldo = $_POST['saldo'];
        $clave = $_POST['clave'];
    
        $update = $con->prepare("
            UPDATE usuario
            SET nombres = :nombres, 
                telefono = :telefono, 
                apellido = :apellidos;
                saldo = :saldo,
            WHERE documento = :documento
        ");
        $update->execute([
            ":cedula" => $cedula,
            ":nombres" => $nombres,
            ":apellidos" => $apellidos,
            ":telefono" => $telefono,
            ":saldo" => $saldo,
        ]);
        echo "<p style='color:green;'>Usuario actualizado correctamente.</p>";
    } 
    elseif (isset($_POST["delete"])) {
        $delete = $con->prepare("DELETE FROM usuario  WHERE cedula = :cedula");
        $delete->execute([":cedula" => $_POST['cedula']]);
        echo '<script>alert("Registro Eliminado Exitosamente"); window.location.href = "index.html";</script>';
        exit;
    }
}


$sql = $con->prepare("
    SELECT * from usuario WHERE cedula = :cedula
");
$sql->execute([":cedula" => $_GET['id']]);
$usua = $sql->fetch(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">

<script>
    function centrar(){
        let iz = (screen.width - document.body.clientWidth) / 2;
        let de = (screen.height - document.body.clientHeight) / 2;
        moveTo(iz, de);
    }
</script>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
</head>
<body onload="centrar();">

<h2>Editar Datos del Usuario</h2>

<form method="POST">
    <table cellpadding="5" cellspacing="0" border="0">
        <tr>
            <td><strong>Cédula:</strong></td>
            <td>
                <input type="number" name="cedula" value="<?php echo $usua['cedula']; ?>" readonly>
            </td>
        </tr>
        <tr>
            <td><strong>Nombre:</strong></td>
            <td>
                <input type="text" name="nombres" value="<?php echo $usua['nombres']; ?>" required>
            </td>
        </tr>
        <tr>
            <td><strong>apellidos:</strong></td>
            <td>
                <input type="text" name="apellidos" value="<?php echo $usua['apellidos']; ?>" required>
            </td>
        </tr>
        <tr>
            <td><strong>Contraseña:</strong></td>
            <td>
                <input type="password" name="clave" value="<?php echo $usua['clave']; ?>" required>
            </td>
        </tr>
                <tr>
            <td><strong>telefono :</strong></td>
            <td>
                <input type="text" name="telefono" value="<?php echo $usua['telefono']; ?>"readonly>
            </td>
        </tr>
        <tr>
            <td><strong>saldo:</strong></td>
            <td>
                <input type="number" name="saldo" value="<?php echo $usua['saldo']; ?>" required>
            </td>
        </tr>
            <td colspan="2" align="center">
                <button type="submit" name="update">Actualizar</button>
                <button type="submit" name="delete" onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">Eliminar</button>
            </td>
        </tr>
    </table>
</form>

</body>
</html>
