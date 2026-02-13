<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulario y Contacto - pArtY time</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        background: linear-gradient(rgba(0,0,0,0.03), rgba(0,0,0,0.03)), #f9f7f7;
        font-family: 'Poppins', sans-serif;
    }

    section.container {
        max-width: 1200px;
    }

    .card-custom {
        border-radius: 25px;
        box-shadow: 0 15px 45px rgba(0,0,0,0.15);
        padding: 40px 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
    }

    .card-custom:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 60px rgba(0,0,0,0.2);
    }

    h4, h5 {
        font-weight: 600;
    }

    p.text-muted {
        font-size: 0.95rem;
    }

    input.form-control, select.form-select, textarea.form-control {
        border-radius: 12px;
        border: 1px solid #ddd;
        transition: 0.3s;
    }

    input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
        border-color: #ff2ba5;
        box-shadow: 0 0 10px rgba(255,43,165,0.2);
        outline: none;
    }

    button.btn-primary-custom {
        background: linear-gradient(90deg,#ff2ba5,#ff7ec1);
        color: white;
        border-radius: 12px;
        font-weight: 500;
        padding: 14px 25px;
        width: 100%;
        transition: 0.3s;
        border: none;
        box-shadow: 0 6px 20px rgba(255,43,165,0.4);
    }

    button.btn-primary-custom:hover {
        background: linear-gradient(90deg,#ff0a8c,#ff65a0);
        box-shadow: 0 10px 25px rgba(255,43,165,0.5);
        transform: translateY(-2px);
    }

    .info-card {
        border-radius: 25px;
        box-shadow: 0 12px 35px rgba(0,0,0,0.1);
        padding: 30px 25px;
        background: #fff;
        margin-bottom: 25px;
        transition: 0.3s;
    }

    .info-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }

    .highlight-card {
        border-radius: 25px;
        padding: 30px 25px;
        color: #fff;
        background: linear-gradient(135deg,#ff2ba5,#ff6ec7);
        box-shadow: 0 12px 35px rgba(255,43,165,0.3);
        transition: 0.3s;
    }

    .highlight-card ul {
        list-style: none;
        padding-left: 0;
        margin-top: 15px;
    }

    .highlight-card ul li {
        margin-bottom: 10px;
        position: relative;
        padding-left: 20px;
    }

    .highlight-card ul li::before {
        content: "✔";
        position: absolute;
        left: 0;
        color: #fff;
    }

    @media (max-width: 992px) {
        section.container {
            padding: 0 15px;
        }
    }

    @media (max-width: 576px) {
        .card-custom, .info-card, .highlight-card {
            padding: 25px 20px;
        }
    }
</style>
</head>
<body>

<section class="container my-5 py-4">
    <div class="row g-4 align-items-stretch">

        <!-- FORMULARIO -->
        <div class="col-lg-8">
            <div class="card-custom">
                <h4>Solicita una Cotización</h4>
                <p class="text-muted">Cuéntanos sobre tu evento y te enviaremos una propuesta personalizada</p>

                <form id="formCotizacion" method="POST" action="guardar.php">

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nombre Completo *</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Juan Pérez" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control" placeholder="juan@ejemplo.com" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Teléfono *</label>
                            <input type="text" name="telefono" class="form-control" placeholder="(555) 123-4567" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Fecha del Evento</label>
                            <input type="date" name="fecha_evento" class="form-control">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Servicio *</label>
                            <select name="servicio" class="form-select" required>
                                <option value="">Selecciona un servicio</option>
                                <option>Taquiza</option>
                                <option>Meseros</option>
                                <option>Mesas de Dulces</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Número de Invitados *</label>
                            <input type="number" name="invitados" class="form-control" placeholder="50" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Detalles Adicionales</label>
                        <textarea name="detalles" class="form-control" rows="3" style="resize:none;" placeholder="Cuéntanos más sobre tu evento..."></textarea>
                    </div>

                    <button type="submit" class="btn-primary-custom">Solicitar Cotización</button>

                </form>
            </div>
        </div>

        <!-- INFO -->
        <div class="col-lg-4 d-flex flex-column">

            <div class="info-card">
                <h5 class="fw-bold">Información de Contacto</h5>
                <p class="d-flex align-items-center mt-3">📞 <span class="ms-2">Teléfono<br><strong>(55 3017 3406)</strong></span></p>
                <p class="d-flex align-items-center">📧 <span class="ms-2">Email<br><strong>info@partytime.com</strong></span></p>
                <p class="d-flex align-items-center">📍 <span class="ms-2">Ubicación<br><strong>Servicio a toda la ciudad</strong></span></p>
            </div>

            <div class="highlight-card flex-grow-1">
                <h5 class="fw-bold">¿Por qué elegirnos?</h5>
                <ul class="mt-3">
                    <li>Buena experiencia</li>
                    <li>Personal altamente calificado</li>
                    <li>Ingredientes frescos y de calidad</li>
                </ul>
            </div>

        </div>

    </div>
</section>

<script>
document.getElementById('formCotizacion').addEventListener('submit', function(e) {
    e.preventDefault(); // Evita recargar la página

    const form = this;
    const data = new FormData(form);

    fetch('guardar.php', {
        method: 'POST',
        body: data
    })
    .then(res => res.text())
    .then(response => {
        alert(response);
        form.reset();
    })
    .catch(error => {
        alert('Ocurrió un error. Inténtalo de nuevo.');
        console.error(error);
    });
});
</script>

</body>
</html>
