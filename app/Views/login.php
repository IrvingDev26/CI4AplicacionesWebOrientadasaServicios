<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Acceso al Sistema</title>
    <meta name="description" content="Login del Sistema Web Orientado a Servicios">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <style {csp-style-nonce}>
        /* --- ESTILOS BASE (Mantenidos de CI4) --- */
        * { transition: background-color 300ms ease, color 300ms ease; box-sizing: border-box; }
        html, body {
            color: rgba(33, 37, 41, 1);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 16px;
            margin: 0;
            padding: 0;
            background-color: #f7f8f9; /* Fondo gris suave */
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- ESTILOS DEL LOGIN (Nuevos) --- */
        .login-wrapper {
            flex: 1; /* Ocupa el espacio disponible */
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            background-color: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            border-top: 5px solid #dd4814; /* Color naranja de CI4 */
        }

        .login-card h1 {
            margin-top: 0;
            color: #dd4814;
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: #dd4814;
            box-shadow: 0 0 0 3px rgba(221, 72, 20, 0.2);
            outline: none;
        }

        .btn-primary {
            display: block;
            width: 100%;
            padding: 0.8rem;
            background-color: #dd4814;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1.1rem;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #b0360f;
        }

        /* Alertas de error */
        .alert {
            padding: 10px;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 4px;
            margin-bottom: 15px;
            text-align: center;
            font-size: 0.9rem;
        }

        footer {
            background-color: rgba(221, 72, 20, .8);
            text-align: center;
            padding: 1rem;
            color: white;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">
        <h1>Iniciar Sesión</h1>

        <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert">
                <?= session()->getFlashdata('msg') ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('auth') ?>" method="post">

            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="admin@ejemplo.com" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            <a href="<?= url_to('formForget') ?>" style="color: #dd4814; text-decoration: none;">¿Olvidaste tu contraseña?</a>
        </p>
    </div>
</div>

<footer>
    <div class="environment">
        Environment: <?= ENVIRONMENT ?>
    </div>
    <div class="copyrights">
        &copy; <?= date('Y') ?> Aplicaciones Web Orientadas a Servicios.
    </div>
</footer>

</body>
</html>