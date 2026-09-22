<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../conexion.php";

$busqueda = "";

if (isset($_GET["busqueda"])) {
    $busqueda = trim($_GET["busqueda"]);
}

$sql = "SELECT
            p.id_producto,
            p.codigo,
            p.nombre,
            p.descripcion,
            p.precio,
            p.stock_actual,
            p.stock_minimo,
            p.estado,
            c.nombre AS categoria
        FROM producto p
        INNER JOIN categoria c
            ON p.id_categoria = c.id_categoria
        WHERE
            p.codigo LIKE :busqueda
            OR p.nombre LIKE :busqueda
            OR c.nombre LIKE :busqueda
        ORDER BY p.id_producto DESC";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ":busqueda" => "%" . $busqueda . "%"
]);

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Productos - TecnoStock</title>

</head>

<body>

    <h1>Listado de productos</h1>

    <form method="GET">

        <input
            type="text"
            name="busqueda"
            placeholder="Buscar por código, nombre o categoría"
            value="<?php echo htmlspecialchars($busqueda); ?>"
        >

        <button type="submit">
            Buscar
        </button>

        <a href="listar.php">
            Limpiar
        </a>

    </form>

    <br>

    <a href="registrar.php">
        Registrar nuevo producto
    </a>

    <br><br>

    <table border="1">

        <thead>

            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Stock mínimo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>

        </thead>

        <tbody>

            <?php if (count($productos) > 0): ?>

                <?php foreach ($productos as $producto): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($producto["codigo"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($producto["nombre"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($producto["categoria"]); ?>
                        </td>

                        <td>
                            $<?php echo number_format(
                                $producto["precio"],
                                0,
                                ",",
                                "."
                            ); ?>
                        </td>

                        <td>

                            <?php echo $producto["stock_actual"]; ?>

                            <?php if (
                                $producto["stock_actual"]
                                < $producto["stock_minimo"]
                            ): ?>

                                <strong>
                                    ⚠ STOCK BAJO
                                </strong>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?php echo $producto["stock_minimo"]; ?>
                        </td>

                        <td>

                            <?php
                            echo $producto["estado"] == 1
                                ? "Activo"
                                : "Desactivado";
                            ?>

                        </td>

                       <td>

    <a href="editar.php?id=<?php echo $producto["id_producto"]; ?>">
        Editar
    </a>

    |

    <a href="desactivar.php?id=<?php echo $producto["id_producto"]; ?>"
       onclick="return confirm('¿Está seguro de desactivar este producto?');">
        Desactivar
    </a>

</td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="8">
                        No se encontraron productos.
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="../dashboard.php">
        Volver al inicio
    </a>

</body>

</html>
