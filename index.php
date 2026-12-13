<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastelería y Panadería Beni</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <!-- Font Awesome 6 Free — iconos de pastelería, panadería y bebidas -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; overflow-x: hidden; }

        /* ── NAVBAR ──────────────────────────────────── */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: #ffffff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .logo a { display: inline-block; }
        .logo img {
            height: 60px;
            display: block;
            transition: transform 0.3s ease, filter 0.3s ease;
        }
        .logo img:hover {
            transform: scale(1.13);
            filter: drop-shadow(0 6px 10px rgba(0,0,0,0.30));
        }
        .nav-links { list-style:none; display:flex; gap:30px; }
        .nav-links a { text-decoration:none; color:#2c2c2c; font-weight:bold; transition:color 0.3s; }
        .nav-links a:hover { color:#95cfdb; }

        /* ── BOTÓN CARRITO ───────────────────────────── */
        .btn-carrito {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #95cfdb;
            color: #2c2c2c;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.95rem;
            transition: background 0.3s, transform 0.2s;
            white-space: nowrap;
        }
        .btn-carrito:hover {
            background-color: #b8d044;
            transform: scale(1.05);
        }
        .btn-carrito i { font-size: 1.1rem; }

        /* ── HERO ────────────────────────────────────── */
        .hero-wrapper {
            display: block;
            width: 100%;
            overflow: hidden;
            cursor: pointer;
            line-height: 0;
        }
        .hero-wrapper img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease, filter 0.4s ease;
        }
        .hero-wrapper:hover img {
            transform: scale(1.03);
            filter: brightness(0.88);
        }

        /* ── DESTACADO ───────────────────────────────── */
        .destacado-section {
            padding: 80px 50px 130px; /* padding-bottom extra para el arco */
            background-color: #f9f9f9;
            width: 100%;
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 1;
        }

        /* Tarjeta contenedora con hover celeste */
        .destacado-card {
            display: flex;
            align-items: center;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 1200px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            transition: background-color 0.5s ease;
        }
        .destacado-card:hover { background-color: #95cfdb; }

        /* Columna de texto */
        .destacado-texto {
            flex: 1;
            padding: 50px;
        }
        .destacado-texto h2 {
            color: #95cfdb;
            font-size: 2.8rem;
            margin-bottom: 20px;
            transition: color 0.3s ease;
        }
        .destacado-texto p {
            font-size: 1.2rem;
            color: #2c2c2c;
            line-height: 1.7;
            margin-bottom: 30px;
            transition: color 0.3s ease;
        }
        .destacado-card:hover .destacado-texto h2,
        .destacado-card:hover .destacado-texto p { color: #ffffff; }

        /* Columna de imagen — controlada por JS al hacer scroll */
        .destacado-img-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            /* Estado inicial: fuera de pantalla a la derecha, invisible */
            transform: translateX(120px);
            opacity: 0;
            transition: transform 0.9s cubic-bezier(0.22, 1, 0.36, 1),
            opacity  0.9s cubic-bezier(0.22, 1, 0.36, 1);
        }
        /* JS añade esta clase cuando el elemento entra en el viewport */
        .destacado-img-container.visible {
            transform: translateX(0);
            opacity: 1;
        }
        .destacado-img-container img {
            max-width: 90%;
            height: auto;
            /* Sombra realista para que no flote sobre el fondo */
            filter: drop-shadow(0 22px 35px rgba(0,0,0,0.22))
            drop-shadow(0 6px 12px rgba(0,0,0,0.13));
            transition: filter 0.4s ease, transform 0.4s ease;
        }
        .destacado-card:hover .destacado-img-container img {
            filter: drop-shadow(0 22px 35px rgba(0,0,0,0.18))
            drop-shadow(0 6px 12px rgba(0,0,0,0.10));
            transform: scale(1.04);
        }

        /* Botón en hover de la tarjeta */
        .destacado-card:hover .btn-primary {
            background-color: #ffffff;
            color: #95cfdb;
        }
        .destacado-card:hover .btn-primary:hover {
            background-color: #b8d044;
            color: #2c2c2c;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }

        /* ── BOTONES ─────────────────────────────────── */
        .btn-primary {
            display: inline-block;
            background-color: #95cfdb;
            color: #2c2c2c;
            padding: 12px 28px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 25px;
            margin-top: 20px;
            transition: background 0.3s, transform 0.2s;
        }
        .btn-primary:hover { background-color:#b8d044; transform:scale(1.05); }

        .btn-secundario {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 22px;
            border: 2px solid #95cfdb;
            color: #95cfdb;
            text-decoration: none;
            border-radius: 20px;
            font-weight: bold;
            transition: all 0.3s;
        }

        /* ══════════════════════════════════════════════════════
           SECCIÓN CATEGORÍAS — ARCO QUE ROMPE EL LAYOUT
           Idéntico al de La Tecleña: la cúpula INVADE la sección
           blanca de arriba creando profundidad real, no una card
           ══════════════════════════════════════════════════════ */
        .categorias-section {
            background-color: #b3e0ed;   /* celeste suave, banda completa */
            padding: 50px 50px 80px;
            text-align: center;
            position: relative;
            z-index: 2;                  /* encima de la sección blanca */
        }

        /* ── LA CÚPULA / ARCO ─────────────────────────
           Pseudo-elemento que EMERGE hacia arriba (-100px)
           invadiendo la sección blanca. Sin borde — solo
           el color de fondo celeste que "aparece" sobre
           el blanco creando la ilusión de profundidad.   */
        .categorias-section::before {
            content: '';
            position: absolute;
            top: -100px;                 /* sale 100px hacia arriba */
            left: 50%;
            transform: translateX(-50%);
            width: 220px;
            height: 105px;
            background-color: #b3e0ed;  /* mismo color que la sección */
            border-radius: 130px 130px 0 0;
            z-index: 3;
        }

        /* ── ICONO dentro de la cúpula ─────────────── */
        .categorias-section::after {
            content: '';
            position: absolute;
            top: -72px;                  /* centrado en la cúpula */
            left: 50%;
            transform: translateX(-50%);
            width: 52px;
            height: 52px;
            /* Hoja / planta estilizada — igual al logo de Tecleña */
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 40 40' fill='%2395cfdb'%3E%3Cpath d='M20 4 C20 4 8 10 8 22 C8 30 14 36 20 36 C26 36 32 30 32 22 C32 10 20 4 20 4Z'/%3E%3Cellipse cx='20' cy='26' rx='3' ry='6' fill='%23dff0f5'/%3E%3C/svg%3E");
            background-size: contain;
            background-repeat: no-repeat;
            z-index: 4;
        }

        /* Título de la sección */
        .categorias-section > h2 {
            margin-bottom: 50px;
            color: #2c2c2c;
            font-size: 2.2rem;
            position: relative;
            z-index: 2;
        }
        .categorias-section > h2::after {
            content: '';
            display: block;
            width: 50px; height: 3px;
            background: #95cfdb;
            border-radius: 2px;
            margin: 10px auto 0;
        }

        .grid-categorias {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        /* ── TARJETAS DE CATEGORÍA ─────────────────── */
        .categoria-card {
            position: relative;
            background: #ffffff;
            padding: 36px 24px 30px;
            border-radius: 18px;
            width: 280px;
            border: 2px solid #95cfdb;
            cursor: pointer;
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.4s;
        }

        /* Filete interior doble (marco arquitectónico) */
        .categoria-card::before {
            content: '';
            position: absolute;
            inset: 7px;
            border: 1px solid rgba(149,207,219,0.40);
            border-radius: 13px;
            pointer-events: none;
            z-index: 1;
            transition: border-color 0.4s, opacity 0.4s;
        }

        /* Sweep: color sube desde abajo */
        .card-fill {
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 0%;
            background-color: #95cfdb;
            transition: height 0.45s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 0;
            border-radius: 0 0 16px 16px;
        }

        /* ── Icono grande circular — estilo Tecleña ── */
        .cat-icon {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 80px; height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background-color: #e8f6f9;
            border: 2px solid #95cfdb;
            transition: background 0.35s, border-color 0.35s;
        }
        .cat-icon i {
            font-size: 2rem;
            color: #95cfdb;
            transition: color 0.35s;
        }

        .categoria-card h3,
        .categoria-card p,
        .categoria-card .btn-secundario {
            position: relative;
            z-index: 2;
            transition: color 0.35s ease, border-color 0.35s ease, background 0.35s ease;
        }
        .categoria-card h3 { margin-bottom:8px; color:#2c2c2c; font-size: 1.2rem; }
        .categoria-card p  { color:#666; font-size:0.95rem; line-height:1.5; }

        /* HOVER — sweep sube, todo se vuelve blanco */
        .categoria-card:hover .card-fill    { height: 100%; border-radius: 16px; }
        .categoria-card:hover               { transform: translateY(-8px); box-shadow: 0 14px 30px rgba(149,207,219,0.50); border-color: #5aaec0; }
        .categoria-card:hover::before       { border-color: rgba(255,255,255,0.45); }
        .categoria-card:hover .cat-icon     { background: rgba(255,255,255,0.25); border-color: rgba(255,255,255,0.6); }
        .categoria-card:hover .cat-icon i   { color: #ffffff; }
        .categoria-card:hover h3,
        .categoria-card:hover p             { color: #ffffff; }
        .categoria-card:hover .btn-secundario { border-color:#fff; color:#fff; background:rgba(255,255,255,0.18); }

        /* ── FOOTER ──────────────────────────────────── */
        /* footer: estilos completos en styles.css */
    </style>
</head>
<body>

<?php require_once 'includes/header.php'; ?>

<!-- BANNER -->
<a href="catalogo.php" class="hero-wrapper">
    <img src="assets/img/banner.png" alt="Banner Beni">
</a>

<!-- DESTACADO — tarjeta con hover celeste e imagen animada -->
<section class="destacado-section">
    <div class="destacado-card">

        <!-- Texto a la izquierda -->
        <div class="destacado-texto">
            <h2>Prueba nuestra especialidad</h2>
            <p>Semita 100% salvadoreña, hecha con la más alta calidad sin perder nuestra cultura.</p>
            <a href="catalogo.php" class="btn-primary">Ver Catálogo</a>
        </div>

        <!-- Imagen a la derecha: entra volando desde la derecha -->
        <div class="destacado-img-container">
            <img src="assets/img/imagen 3.png" alt="Producto Estrella Beni">
        </div>

    </div>
</section>

<!-- CATEGORÍAS — banda celeste con cúpula que rompe el layout -->
<section class="categorias-section">

    <h2>Nuestras Delicias</h2>

    <div class="grid-categorias">

        <!-- Pastelería -->
        <div class="categoria-card" onclick="location.href='catalogo.php?cat=pasteles'">
            <span class="card-fill"></span>
            <div class="cat-icon">
                <i class="fa-solid fa-cake-candles"></i>
            </div>
            <h3>Pastelería</h3>
            <p>Postres que endulzan tus días.</p>
            <a href="catalogo.php?cat=pasteles" class="btn-secundario">Ver opciones</a>
        </div>

        <!-- Panadería -->
        <div class="categoria-card" onclick="location.href='catalogo.php?cat=pan'">
            <span class="card-fill"></span>
            <div class="cat-icon">
                <i class="fa-solid fa-bread-slice"></i>
            </div>
            <h3>Panadería</h3>
            <p>Pan 100% artesanal, crujiente y recién horneado.</p>
            <a href="catalogo.php?cat=pan" class="btn-secundario">Ver opciones</a>
        </div>

        <!-- Bebidas -->
        <div class="categoria-card" onclick="location.href='catalogo.php?cat=bebidas'">
            <span class="card-fill"></span>
            <div class="cat-icon">
                <i class="fa-solid fa-mug-saucer"></i>
            </div>
            <h3>Bebidas</h3>
            <p>Frías o calientes, siempre llenas de sabor.</p>
            <a href="catalogo.php?cat=bebidas" class="btn-secundario">Ver opciones</a>
        </div>

    </div>

</section>

<?php require_once 'includes/footer.php'; ?>

<!-- ── JAVASCRIPT — animación al hacer scroll ─────────────────────────── -->
<script>
    // IntersectionObserver: dispara la animación cuando el elemento
    // entra al menos un 20% en el viewport (no al cargar la página)
    const imgContainer = document.querySelector('.destacado-img-container');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Pequeño delay para que se sienta más natural
                    setTimeout(() => {
                        imgContainer.classList.add('visible');
                    }, 500);
                    observer.unobserve(imgContainer); // solo una vez
                }
            });
        },
        { threshold: 0.2 }  // dispara cuando el 20% está visible
    );

    observer.observe(imgContainer);
</script>

</body>
</html>