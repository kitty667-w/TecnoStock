<?php
session_start();

require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"]);
    $clave = $_POST["clave"];

    if (empty($correo) || empty($clave)) {
        $mensaje = "Debe completar todos los campos.";
    } else {

        $sql = "SELECT * FROM usuario 
                WHERE correo = :correo 
                AND estado = 1";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ":correo" => $correo
        ]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
       

        if ($usuario && password_verify($clave, $usuario["clave"])) {
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];

            header("Location: dashboard.php");
            exit;

        } else {
            $mensaje = "Correo o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - TecnoStock</title>
</head>

<body>

    <h1>Inicio de sesión</h1>

    <?php if ($mensaje !== ""): ?>
        <p><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Correo:</label>
        <br>
        <input type="email" name="correo" required>

        <br><br>

        <label>Contraseña:</label>
        <br>
        <input type="password" name="clave" required>

        <br><br>

        <button type="submit">Iniciar sesión</button>

    </form>

</body>
</html>