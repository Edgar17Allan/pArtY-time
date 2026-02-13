<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'conexion.php';

// Consulta corregida con el nombre correcto del campo
$sql = "SELECT * FROM cotizaciones ORDER BY fecha_registro DESC";
$resultado = $conexion->query($sql);

if (!$resultado) {
    die("Error en la consulta: " . $conexion->error);
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cotizaciones - Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f7f7f7;
        font-family: 'Poppins', sans-serif;
    }

    .container-cotizaciones {
        max-width: 1200px;
        margin: 50px auto;
        padding: 30px;
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .container-cotizaciones:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.12);
    }

    h2 {
        font-size: 2.5rem;
        font-weight: 600;
        background: linear-gradient(90deg, #ff2ba5, #ff7ec1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-actualizar {
        background: linear-gradient(90deg, #ff2ba5, #ff7ec1);
        color: white;
        border: none;
        transition: 0.3s;
    }

    .btn-actualizar:hover {
        background: linear-gradient(90deg, #ff0a8c, #ff65a0);
        transform: translateY(-2px);
    }

    .btn-atendido {
        background: #28a745;
        color: white;
        border-radius: 6px;
        font-size: 0.85rem;
        transition: 0.3s;
    }

    .btn-atendido:hover {
        background: #218838;
        transform: translateY(-2px);
    }

    table {
        border-radius: 12px;
        overflow: hidden;
    }

    thead th {
        background: linear-gradient(90deg,#ff2ba5,#ff7ec1);
        color: white;
        border: none;
    }

    tbody tr:nth-child(even) {
        background: #fdf0f7;
    }

    tbody td, thead th {
        vertical-align: middle;
    }

    @media (max-width: 768px) {
        h2 {
            font-size: 2rem;
        }
    }
</style>
</head>

<body>

<div class="container container-cotizaciones">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2>Cotizaciones</h2>
        <div class="d-flex gap-2 flex-wrap">
            <button onclick="location.reload();" class="btn btn-actualizar">🔄 Actualizar</button>
            <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Fecha Evento</th>
                    <th>Servicio</th>
                    <th>Invitados</th>
                    <th>Detalles</th>
                    <th>Fecha Registro</th>
                    <th>Status</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['id']) ?></td>
                            <td><?= htmlspecialchars($fila['nombre']) ?></td>
                            <td><?= htmlspecialchars($fila['email']) ?></td>
                            <td><?= htmlspecialchars($fila['telefono']) ?></td>
                            <td><?= htmlspecialchars($fila['fecha_evento']) ?></td>
                            <td><?= htmlspecialchars($fila['servicio']) ?></td>
                            <td><?= htmlspecialchars($fila['invitados']) ?></td>
                            <td><?= htmlspecialchars($fila['detalles']) ?></td>
                            <td><?= htmlspecialchars($fila['fecha_registro']) ?></td>
                            <td>
                                <?php if ($fila['status'] === 'Pendiente'): ?>
                                    <span class="text-warning fw-semibold">Pendiente</span>
                                <?php else: ?>
                                    <span class="text-success fw-semibold">Atendido</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($fila['status'] === 'Pendiente'): ?>
                                    <form method="post" action="actualizar_status_cotizacion.php" style="margin:0;">
                                        <input type="hidden" name="id" value="<?= $fila['id'] ?>">
                                        <button type="submit" class="btn btn-atendido">Marcar como Atendido</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-success">✔</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" class="text-center fw-semibold">No hay cotizaciones registradas</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>

<?php $conexion->close(); ?>
