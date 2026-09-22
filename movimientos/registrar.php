<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

require_once "../conexion.php";

$mensaje = "";
$error = "";


/* =====================================================
   PROCESAR EL FORMULARIO
   ===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_producto = $_POST["id_producto"];
    $tipo = $_POST["tipo"];
    $cantidad = $_POST["cantidad"];
    $observacion = trim($_POST["observacion"]);


    /* ---------------------------------------------
       VALIDACIONES
       --------------------------------------------- */

    if (
        empty($id_producto) ||
        empty($tipo) ||
        $cantidad === ""
    ) {

        $error = "Debe completar todos los campos obligatorios.";

    } elseif (!is_numeric($cantidad) || $cantidad <= 0) {

        $error = "La cantidad debe ser mayor que cero.";

    } elseif ($tipo !== "ENTRADA" && $tipo !== "SALIDA") {

        $error = "Tipo de movimiento no válido.";

    } else {

        try {

            /*
             * Iniciamos una transacción.
             * Así podemos actualizar el stock y registrar
             * el movimiento como una sola operación.
             */

            $conexion->beginTransaction();


            /* -----------------------------------------
               OBTENER PRODUCTO
               ----------------------------------------- */

            $sql = "SELECT id_producto, nombre, stock_actual
                    FROM producto
                    WHERE id_producto = :id_producto
                    AND estado = 1
                    FOR UPDATE";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ":id_producto" => $id_producto
            ]);

            $producto = $stmt->fetch(PDO::FETCH_ASSOC);


            if (!$producto) {

                throw new Exception(
                    "El producto no existe o está desactivado."
                );
            }


            $stock_actual = (int) $producto["stock_actual"];
            $cantidad = (int) $cantidad;


            /* -----------------------------------------
               CALCULAR NUEVO STOCK
               ----------------------------------------- */

            if ($tipo === "ENTRADA") {

                $nuevo_stock = $stock_actual + $cantidad;

            } else {

                $nuevo_stock = $stock_actual - $cantidad;


                /*
                 * Una salida nunca puede dejar
                 * el stock bajo cero.
                 */

                if ($nuevo_stock < 0) {

                    throw new Exception(
                        "No hay stock suficiente para realizar esta salida."
                    );
                }
            }


            /* -----------------------------------------
               ACTUALIZAR STOCK
               ----------------------------------------- */

            $sql = "UPDATE producto
                    SET stock_actual = :stock
                    WHERE id_producto = :id_producto";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ":stock" => $nuevo_stock,
                ":id_producto" => $id_producto
            ]);


            /* -----------------------------------------
               REGISTRAR MOVIMIENTO
               ----------------------------------------- */

            $sql = "INSERT INTO movimiento
                    (
                        tipo,
                        cantidad,
                        observacion,
                        id_producto,
                        id_usuario
                    )
                    VALUES
                    (
                        :tipo,
                        :cantidad,
                        :observacion,
                        :id_producto,
                        :id_usuario
                    )";

            $stmt = $conexion->prepare($sql);

            $stmt->execute([
                ":tipo" => $tipo,
                ":cantidad" => $cantidad,
                ":observacion" => $observacion,
                ":id_producto" => $id_producto,
                ":id_usuario" => $_SESSION["id_usuario"]
            ]);


            /*
             * Si todo salió bien,
             * confirmamos la transacción.
             */

            $conexion->commit();

            $mensaje = "Movimiento registrado correctamente.";


        } catch (Exception $e) {

            /*
             * Si algo falla,
             * deshacemos los cambios.
             */

            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            $error = $e->getMessage();
        }
    }
}


/* =====================================================
   OBTENER PRODUCTOS
   ===================================================== */

$sql = "SELECT id_producto, codigo, nombre, stock_actual
        FROM producto
        WHERE estado = 1
        ORDER BY nombre";

$stmt = $conexion->prepare($sql);
$stmt->execute();

$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <title>Registrar movimiento - TecnoStock</title>

</head>

<body>

    <h1>Registrar movimiento</h1>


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


        <label>Producto:</label>

        <br>

        <select name="id_producto" required>

            <option value="">
                Seleccione un producto
            </option>


            <?php foreach ($productos as $producto): ?>

                <option
                    value="<?php echo $producto["id_producto"]; ?>"
                >

                    <?php
                    echo htmlspecialchars(
                        $producto["codigo"]
                        . " - "
                        . $producto["nombre"]
                        . " (Stock: "
                        . $producto["stock_actual"]
                        . ")"
                    );
                    ?>

                </option>

            <?php endforeach; ?>

        </select>


        <br><br>


        <label>Tipo de movimiento:</label>

        <br>

        <select name="tipo" required>

            <option value="">
                Seleccione
            </option>

            <option value="ENTRADA">
                Entrada
            </option>

            <option value="SALIDA">
                Salida
            </option>

        </select>


        <br><br>


        <label>Cantidad:</label>

        <br>

        <input
            type="number"
            name="cantidad"
            min="1"
            required
        >


        <br><br>


        <label>Observación:</label>

        <br>

        <textarea
            name="observacion"
            rows="4"
            cols="40"
        ></textarea>


        <br><br>


        <button type="submit">
            Registrar movimiento
        </button>

    </form>


    <br>

    <a href="../dashboard.php">
        Volver al inicio
    </a>

</body>

</html>