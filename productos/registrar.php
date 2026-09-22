<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../conexion.php";

$mensaje = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $codigo = trim($_POST["codigo"]);
    $nombre = trim($_POST["nombre"]);
    $descripcion = trim($_POST["descripcion"]);
    $precio = $_POST["precio"];
    $stock_actual = $_POST["stock_actual"];
    $stock_minimo = $_POST["stock_minimo"];
    $id_categoria = $_POST["id_categoria"];

    if (
        empty($codigo) ||
        empty($nombre) ||
        empty($precio) ||
        $stock_actual === "" ||
        $stock_minimo === "" ||
        empty($id_categoria)
    ) {
        $error = "Debe completar todos los campos obligatorios.";

    } elseif ($precio < 0 || $stock_actual < 0 || $stock_minimo < 0) {
        $error = "El precio y los stocks no pueden ser negativos.";

    } else {

        // Comprobar que el código no exista
        $sql = "SELECT id_producto
                FROM producto
                WHERE codigo = :codigo";

        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ":codigo" => $codigo
        ]);

        if ($stmt->fetch()) {

            $error = "El código del producto ya existe.";

        } else {

            // Insertar producto
            $sql = "INSERT INTO producto
                    (codigo, nombre, descripcion, precio,
                     stock_actual, stock_minimo, estado, id_categoria)
                    VALUES
                    (:codigo, :nombre, :descripcion, :precio,
                     :stock_actual, :stock_minimo, 1, :id_categoria)";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ":codigo" => $codigo,
                ":nombre" => $nombre,
                ":descripcion" => $descripcion,
                ":precio" => $precio,
                ":stock_actual" => $stock_actual,
                ":stock_minimo" => $stock_minimo,
                ":id_categoria" => $id_categoria
            ]);

            $mensaje = "Producto registrado correctamente.";
        }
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

    <title>Registrar producto - TecnoStock</title>

</head>

<body>

    <h1>Registrar producto</h1>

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
            name="codigo"
            required
        >

        <br><br>


        <label>Nombre:</label>
        <br>

        <input
            type="text"
            name="nombre"
            required
        >

        <br><br>


        <label>Categoría:</label>
        <br>

        <select name="id_categoria" required>

            <option value="">Seleccione una categoría</option>

            <?php foreach ($categorias as $categoria): ?>

                <option value="<?php echo $categoria["id_categoria"]; ?>">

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
        ></textarea>

        <br><br>


        <label>Precio:</label>
        <br>

        <input
            type="number"
            name="precio"
            min="0"
            step="0.01"
            required
        >

        <br><br>


        <label>Stock actual:</label>
        <br>

        <input
            type="number"
            name="stock_actual"
            min="0"
            required
        >

        <br><br>


        <label>Stock mínimo:</label>
        <br>

        <input
            type="number"
            name="stock_minimo"
            min="0"
            required
        >

        <br><br>


        <button type="submit">
            Registrar producto
        </button>

    </form>


    <br>

    <a href="../dashboard.php">
        Volver al inicio
    </a>

</body>

</html>