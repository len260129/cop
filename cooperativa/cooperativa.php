<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cooperativa Escolar</title>

    <?php
    // =========================================================
    // 1. LÓGICA PHP: Productos, Categoría y Estilo Dinámico
    // =========================================================
    $productos = [
        'Alimentos' => [
            ['nombre' => 'Sándwich de Jamón y Queso', 'precio' => 15.00],
            ['nombre' => 'Ensalada de Frutas', 'precio' => 25.00],
            ['nombre' => 'Barra de Cereal', 'precio' => 10.00],
        ],
        'Bebidas' => [
            ['nombre' => 'Jugo de Naranja (300ml)', 'precio' => 12.00],
            ['nombre' => 'Agua Embotellada (500ml)', 'precio' => 8.00],
            ['nombre' => 'Leche de Chocolate', 'precio' => 18.00],
        ],
        'Snacks' => [
            ['nombre' => 'Papas Fritas Pequeñas', 'precio' => 10.00],
            ['nombre' => 'Galletas Integrales (paq.)', 'precio' => 14.00],
            ['nombre' => 'Frutos Secos (Bolsa)', 'precio' => 22.00],
        ],
        'Productos adicionales' => [
            ['nombre' => 'Lápiz Escolar', 'precio' => 5.00],
            ['nombre' => 'Cuaderno Profesional', 'precio' => 35.00],
        ],
    ];

    $categoria_seleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : null;

    // Determina el fondo dinámico: Imagen si no hay categoría, Blanco si hay lista.
    $fondo_main_style = '';
    if (!$categoria_seleccionada) {
        $fondo_main_style = "
            background-image: url('cl1.jpeg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        ";
    } else {
        $fondo_main_style = "background: white;";
    }
    ?>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f6f9;
        }

        header{
            background: linear-gradient(50deg ,#0f3b63 ,black);
            color: white;
            text-align: center;
            padding: 40px;
            font-size: 2em;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2); 
        }
        
        .sidebar {
            width: 230px;
            background-color: #0f3b63;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .menu-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 10px;
            margin-bottom: 12px;
            border-radius: 6px;
            cursor: pointer;
        }
        .menu-item a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .main {
            margin-left: 270px;
            padding: 20px;
            min-height: calc(100vh - 80px); 
            border-radius: 10px; 
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1); 
            
            /* INYECCIÓN DEL FONDO DINÁMICO DESDE PHP */
            <?php echo $fondo_main_style; ?>
        }

        .product-list {
            list-style: none;
            padding: 0;
        }
        .product-list li {
            display: flex;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            font-size: 1.1em;
        }
        .product-list li:last-child {
            border-bottom: none;
        }
        .product-price {
            font-weight: bold;
            color: #0f3b63;
        }
        .main h3 {
            color: #0f3b63;
            border-bottom: 2px solid #0f3b63;
            padding-bottom: 10px;
            margin-top: 0;
        }
    </style>
</head>
<body>
    <header>Cooperativa</header>

    <div class="sidebar">
        <h2>Menu Alumnos</h2>

        <div class="menu-item"><a href="#">Inventario</a></div>
        <div class="menu-item"><a href="#">Reportes</a></div>
        <div class="menu-item"><a href="#">Pedidos</a></div>
        
        <h2>Categorias</h2>
        
        <?php
        // ENLACES GENERADOS POR PHP: "Llaman" al archivo pasándole la categoría
        foreach (array_keys($productos) as $categoria) {
            echo '<div class="menu-item">';
            // El enlace apunta al mismo archivo, añadiendo ?categoria=Nombre
            echo '<a href="?categoria=' . urlencode($categoria) . '">' . htmlspecialchars($categoria) . '</a>';
            echo '</div>';
        }
        ?>
    </div>

    <div class="main">
        <?php
        // CONTENIDO GENERADO POR PHP: Imprime la lista de productos si se detectó una categoría
        if ($categoria_seleccionada && isset($productos[$categoria_seleccionada])) {
            $lista_productos = $productos[$categoria_seleccionada];
            
            echo '<h3>Productos en la categoría: ' . htmlspecialchars($categoria_seleccionada) . '</h3>';
            
            if (!empty($lista_productos)) {
                echo '<ul class="product-list">';
                foreach ($lista_productos as $producto) {
                    echo '<li>';
                    echo '<span>' . htmlspecialchars($producto['nombre']) . '</span>';
                    echo '<span class="product-price">$' . number_format($producto['precio'], 2) . '</span>';
                    echo '</li>';
                }
                echo '</ul>';
            } else {
                echo '<p>No hay productos disponibles en esta categoría.</p>';
            }
        } else {
            // Contenido inicial
            echo '<h3>Bienvenido a la Cooperativa</h3>';
            echo '<p>Selecciona una categoría del menú lateral para ver la lista de productos y precios.</p>';
        }
        ?>
    </div>

</body>
</html>