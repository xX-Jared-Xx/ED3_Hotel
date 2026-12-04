<?php
//Ícono y color según la categoría del servicio
$serviceStyle = [
    "Spa"             => ["bg-success", "fa-spa", "success"],
    "Restaurante"     => ["bg-danger", "fa-utensils", "danger"],
    "Transporte"      => ["bg-primary", "fa-van-shuttle", "primary"],
    "Entretenimiento" => ["bg-warning", "fa-masks-theater", "warning"],
    "Lavandería"      => ["bg-info", "fa-shirt", "info"],
];
$baseUrl = base_url();
?>
<!-- Main Servicios -->
<section id="servicios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Servicios</h2>
            <p class="text-muted">Conoce los servicios adicionales que ofrece el hotel y sus tarifas</p>
             <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar servicio (ej. Spa)..." aria-label="Filtrar servicios">
                </div>
                <?php if(is_logged()){ ?>
                <div class="col-md-3">
                    <a href="<?=$baseUrl?>/servicios/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo servicio</a>
                </div>
                <?php } ?>
                <div class="col-md-12">
                    <!-- Sección de errores -->
                    <?php foreach($errors as $error){ ?>
                        <div class="alert alert-danger mt-3 mb-0" role="alert"><?=e($error)?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="row g-4" id="items-list">
            <?php
            foreach($listService as $service){
                [$bg, $icon, $color] = $serviceStyle[$service->getCategory()] ?? ["bg-secondary", "fa-concierge-bell", "secondary"];
            ?>
                <div class="col-md-4 item-card" data-nombre="<?=e($service->getName() . ' ' . $service->getCategory())?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="<?=$bg?> text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fa-solid <?=$icon?> fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-1"><?=e($service->getName())?></h3>
                            <span class="badge bg-<?=$color?> <?=$color === 'warning' ? 'text-dark' : ''?> mb-2"><?=e($service->getCategory())?></span>
                            <p class="text-muted small mb-2"><?=e($service->getDescription())?></p>
                            <p class="mb-1">
                                <?php if($service->getAvailable() === 1){ ?>
                                    <span class="badge bg-success">Disponible</span>
                                <?php }else{ ?>
                                    <span class="badge bg-secondary">No disponible</span>
                                <?php } ?>
                            </p>
                            <p class="fw-bold fs-5 mb-3"><?=$service->getPrice() > 0 ? '$' . number_format($service->getPrice(), 2) . ' <small class="text-muted fs-6">MXN</small>' : 'Cortesía'?></p>

                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-item-info"
                                    data-item="<?=e($service->getName())?>"
                                    data-detalle="Categoría: <?=e($service->getCategory())?> | Precio: $<?=number_format($service->getPrice(), 2)?> MXN | <?=$service->getAvailable() === 1 ? 'Disponible' : 'No disponible'?>">Ver</button>
                                <?php if(is_logged()){ ?>
                                <form method="post" action="<?=$baseUrl?>/servicios/edit">
                                    <input type="hidden" name="id" value="<?=$service->getId()?>">
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                </form>
                                <form method="post" action="<?=$baseUrl?>/servicios/delete" data-confirm="¿Eliminar el servicio «<?=e($service->getName())?>»?">
                                    <input type="hidden" name="id" value="<?=$service->getId()?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>
