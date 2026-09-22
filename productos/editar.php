<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../conexion.php";

$error = "";
$mensaje = "";

// Comprobar que recibimos el ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Producto no válido.");
}

$id_producto = (int) $_GET["id"];

// Obtener el producto
$sql = "SELECT *
        FROM producto
        WHERE id_producto = :id_producto";

$stmt = $conexion->prepare($sql);

$stmt->execute([
    ":id_producto" => $id_producto
]);

$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    die("Producto no encontrado.");
}


// Procesar modificación
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $descripcion = trim($_POST["descripcion"]);
    $precio = $_POST["precio"];
    $stock_actual = $_POST["stock_actual"];
    $stock_minimo = $_POST["stock_minimo"];
    $id_categoria = $_POST["id_categoria"];


    // Validaciones

    if (
        $precio === "" ||
        $stock_actual === "" ||
        $stock_minimo === "" ||
        $id_categoria === ""
    ) {

        $error = "Debe completar todos los campos.";

    } elseif (
        $precio < 0 ||
        $stock_actual < 0 ||
        $stock_minimo < 0
    ) {

        $error = "Los valores no pueden ser negativos.";

    } else {

        $sql = "UPDATE producto
                SET descripcion = :descripcion,
                    precio = :precio,
                    stock_actual = :stock_actual,
                    stock_minimo = :stock_minimo,
                    id_categoria = :id_categoria
                WHERE id_producto = :id_producto";

        $stmt = $conexion->prepare($sql);

        $stmt->execute([
            ":descripcion" => $descripcion,
            ":precio" => $precio,
            ":stock_actual" => $stock_actual,
            ":stock_minimo" => $stock_minimo,
            ":id_categoria" => $id_categoria,
            ":id_producto" => $id_producto
        ]);

        $mensaje = "Producto actualizado correctamente.";

        // Actualizar los datos mostrados
        $producto["descripcion"] = $descripcion;
        $producto["precio"] = $precio;
        $producto["stock_actual"] = $stock_actual;
        $producto["stock_minimo"] = $stock_minimo;
        $producto["id_categoria"] = $id_categoria;
    }
}


// Obtener categorías
$sql = "SELECT id_categoria, nombre
        FROM categoria
        WHERE estado = 1
        ORDER BY nombre";

$stmt = $conexion->prepare($sql);
$stmt->execute();

$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Editar producto - TecnoStock</title>

</head>

<body>

    <h1>Editar producto</h1>


    <?php if ($mensaje !== ""): ?>

        <p>
            <?php echo htmlspecialchars($mensaje); ?>
        </p>

    <?php endif; ?>


    <?php if ($error !== ""): ?>

        <p>
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>


    <form method="POST">

        <label>Código:</label>
        <br>

        <input
            type="text"
            value="<?php echo htmlspecialchars($producto["codigo"]); ?>"
            disabled
        >

        <br><br>


        <label>Nombre:</label>
        <br>

        <input
            type="text"
            value="<?php echo htmlspecialchars($producto["nombre"]); ?>"
            disabled
        >

        <br><br>


        <label>Categoría:</label>
        <br>

        <select name="id_categoria" required>

            <?php foreach ($categorias as $categoria): ?>

                <option
                    value="<?php echo $categoria["id_categoria"]; ?>"
                    <?php
                    echo $categoria["id_categoria"]
                    == $producto["id_categoria"]
                        ? "selected"
                        : "";
                    ?>
                >

                    <?php echo htmlspecialchars($categoria["nombre"]); ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>


        <label>Descripción:</label>
        <br>

        <textarea
            name="descripcion"
            rows="4"
            cols="40"
        ><?php echo htmlspecialchars($producto["descripcion"]); ?></textarea>

        <br><br>


        <label>Precio:</label>
        <br>

        <input
            type="number"
            name="precio"
            min="0"
            step="0.01"
            value="<?php echo $producto["precio"]; ?>"
            required
        >

        <br><br>


        <label>Stock actual:</label>
        <br>

        <input
            type="number"
            name="stock_actual"
            min="0"
            value="<?php echo $producto["stock_actual"]; ?>"
            required
        >

        <br><br>


        <label>Stock mínimo:</label>
        <br>

        <input
            type="number"
            name="stock_minimo"
            min="0"
            value="<?php echo $producto["stock_minimo"]; ?>"
            required
        >

        <br><br>


        <button type="submit">
            Guardar cambios
        </button>

    </form>


    <br>

    <a href="listar.php">
        Volver al listado
    </a>

</body>

</html>