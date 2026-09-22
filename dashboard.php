<?php

session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TecnoStock - Panel principal</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #333;
        }

        header {
            background: #1f2937;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        .usuario {
            font-size: 14px;
        }

        .contenedor {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .bienvenida {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .bienvenida h2 {
            margin-top: 0;
        }

        .seccion {
            margin-bottom: 30px;
        }

        .seccion h2 {
            margin-bottom: 15px;
        }

        .tarjetas {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .tarjeta {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .tarjeta h3 {
            margin-top: 0;
        }

        .boton {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 10px;
        }

        .boton:hover {
            background: #1d4ed8;
        }

        .salir {
            color: white;
            text-decoration: none;
            background: #dc2626;
            padding: 9px 14px;
            border-radius: 6px;
        }

        .salir:hover {
            background: #b91c1c;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #777;
        }

    </style>

</head>

<body>

<header>

    <h1>TecnoStock</h1>

    <div class="usuario">

        Usuario:
        <?php echo htmlspecialchars($_SESSION["nombre"]); ?>

        &nbsp;

        <a class="salir" href="logout.php">
            Cerrar sesión
        </a>

    </div>

</header>


<div class="contenedor">

    <div class="bienvenida">

        <h2>
            Bienvenido,
            <?php echo htmlspecialchars($_SESSION["nombre"]); ?>
        </h2>

        <p>
            Sistema de gestión y control de inventario.
        </p>

    </div>


    <div class="seccion">

        <h2>Productos</h2>

        <div class="tarjetas">

            <div class="tarjeta">

                <h3>Registrar producto</h3>

                <p>
                    Agregar un nuevo producto al inventario.
                </p>

                <a class="boton" href="productos/registrar.php">
                    Registrar
                </a>

            </div>


            <div class="tarjeta">

                <h3>Listado de productos</h3>

                <p>
                    Consultar, buscar y administrar productos.
                </p>

                <a class="boton" href="productos/listar.php">
                    Ver productos
                </a>

            </div>

        </div>

    </div>


    <div class="seccion">

        <h2>Movimientos de inventario</h2>

        <div class="tarjetas">

            <div class="tarjeta">

                <h3>Registrar movimiento</h3>

                <p>
                    Registrar entradas y salidas de productos.
                </p>

                <a class="boton" href="movimientos/registrar.php">
                    Registrar movimiento
                </a>

            </div>


            <div class="tarjeta">

                <h3>Historial</h3>

                <p>
                    Consultar los movimientos registrados.
                </p>

                <a class="boton" href="movimientos/listar.php">
                    Ver historial
                </a>

            </div>

        </div>

    </div>

</div>


<footer>

    TecnoStock - Sistema de Inventario

</footer>

</body>

</html>