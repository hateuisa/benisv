<!-- NAVBAR -->

<nav class="navbar">
    <div class="logo">
        <a href="index.php">
            <img src="assets/img/imagen 1.png" alt="Logo Beni">
        </a>
    </div>
    <ul class="nav-links">
        <li><a href="index.php">Inicio</a></li>
        <li><a href="catalogo.php">Catálogo</a></li>
        <li><a href="pedidos.php">Pedidos</a></li>
        <li><a href="nosotros.php">Nosotros</a></li>
    </ul>
    <a href="pedidos.php" class="btn-carrito" title="Ver carrito">
        <i class="fa-solid fa-cart-shopping"></i>

        <span>Carrito</span>
        <style>/* ── BOTÓN CARRITO ───────────────────────────── */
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
        </style>


    </a>

</nav>
