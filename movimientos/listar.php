<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../conexion.php";

$sql = "SELECT
            m.id_movimiento,
            m.fecha_hora,
            m.tipo,
            m.cantidad,
            m.observacion,
            p.codigo,
            p.nombre AS producto,
            u.nombre AS usuario
        FROM movimiento m

        INNER JOIN producto p
            ON m.id_producto = p.id_producto

        INNER JOIN usuario u
            ON m.id_usuario = u.id_usuario

        ORDER BY m.fecha_hora DESC";

$stmt = $conexion->prepare($sql);

$stmt->execute();

$movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Historial de movimientos - TecnoStock</title>

</head>

<body>

    <h1>Historial de movimientos</h1>

    <table border="1">

        <thead>

            <tr>

                <th>Fecha y hora</th>

                <th>Tipo</th>

                <th>Cantidad</th>

                <th>Producto</th>

                <th>Observación</th>

                <th>Usuario</th>

            </tr>

        </thead>

        <tbody>

            <?php if (count($movimientos) > 0): ?>

                <?php foreach ($movimientos as $movimiento): ?>

                    <tr>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $movimiento["fecha_hora"]
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $movimiento["tipo"]
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $movimiento["cantidad"];
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $movimiento["codigo"]
                                . " - "
                                . $movimiento["producto"]
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $movimiento["observacion"]
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $movimiento["usuario"]
                            );
                            ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="6">
                        No hay movimientos registrados.
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="registrar.php">
        Registrar nuevo movimiento
    </a>

    <br><br>

    <a href="../dashboard.php">
        Volver al inicio
    </a>

</body>

</html>