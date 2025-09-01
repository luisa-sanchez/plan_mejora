<?php
require_once("db/connection.php");
session_start();


$db = new Database();
$con = $db->conectar();

if (isset($_POST["inicio"])) {

    $telefono = trim($_POST["telefono"]);
    $clave = trim($_POST["clave"]);

    
    if (empty($telefono) || empty($clave)) {
        echo "Por favor, complete todos los campos.";
        exit();
    }

    
    $sql = $con->prepare("SELECT * FROM usuario WHERE telefono = :telefono");
    $sql->bindParam(':telefono', $telefono);
    $sql->execute();

    $fila = $sql->fetch(PDO::FETCH_ASSOC);

    if ($fila && password_verify($clave, $fila['clave'])) {
        $_SESSION["telefono"] = $fila['telefono'];
      
        if ($_SESSION["telefono"] ) {
            header("Location: inicio.php");
            exit();
        } else {
            echo "Error al iniciar sesión. Inténtalo de nuevo.";
        }
    } else {
        echo "Usuario o contraseña incorrectos.";
    }
}
?>
 