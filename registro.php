<?php
    require_once("db/connection.php");
    $db = new Database();
    $con = $db->conectar();
	session_start();
?>

<?php

    if (isset($_POST["inicio"]))
    {
        $cedula=    $_POST['cedula'];
        $nombres=    $_POST['nombres'];
        $apellidos=    $_POST['apellidos'];
        $telefono=   $_POST['telefono'];
        $saldo=     $_POST['saldo'];
        $clave=     $_POST['clave'];
       

        $sql = $con -> prepare ("SELECT * FROM usuario
                              WHERE cedula='$cedula' or telefono='$telefono'"); 	
	    $sql -> execute();
	    $fila = $sql -> fetchAll(PDO::FETCH_ASSOC);
       if ($fila) {
           echo '<script>alert ("DOCUMENTO O USUARIO EXISTEN //CAMBIELOS//");</script>';
           echo '<script>window.location="index.html"</script>';
       }
       else   
        if ($cedula=="" || $nombres=="" || $apellidos=="" || $telefono=="" || 
        $saldo=="" || $clave==""    )
        {
            echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
           echo '<script>window.location="index.html"</script>';
        }

        else
        {
            
            $pass_cifrado=password_hash($clave,PASSWORD_DEFAULT,array("clave"=>12));

            $insertSQL = $con->prepare("INSERT INTO 
                usuario(cedula,nombres,apellidos,telefono,saldo,clave) 
                VALUES('$cedula','$nombres','$apellidos','$telefono','$saldo','$pass_cifrado')");
            $insertSQL->execute();		
            echo '<script>alert (" Registro Exitoso ");</script>';
            echo '<script>window.location = "index.html"</script>';

        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <div class="col-md-6 col-lg-5">
    <div class="card p-4">
      <div class="card-body">
        <h3 class="text-center mb-4">Registro de Usuario</h3>
          <form method="post" name="form1" id="form1" action="" autocomplete="off">
          
          <div class="mb-3">
            <label for="cedula" class="form-label">Cédula</label>
            <input type="text" class="form-control" id="cedula" name="cedula" required>
          </div>

          <div class="mb-3">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" id="nombres" name="nombres" required>
          </div>

          <div class="mb-3">
            <label for="apellidos" class="form-label">Apellidos</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
          </div>

          <div class="mb-3">
            <label for="telefono" class="form-label">telefono</label>
            <input type="number" class="form-control" id="telefono" name="telefono" required>
          </div>

          <div class="mb-3">
            <label for="clave" class="form-label">Contraseña</label>
            <input type="password" class="form-control" id="clave" name="clave" required>
          </div>

            <div class="mb-3">
                <label for="saldo" class="form-label">Saldo</label>
                <input type="number" class="form-control" id="saldo" name="saldo" required>

            <input type="submit" class="btn btn-success w-100" name="inicio" id="inicio" value="Registrar"> 

          <p class="text-center mt-3">¿Ya tienes cuenta? <a href="index.html">Inicia sesión</a></p>
        </form>
      </div>
    </div>
  </div>
</body>
</html>