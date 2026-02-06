<!DOCTYPE html>
<html lang="es">

<head>
    <title>Geolocalización IP</title>
</head>

<body>

    <h1>Resultado de Geolocalización</h1>

    <?php if (!empty($error)): ?>
        <div style="color: red; border: 1px solid red; padding: 10px;">
            <h3>Ocurrió un problema</h3>
            <p><?= $error ?></p>
        </div>
    <?php elseif (!empty($resultado)): ?>
        <ul>
            <li><strong>IP Consultada:</strong> <?= $resultado->ip ?></li>
            <li><strong>Ciudad:</strong> <?= $resultado->city ?></li>
            <li><strong>Región:</strong> <?= $resultado->region ?></li>
            <li><strong>Zona horaria:</strong> <?= $resultado->timezone ?></li>
            <li><strong>País:</strong> <?= $resultado->country_name ?></li>
            <li><strong>Proveedor (ISP):</strong> <?= $resultado->org ?></li>
            <li><strong>Latitud/Longitud:</strong> <?= $resultado->latitude ?>, <?= $resultado->longitude ?></li>
        </ul>

        <!--<pre><?= print_r($resultado, true) ?></pre>-->
    <?php endif; ?>

</body>

</html>