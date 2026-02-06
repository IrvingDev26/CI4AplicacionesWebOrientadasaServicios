<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Geolocation Service | CI4</title>
    <meta name="description" content="Geolocation API Service">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('images/favicon.png') ?>">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('public/css/geolocation.css') ?>">
</head>

<body>

    <body>

        <div class="main-container">
            <!-- Left Panel: Info -->
            <div class="card-panel">
                <div class="header-section">
                    <h1>GeoLocation</h1>
                    <p>Información de tu conexión.</p>
                </div>

                <div id="loading-msg" class="loading-overlay">
                    Detectando ubicación...
                </div>

                <div id="resultado-container" style="display:none;" class="data-grid">
                    <div class="data-item" style="grid-column: 1 / -1;">
                        <h3>Dirección IP</h3>
                        <p id="ip">---</p>
                    </div>
                    <div class="data-item">
                        <h3>Ciudad</h3>
                        <p id="city">---</p>
                    </div>
                    <div class="data-item">
                        <h3>Región</h3>
                        <p id="region">---</p>
                    </div>
                    <div class="data-item">
                        <h3>País</h3>
                        <p id="pais">---</p>
                    </div>
                    <div class="data-item">
                        <h3>ISP</h3>
                        <p id="isp">---</p>
                    </div>
                    <div class="data-item" style="grid-column: 1 / -1;">
                        <h3>Coordenadas</h3>
                        <p><span id="latitud">0.00</span>, <span id="longitud">0.00</span></p>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Map -->
            <div class="map-container">
                <div id="map"></div>
            </div>
        </div>

        <!-- Scripts -->
        <script>
            var geolocationUrl = '<?= base_url("services/geolocation") ?>';
        </script>
        <script src="<?= base_url('public/js/jquery-4.0.0.min.js') ?>"></script>

        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

        <script src="<?= base_url('public/js/geolocation.js') ?>"></script>

    </body>

</html>