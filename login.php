<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Iniciar Sesión - pArtY time</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        min-height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)), url('fondo.jpg') no-repeat center center/cover;
    }

    .card-login {
        width: 100%;
        max-width: 420px;
        padding: 40px 30px;
        border-radius: 25px;
        background: rgba(255,255,255,0.95);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-login:hover {
        transform: translateY(-3px);
        box-shadow: 0 25px 50px rgba(0,0,0,0.2);
    }

    .title {
        font-size: 2.4rem;
        font-weight: 700;
        background: linear-gradient(90deg, #ff2ba5, #ff7ec1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .card-login p {
        color: #555;
    }

    .form-control {
        border-radius: 12px;
        padding: 12px;
        border: 1px solid #ddd;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: #ff2ba5;
        box-shadow: 0 0 8px rgba(255,43,165,0.3);
    }

    .btn-login {
        width: 100%;
        padding: 12px;
        font-weight: 600;
        border-radius: 12px;
        border: none;
        background: linear-gradient(90deg, #ff2ba5, #ff7ec1);
        color: white;
        transition: 0.3s;
    }

    .btn-login:hover {
        background: linear-gradient(90deg, #ff0a8c, #ff65a0);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255,43,165,0.4);
    }

    .back-link {
        color: #777;
        transition: 0.3s;
        text-decoration: none;
    }

    .back-link:hover {
        color: #ff2ba5;
        text-decoration: underline;
    }
</style>
</head>

<body>

<div class="card card-login">
    <div class="text-center mb-4">
        <h2 class="title">Iniciar Sesión</h2>
        <p class="text-muted">Accede para ver las cotizaciones</p>
    </div>

    <form method="POST" action="login_procesar.php">

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-login">Ingresar</button>

        <div class="mt-3 text-center">
            <a href="index.php" class="back-link">← Volver al inicio</a>
        </div>
    </form>
</div>

</body>
</html>
