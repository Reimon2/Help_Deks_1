<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Help Desk UPTECMS</title>
    <!-- Importamos FontAwesome para los íconos de los inputs -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            /* Carga tu imagen institucional de fondo con una capa oscura encima */
            background: linear-gradient(rgba(0, 26, 51, 0.75), rgba(0, 26, 51, 0.85)), 
                        url("{{ asset('img/fondo1.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
            overflow: hidden;
        }

        /* Contenedor principal de la tarjeta con efecto Glassmorphism Azul Institucional */
        .login-card {
            position: relative;
            width: 380px;
            padding: 75px 35px 35px 35px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        /* Contenedor del Logo de la Institución */
        .avatar-container {
            position: absolute;
            top: -55px;
            left: 50%;
            transform: translateX(-50%);
            width: 110px;
            height: 110px;
            background: #ffffff;
            border: 3px solid #ff6600; /* Borde naranja institucional */
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            padding: 5px;
            overflow: hidden;
        }

        /* Estilo para que la imagen del logo se adapte perfectamente */
        .avatar-container img {
            width: 90%;
            height: 90%;
            object-fit: contain;
        }

        .welcome-text {
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }

        /* Grupos de Inputs */
        .input-group {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            margin-bottom: 18px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.15);
        }

        .input-icon {
            width: 50px;
            height: 48px;
            background: rgba(0, 33, 66, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #002142;
            font-size: 16px;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
        }

        .input-field {
            flex: 1;
            height: 48px;
            border: none;
            outline: none;
            padding: 0 15px;
            font-size: 14px;
            color: #111;
            background: transparent;
        }

        .input-field::placeholder {
            color: #666;
        }

        /* Opciones extras (Remember me y Forgot password) */
        .extra-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .remember-me input {
            accent-color: #ff6600;
            cursor: pointer;
        }

        .forgot-pass {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-pass:hover {
            color: #ff6600; /* Cambio a naranja institucional al pasar el mouse */
            text-decoration: underline;
        }

        /* Botón de Login con Azul Marino y transición Naranja */
        .btn-login {
            width: 100%;
            height: 50px;
            background: #002142; /* Azul oscuro institucional */
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s, transform 0.1s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }

        .btn-login:hover {
            background: #ff6600; /* Cambia a naranja al hacer hover */
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        /* Estilo para el enlace de registro */
        .register-link {
            margin-top: 20px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
        }

        .register-link a {
            color: #ff6600; /* Naranja institucional para destacar */
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }

        .register-link a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Alertas de error de Laravel */
        .error-message {
            background: rgba(220, 53, 69, 0.25);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ffcccc;
            padding: 10px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 15px;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Círculo que ahora contiene el logo oficial cargado desde public/img/logo.png -->
        <div class="avatar-container">
            <img src="{{ asset('img/logo.png') }}" alt="Logo UPTECMS">
        </div>

        <div class="welcome-text">
            HELP DESK - UPTECMS
        </div>

        <!-- Formulario apuntando al controlador -->
        <form action="{{ route('login') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="error-message">
                    <i class="fa-solid fa-circle-exclamation"></i> Las credenciales no coinciden.
                </div>
            @endif

            <!-- Input de Email -->
            <div class="input-group">
                <div class="input-icon">
                    <i class="fa-solid fa-user"></i>
                </div>
                <input type="email" name="email" class="input-field" placeholder="Correo Institucional" required value="{{ old('email') }}">
            </div>

            <!-- Input de Password -->
            <div class="input-group">
                <div class="input-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password" class="input-field" placeholder="Contraseña" required>
            </div>

            <!-- Recordarme y Olvidó contraseña -->
            <div class="extra-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Recordarme
                </label>
                <a href="#" class="forgot-pass">¿Olvidaste tu contraseña?</a>
            </div>

            <!-- Botón de Envío -->
            <button type="submit" class="btn-login">Ingresar</button>

            <!-- Enlace / Botón para Registrarse (Usuario Normal) -->
            <div class="register-link">
                ¿No tienes una cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
            </div>
        </form>
    </div>

</body>
</html>