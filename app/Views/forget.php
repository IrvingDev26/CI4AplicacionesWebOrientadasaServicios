<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">

    <style {csp-style-nonce}>
        /* --- ESTILOS VISUALES (Idénticos al Login/Registro) --- */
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

        .auth-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .auth-card {
            background-color: white;
            padding: 2.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px; /* Tamaño intermedio */
            border-top: 5px solid #dd4814;
        }

        .auth-card h1 {
            margin-top: 0;
            color: #dd4814;
            text-align: center;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .description {
            text-align: center;
            color: #666;
            margin-bottom: 2rem;
            font-size: 0.95rem;
            line-height: 1.5;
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

        .back-link {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
            border-top: 1px solid #eee;
            padding-top: 20px;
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

<div class="auth-wrapper">
    <div class="auth-card">
        <h1>Recuperar Acceso</h1>

        <p class="description">
            Ingresa tu correo electrónico y te enviaremos un enlace seguro para restablecer tu contraseña.
        </p>

        <form action="" method="post">

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="ejemplo@correo.com" required>
            </div>

            <button type="submit" class="btn-primary">Enviar enlace de recuperación</button>
        </form>

        <div class="back-link">
            <a href="/login" style="color: #666; text-decoration: none;">
                ← Volver al inicio de sesión
            </a>
        </div>
    </div>
</div>

<footer>
    <div class="copyrights">&copy; 2024 Aplicaciones Web.</div>
</footer>

</body>
</html>