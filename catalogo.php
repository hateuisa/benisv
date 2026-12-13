<?php
require_once __DIR__ . '/clases/Database.php';
require_once __DIR__ . '/clases/Categoria.php';

// Iconos de Font Awesome 6 Free (idénticos a los del index)
$iconos = [
    'pasteleria' => '<i class="fa-solid fa-cake-candles"></i>',
    'panaderia'  => '<i class="fa-solid fa-bread-slice"></i>',
    'bebidas'    => '<i class="fa-solid fa-mug-saucer"></i>',
    'reposteria' => '<i class="fa-solid fa-cookie-bite"></i>',
    'default'    => '<i class="fa-solid fa-utensils"></i>',
];

$categorias = Categoria::todas();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo – Pastelería y Panadería Beni</title>

    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        /* ── Reset básico para la estructura del catálogo ─────────────────────────────── */
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #2c2c2c;
            overflow-x: hidden;
        }

        /* ── Hero de la sección ───────────────────────── */
        .hero-catalogo {
            background: #b3e0ed; /* Celeste del index */
            text-align: center;
            padding: 3.5rem 1rem 4rem;
            position: relative;
        }

        .hero-catalogo::before {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 220px;
            height: 60px;
            background: #b3e0ed;
            border-radius: 0 0 50% 50%;
        }

        .hero-catalogo h1 {
            font-size: 2.4rem;
            font-weight: 700;
            color: #2c2c2c;
            margin-bottom: .5rem;
            position: relative;
            z-index: 2;
        }

        .hero-catalogo p {
            color: #555;
            font-size: 1.05rem;
            position: relative;
            z-index: 2;
        }

        /* ── Sección de categorías ────────────────────── */
        .seccion-categorias {
            background: #e8f6f9; /* Tono muy suave de celeste para fondo */
            padding: 4rem 2rem 5rem;
        }

        .seccion-categorias h2 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: #2c2c2c;
            margin-bottom: .4rem;
        }

        .divisor {
            width: 60px;
            height: 3px;
            background: #95cfdb; /* Celeste principal */
            border-radius: 2px;
            margin: 0 auto 2.8rem;
        }

        /* Grid de tarjetas */
        .grid-categorias {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.6rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Tarjeta individual */
        .tarjeta-categoria {
            background: #fff;
            border-radius: 18px;
            padding: 2rem 1.5rem 1.8rem;
            text-align: center;
            position: relative;
            border: 2px solid #95cfdb;
            transition: transform .25s, box-shadow .25s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: inherit;
        }

        .tarjeta-categoria:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(149,207,219,0.40);
        }

        /* Icono de rejilla (esquina) adaptado con Font Awesome */
        .icono-rejilla {
            position: absolute;
            top: 16px;
            left: 18px;
            color: #95cfdb;
            font-size: 1.2rem;
            opacity: .8;
        }

        /* Círculo del ícono */
        .circulo-icono {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #e8f6f9;
            border: 2px solid #95cfdb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #95cfdb;
            flex-shrink: 0;
            font-size: 2rem;
            transition: background 0.35s, color 0.35s;
        }

        .tarjeta-categoria:hover .circulo-icono {
            background: #95cfdb;
            color: #ffffff;
        }

        .tarjeta-categoria h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2c2c2c;
        }

        .tarjeta-categoria p {
            font-size: .92rem;
            color: #666;
            line-height: 1.5;
            flex-grow: 1;
        }

        .btn-ver {
            margin-top: .4rem;
            padding: .55rem 1.6rem;
            border: 2px solid #95cfdb;
            border-radius: 20px;
            background: transparent;
            color: #95cfdb;
            font-size: .9rem;
            font-weight: bold;
            cursor: pointer;
            transition: background .2s, color .2s;
        }

        .tarjeta-categoria:hover .btn-ver {
            background: #95cfdb;
            color: #fff;
        }

        /* Estado vacío */
        .sin-categorias {
            text-align: center;
            color: #95cfdb;
            font-size: 1.05rem;
            padding: 3rem;
        }

        /* ── Responsive ───────────────────────────────── */
        @media (max-width: 640px) {
            .hero-catalogo h1 { font-size: 1.7rem; }
            .grid-categorias { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<?php require_once 'includes/header.php'; ?>

<section class="hero-catalogo">
    <h1>Nuestro Catálogo</h1>
    <p>Elige la sección que más te apetezca</p>
</section>

<section class="seccion-categorias">

    <h2>Nuestras Delicias</h2>
    <div class="divisor"></div>

    <?php if (empty($categorias)): ?>
        <p class="sin-categorias">Aún no hay categorías disponibles.</p>

    <?php else: ?>
        <div class="grid-categorias">
            <?php foreach ($categorias as $cat): ?>

                <?php
                // Elegir el icono según el slug; si no existe, icono genérico
                $icono = $iconos[$cat->getSlug()] ?? $iconos['default'];
                ?>

                <a href="productos.php?categoria=<?= urlencode($cat->getSlug()) ?>"
                   class="tarjeta-categoria">

                    <i class="fa-solid fa-table-cells icono-rejilla"></i>

                    <div class="circulo-icono">
                        <?= $icono ?>
                    </div>

                    <h3><?= htmlspecialchars($cat->getNombre()) ?></h3>

                    <p><?= htmlspecialchars($cat->getDescripcion() ?? '') ?></p>

                    <span class="btn-ver">Ver opciones</span>

                </a>

            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<?php require_once 'includes/footer.php'; ?>

</body>
</html>