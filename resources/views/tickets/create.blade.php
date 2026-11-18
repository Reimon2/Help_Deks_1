<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Ticket - Help Desk UPTECMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url("{{ asset('img/fondo1.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .form-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .header { text-align: center; margin-bottom: 25px; }
        .logo-box { background: white; padding: 10px; border-radius: 16px; width: 80px; margin: 0 auto 10px auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .logo-box img { width: 100%; height: auto; }
        .header h2 { font-size: 22px; color: #002142; font-weight: 800; }
        .header p { font-size: 13px; color: #64748b; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 6px; text-transform: uppercase; }
        .form-control {
            width: 100%; padding: 12px 15px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; transition: border-color 0.2s;
        }
        .form-control:focus { border-color: #ff6600; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

        .btn-submit {
            width: 100%; background: #ff6600; color: white; border: none; padding: 14px; border-radius: 12px; font-weight: 800; font-size: 15px; cursor: pointer; transition: background 0.2s; margin-top: 10px;
        }
        .btn-submit:hover { background: #e05b00; }
        .alert-success { background: #dcfce7; color: #15803d; padding: 12px; border-radius: 10px; font-size: 13px; margin-bottom: 20px; text-align: center; font-weight: 700; }
    </style>
</head>
<body>

    <div class="form-card">
        <div class="header">
            <div class="logo-box">
                <img src="{{ asset('img/logo.png') }}" alt="UPTECMS">
            </div>
            <h2>Solicitud de Soporte Técnico</h2>
            <p>Complete todos los campos para generar su ticket de atención.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <!-- El atributo 'required' obliga al navegador a no enviar el formulario si falta algún dato -->
        <form action="{{ route('tickets.storePublic') }}" method="POST">
            @csrf
            
            <div class="grid-2">
                <div class="form-group">
                    <label>Nombres *</label>
                    <input type="text" name="nombres" class="form-control" placeholder="Ej. Juan" required>
                </div>
                <div class="form-group">
                    <label>Apellidos *</label>
                    <input type="text" name="apellidos" class="form-control" placeholder="Ej. Medina" required>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label>Correo Electrónico *</label>
                    <input type="email" name="correo" class="form-control" placeholder="usuario@upt.edu.ve" required>
                </div>
                <div class="form-group">
                    <label>Ubicación / Departamento *</label>
                    <input type="text" name="departamento" class="form-control" placeholder="Ej. Salud / Informática" required>
                </div>
            </div>

            <div class="form-group">
                <label>Categoría de la Falla *</label>
                <select name="categoria" class="form-control" required>
                    <option value="">-- Seleccione una categoría --</option>
                    <option value="Hardware">Hardware (Equipos, Pantallas, Teclados)</option>
                    <option value="Software">Software (Sistemas, Programas, Redes)</option>
                    <option value="Mantenimiento">Mantenimiento Preventivo</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>

            <div class="form-group">
                <label>Descripción Detallada del Problema *</label>
                <textarea name="descripcion" class="form-control" rows="4" placeholder="Explique brevemente qué falla presenta el equipo..." required></textarea>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-paper-plane"></i> ENVIAR TICKET DE SOPORTE
            </button>
        </form>
    </div>

</body>
</html>