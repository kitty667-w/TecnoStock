<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../conexion.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Producto no válido.");
}

$id_producto = (int) $_GET["id"];

$sql = "UPDATE producto
        SET estado = 0
        WHERE id_producto = :id_producto";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ":id_producto" => $id_producto
]);

header("Location: listar.php");

exit;

?>