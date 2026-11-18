<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Help Desk UPTECMS</title>
    <!-- Importamos FontAwesome para los íconos -->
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
            background: linear-gradient(rgba(0, 26, 51, 0.75), rgba(0, 26, 51, 0.85)), 
                        url("{{ asset('img/fondo1.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            position: relative;
            overflow: hidden;
        }

        /* Tarjeta principal con el mismo Glassmorphism del Login */
        .register-card {
            position: relative;
            width: 400px;
            padding: 40px 35px 35px 35px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            text-align: center;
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

        /* Grupos de Inputs idénticos al Login */
        .input-group {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            margin-bottom: 15px;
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

        /* Botón de Registro */
        .btn-register {
            width: 100%;
            height: 50px;
            background: #002142;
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
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #ff6600; /* Naranja institucional en hover */
        }

        .btn-register:active {
            transform: scale(0.98);
        }

        /* Enlace para volver al login */
        .login-link {
            margin-top: 20px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.85);
        }

        .login-link a {
            color: #ff6600;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.2s;
        }

        .login-link a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Alertas de error */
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

    <div class="register-card">
        <div class="welcome-text">
            REGISTRO DE USUARIO
        </div>

        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <!-- Nombre -->
            <div class="input-group">
                <div class="input-icon">
                    <i class="fa-solid fa-user"></i>
                </div>
                <input type="text" name="name" class="input-field" placeholder="Nombre completo" required value="{{ old('name') }}">
            </div>

            <!-- Email -->
            <div class="input-group">
                <div class="input-icon">
                    <i class="fa-solid fa-envelope"></i>
                </div>
                <input type="email" name="email" class="input-field" placeholder="Correo Institucional" required value="{{ old('email') }}">
            </div>

            <!-- Contraseña -->
            <div class="input-group">
                <div class="input-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password" class="input-field" placeholder="Contraseña (mín. 6 caracteres)" required>
            </div>

            <!-- Confirmar Contraseña -->
            <div class="input-group">
                <div class="input-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <input type="password" name="password_confirmation" class="input-field" placeholder="Confirmar Contraseña" required>
            </div>

            <!-- Botón -->
            <button type="submit" class="btn-register">Registrarse</button>

            <!-- Volver al login -->
            <div class="login-link">
                ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
            </div>
        </form>
    </div>

</body>
</html>