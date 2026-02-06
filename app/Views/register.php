<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Simple</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <style {csp-style-nonce}>
        /* --- ESTILOS VISUALES (Mismo diseño profesional) --- */
        * { transition: background-color 300ms ease, color 300ms ease; box-sizing: border-box; }
        html, body {
            color: rgba(33, 37, 41, 1);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
            font-size: 16px;
            margin: 0;
            padding: 0;
            background-color: #f7f8f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .register-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-card {
            background-color: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            border-top: 5px solid #dd4814;
        }

        .register-card h1 {
            margin-top: 0;
            color: #dd4814;
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.4rem;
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
            margin-top: 1rem;
        }

        .btn-primary:hover {
            background-color: #b0360f;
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

<div class="register-wrapper">
    <div class="register-card">
        <h1>Crear Cuenta</h1>
        <p class="subtitle">Registro de Usuario</p>

        <form action="" method="post">

            <div class="form-group">
                <label for="name">Nombre Completo</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <button type="submit" class="btn-primary">Registrarse</button>
        </form>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            <a href="/login" style="color: #dd4814; text-decoration: none;">Ir al Login</a>
        </p>
    </div>
</div>

<footer>
    <div class="copyrights">&copy; 2024 Aplicaciones Web.</div>
</footer>

</body>
</html>