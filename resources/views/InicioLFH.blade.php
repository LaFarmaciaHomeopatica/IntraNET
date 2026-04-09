<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - La Farmacia Homeopática</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --azul-corporativo: #1e3a8a;
            --azul-fondo: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--azul-fondo);
            min-height: 100vh;
            margin: 0;
            color: white;
            padding-top: 220px;
        }

        header {
            background-color: #ffffff;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            padding: 40px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
        }

        .header-title {
            margin: 0;
            font-weight: 700;
            font-size: 3.5rem;
            letter-spacing: -1px;
            color: var(--azul-corporativo);
            text-align: center;
        }

        .cross-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cross-big {
            font-size: 3rem;
            color: var(--azul-corporativo);
        }

        .cross-small {
            font-size: 1.5rem;
            color: #60a5fa;
        }

        .main-container {
            padding: 20px;
            /* Limitamos el ancho máximo para que el 2x2 se vea mejor */
            max-width: 1000px;
            margin: 0 auto;
        }

        .menu-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            cursor: pointer;
        }

        .menu-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .icon-box {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ffffff;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .card-desc {
            font-size: 0.9rem;
            opacity: 0.8;
            font-weight: 300;
        }

        .fade-in-up {
            animation: fadeInUp 0.8s ease backwards;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .header-title { font-size: 2rem; }
            header { padding: 20px 0; }
            body { padding-top: 160px; }
        }
    </style>
</head>

<body>

    <header>
        <div class="container">
            <div class="header-content">
                <h1 class="header-title">La Farmacia Homeopática</h1>
                <div class="cross-container">
                    <i class="fas fa-plus cross-small"></i>
                    <i class="fas fa-plus cross-big"></i>
                </div>
            </div>
        </div>
    </header>

    <div class="container main-container">
        <div class="row g-4 justify-content-center row-cols-1 row-cols-md-2 fade-in-up" style="animation-delay: 0.2s;">

            <div class="col" style="max-width: 450px;">
                <a href="https://lib.bibliotecalfh.com" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
                    <div class="menu-card">
                        <div class="icon-box"><i class="fas fa-book-medical"></i></div>
                        <div class="card-title">Biblioteca</div>
                        <div class="card-desc">Información detallada de productos.</div>
                    </div>
                </a>
            </div>

            <div class="col" style="max-width: 450px;">
                <a href="https://testmensajeros.bibliotecalfh.com" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
                    <div class="menu-card">
                        <div class="icon-box"><i class="fas fa-truck-fast"></i></div>
                        <div class="card-title">Mensajeros</div>
                        <div class="card-desc">Disponibilidad, rutas y tiempos.</div>
                    </div>
                </a>
            </div>

            <div class="col" style="max-width: 450px;">
                <a href="https://pausas.bibliotecalfh.com" target="_blank" rel="noopener noreferrer" style="text-decoration: none;">
                    <div class="menu-card">
                        <div class="icon-box"><i class="fas fa-person-walking"></i></div>
                        <div class="card-title">Pactivas</div>
                        <div class="card-desc">Pausas activas y bienestar.</div>
                    </div>
                </a>
            </div>

            <div class="col" style="max-width: 450px;">
                <div class="menu-card">
                    <div class="icon-box"><i class="fas fa-clipboard-check"></i></div>
                    <div class="card-title">SGC</div>
                    <div class="card-desc">por realizar.</div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>