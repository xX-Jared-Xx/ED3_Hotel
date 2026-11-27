<?php

$portada = [
    "institucion" => "Universidad Politécnica del Estado de Morelos (UPEMOR)",
    "carrera"     => "Ingeniería en Tecnologías de la Información e Innovación Digital",
    "asignatura"  => "Aplicaciones Web - Unidad 3: Desarrollo del Back-end",
    "profesora"   => "Nancy Zuñiga E.",
    "integrantes" => [
        "Hernandez Delgado Angel Eden",
        "Martinez Castro Elias Jared",
        "Tiburcio Campusano Gabriel",
    ],
    "repositorio" => "https://github.com/xX-Jared-Xx/ED3_Hotel.git",
];
$baseUrl = base_url();
?>
<!-- Banner Hero / Reservaciones -->
<section id="reservaciones-abiertas" class="hero-section text-white text-center py-5 position-relative overflow-hidden">
    <div class="container py-4 position-relative z-1">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark fs-6 mb-3 fw-bold px-3 py-2 rounded-pill">Reservaciones Abiertas</span>
                <h2 class="display-5 fw-bold mb-3 text-white">Bienvenido al Hotel GATEtorade</h2>
                <p class="lead mb-4">Descansa en la ciudad. Consulta nuestras habitaciones, promociones y planea tu estancia 2026-2027.</p>
                <a href="<?=$baseUrl?>/habitaciones/main" class="btn btn-warning btn-lg fw-bold px-4 shadow">Ver habitaciones <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
    <div class="hero-bg-overlay"></div>
</section>

<?php require_once(BASE_PATH . "/view/metricas.php"); ?>

<!-- Presentación del hotel y accesos rápidos -->
<section id="institucion" class="py-5 bg-white">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold mb-2">Nuestro Hotel</h2>
            <p class="text-muted">Hotel GATErodae es un hotel boutique en Cuernavaca, Morelos, pensado para quienes buscan comodidad, jardines y atención cercana. Este sistema permite consultar las habitaciones y administrar reservaciones y usuarios.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-primary text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-bed fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Habitaciones</h3>
                        <p class="text-muted small">Sencillas, dobles, familiares y suites con precio por noche.</p>
                        <a href="<?=$baseUrl?>/habitaciones/main" class="btn btn-outline-primary btn-sm mt-2">Consultar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-success text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-tags fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Promociones</h3>
                        <p class="text-muted small">Paquetes de fin de semana, familiares y estancias largas.</p>
                        <a href="<?=$baseUrl?>/promociones" class="btn btn-outline-success btn-sm mt-2">Ver paquetes</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                    <div class="card-body p-4">
                        <div class="bg-info text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-calendar-check fs-4"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Reservaciones</h3>
                        <p class="text-muted small">Gestión de reservaciones para el personal autorizado.</p>
                        <?php if(is_logged()){ ?>
                            <a href="<?=$baseUrl?>/reservaciones/main" class="btn btn-outline-info btn-sm mt-2">Administrar</a>
                        <?php }else{ ?>
                            <a href="<?=$baseUrl?>/user/login" class="btn btn-outline-info btn-sm mt-2">Iniciar sesión</a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Portada digital del proyecto -->
<section id="portada" class="py-5 bg-light border-top">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="h4 fw-bold mb-3"><i class="fa-solid fa-laptop-code me-2 text-primary"></i>Portada del proyecto</h2>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Institución</dt>
                            <dd class="col-sm-8"><?=e($portada["institucion"])?></dd>
                            <dt class="col-sm-4">Carrera</dt>
                            <dd class="col-sm-8"><?=e($portada["carrera"])?></dd>
                            <dt class="col-sm-4">Asignatura</dt>
                            <dd class="col-sm-8"><?=e($portada["asignatura"])?></dd>
                            <dt class="col-sm-4">Profesora</dt>
                            <dd class="col-sm-8"><?=e($portada["profesora"])?></dd>
                            <dt class="col-sm-4">Integrantes</dt>
                            <dd class="col-sm-8">
                                <ul class="list-unstyled mb-0">
                                    <?php foreach($portada["integrantes"] as $integrante){ ?>
                                        <li><i class="fa-solid fa-user me-2 text-primary"></i><?=e($integrante)?></li>
                                    <?php } ?>
                                </ul>
                            </dd>
                            <dt class="col-sm-4">Repositorio</dt>
                            <dd class="col-sm-8"><a href="<?=e($portada["repositorio"])?>" target="_blank" rel="noopener"><i class="fa-brands fa-github me-1"></i><?=e($portada["repositorio"])?></a></dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

