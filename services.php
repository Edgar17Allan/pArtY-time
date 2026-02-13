<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tu CSS -->
    <link rel="stylesheet" href="services.css">
</head>

<body style="background:#f9f7f7;">

    <section class="container my-5 py-4">
        <div class="row g-4 align-items-stretch justify-content-center">

            <div class="col-12 text-start mb-3">
                <button class="btn btn-light" onclick="window.location.href='index.html'">
                    ⬅ Regresar
                </button>
            </div>

            <div class="col-md-11">

    <!-- Servicio -->
    <div class="card servicio-card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="row g-0 align-items-center">

            <div class="col-md-7">
                <div class="card-body">
                    <span class="badge rounded-circle mb-3 icono-servicio">🍽️</span>
                    <h5 class="fw-bold titulo-contorno">Taquiza</h5>
                    <p class="texto-servicio">
                        Deliciosos tacos con una gran variedad de guisados preparados al momento.
                    </p>
                    <ul class="lista-servicio">
                        <li>Variedad de guisados tradicionales</li>
                        <li>Salsas y guarniciones incluidas</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-5 servicio-img-wrapper">
                <img src="img/taquizaportada.jpeg" class="servicio-img" alt="Taquiza">
            </div>

        </div>
    </div>
            <!-- Carrusel -->
    <div id="carouselTaquiza" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="2000">
        <div class="carousel-inner rounded-4 shadow-sm">

            <div class="carousel-item active">
                <img src="img/taquiza1.jpeg" class="d-block w-100" alt="Imagen 1">
            </div>

            <div class="carousel-item">
                <img src="img/taquiza2.jpeg" class="d-block w-100" alt="Imagen 2">
            </div>

            <div class="carousel-item">
                <img src="img/taquiza3.jpeg" class="d-block w-100" alt="Imagen 3">
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselTaquiza" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselTaquiza" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

</div>


            <!-- Servicio 2 -->
            <div class="col-md-11">
                <div class="card servicio-card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-7">
                            <div class="card-body">
                                <span class="badge rounded-circle mb-3 icono-servicio">👥</span>
                                <h5 class="fw-bold titulo-contorno">Servicio de Meseros</h5>
                                <p class="texto-servicio">
                                    Personal profesional capacitado para atender a tus invitados.
                                </p>
                                <ul class="lista-servicio">
                                    <li>Meseros uniformados</li>
                                    <li>Atención personalizada</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-5 servicio-img-wrapper">
                            <img src="Img/meserosportada.jpeg" class="servicio-img" alt="Meseros">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carrusel automático cada 2 segundos -->
            <div id="carouselMeseros" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/meseros1jpeg" class="d-block w-100 rounded-4" alt="Imagen 1">
                    </div>
                    <div class="carousel-item">
                        <img src="img/meseros2.jpeg" class="d-block w-100 rounded-4" alt="Imagen 2">
                    </div>
                    <div class="carousel-item">
                        <img src="img/meseros3.jpeg" class="d-block w-100 rounded-4" alt="Imagen 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselMeseros" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselMeseros" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
            <!-- Servicio 3 -->
            <div class="col-md-11">
                <div class="card servicio-card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-7">
                            <div class="card-body">
                                <span class="badge rounded-circle mb-3 icono-servicio">🍬</span>
                                <h5 class="fw-bold titulo-contorno">Mesas de Dulces</h5>
                                <p class="texto-servicio">
                                    Mesas temáticas decoradas con una gran variedad de dulces.
                                </p>
                                <ul class="lista-servicio">
                                    <li>Decoración personalizada</li>
                                    <li>Amplia variedad de dulces</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-5 servicio-img-wrapper">
                            <img src="img/mesadulces1.jpeg" class="servicio-img" alt="Dulces">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Carrusel automático cada 2 segundos -->
            <div id="carouselDulces" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/mesasdulce2.jpeg" class="d-block w-100 rounded-4" alt="Imagen 1">
                    </div>
                    <div class="carousel-item">
                        <img src="img/mesadulce3.jpeg" class="d-block w-100 rounded-4" alt="Imagen 2">
                    </div>
                    <div class="carousel-item">
                        <img src="img/mesadulce4.jpeg" class="d-block w-100 rounded-4" alt="Imagen 3">
                    </div>
                    <div class="carousel-item">
                        <img src="img/mesadulce5.jpeg" class="d-block w-100 rounded-4" alt="Imagen 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDulces" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselDulces" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>

         <!-- Card Servicio -->
    <div class="card servicio-card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <div class="row g-0 align-items-center">

            <div class="col-md-7">
                <div class="card-body">
                    <span class="badge rounded-circle mb-3 icono-servicio">📑</span>
                    <h5 class="fw-bold titulo-contorno">Referencias</h5>
                    <p class="texto-servicio">
                        Estas son algunas referencias de los eventos.
                    </p>
                    <ul class="lista-servicio">
                        <li>Diseños unicos y personalizados por el cliente</li>
                        <li>Calidad y satisfaccion del los clientes</li>
                    </ul>
                </div>
            </div>

            <!-- Carrusel automático cada 2 segundos -->
            <div id="carouselDulces" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="img/referencia1.jpeg" class="d-block w-100 rounded-4" alt="Imagen 1">
                    </div>
                    <div class="carousel-item">
                        <img src="img/referencia2.jpeg" class="d-block w-100 rounded-4" alt="Imagen 2">
                    </div>
                    <div class="carousel-item">
                        <img src="img/referencia3.jpeg" class="d-block w-100 rounded-4" alt="Imagen 3">
                    </div>
                    <div class="carousel-item">
                        <img src="img/referencia4.jpeg" class="d-block w-100 rounded-4" alt="Imagen 3">
                    </div>
                    <div class="carousel-item">
                        <img src="img/referencia5.jpeg" class="d-block w-100 rounded-4" alt="Imagen 3">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselDulces" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselDulces" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </div>


    </section>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</html>