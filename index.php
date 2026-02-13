<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>pArtY time</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('fondo.jpg') no-repeat center center/cover;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .content {
        position: relative;
        z-index: 2;
        max-width: 720px;
        padding: 50px 45px;
        text-align: center;
        background: rgba(255, 255, 255, 0.95);
        border-radius: 30px;
        box-shadow: 0 15px 45px rgba(0,0,0,0.25);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .content:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.35);
    }

    .content img {
        width: 280px;
        max-width: 100%;
        margin-bottom: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .content img:hover {
        transform: scale(1.05);
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    }

    h1 {
        font-size: 3rem;
        font-weight: 600;
        margin-bottom: 15px;
        background: linear-gradient(90deg, #ff2ba5, #ff7ec1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    p {
        font-size: 1.15rem;
        margin-bottom: 35px;
        color: #333;
        line-height: 1.6;
    }

    .btns {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .btn {
        text-decoration: none;
        display: inline-block;
        padding: 14px 32px;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: 0.3s;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .primary {
        background: linear-gradient(90deg, #ff2ba5, #ff7ec1);
        color: white;
        box-shadow: 0 6px 20px rgba(255,43,165,0.4);
    }

    .primary:hover {
        background: linear-gradient(90deg, #ff0a8c, #ff65a0);
        box-shadow: 0 10px 25px rgba(255,43,165,0.5);
        transform: translateY(-3px);
    }

    .secondary {
        background: #fff;
        color: #ff2ba5;
        border: 2px solid #ff2ba5;
        box-shadow: 0 5px 15px rgba(255,43,165,0.2);
    }

    .secondary:hover {
        background: #ff2ba5;
        color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255,43,165,0.4);
    }

    @media (max-width: 768px) {
        .content {
            padding: 35px 25px;
        }

        h1 {
            font-size: 2.4rem;
        }

        p {
            font-size: 1rem;
        }
    }
</style>
</head>
<body>

<div class="content">
    <img src="img/party.jpg" alt="Imagen de fiesta">

    <h1>pArtY time</h1>

    <p>
        Hacemos que tus eventos sean inolvidables con los mejores servicios de catering,
        meseros profesionales y mesas de dulces espectaculares.
    </p>

    <div class="btns">
        <a href="cotizacion.php" class="btn primary">Cotiza tu Evento</a>
        <a href="services.php" class="btn secondary">Ver Servicios</a>
    </div>
</div>

</body>
</html>
