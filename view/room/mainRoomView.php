<?php
//Ícono y color según el tipo de habitación
$roomStyle = [
    "Sencilla" => ["bg-primary", "fa-bed", "primary"],
    "Doble"    => ["bg-success", "fa-bed", "success"],
    "Familiar" => ["bg-info",    "fa-people-roof", "info"],
    "Suite"    => ["bg-warning", "fa-crown", "warning"],
];
$baseUrl = base_url();
?>
<!-- Main Habitaciones -->
<section id="habitaciones" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Habitaciones</h2>
            <p class="text-muted">Conoce nuestras habitaciones, capacidades y tarifas por noche</p>
             <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar habitación (ej. Suite)..." aria-label="Filtrar habitaciones">
                </div>
                <?php if(is_logged()){ ?>
                <div class="col-md-3">
                    <a href="<?=$baseUrl?>/habitaciones/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nueva habitación</a>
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
            foreach($listRoom as $room){
                [$bg, $icon, $color] = $roomStyle[$room->getType()] ?? ["bg-secondary", "fa-bed", "secondary"];
            ?>
                <div class="col-md-4 item-card" data-nombre="<?=e($room->getName() . ' ' . $room->getType())?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="<?=$bg?> text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fa-solid <?=$icon?> fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-1"><?=e($room->getName())?></h3>
                            <span class="badge bg-<?=$color?> <?=$color === 'warning' ? 'text-dark' : ''?> mb-2"><?=e($room->getType())?></span>
                            <p class="text-muted small mb-2"><?=e($room->getDescription())?></p>
                            <p class="mb-1"> Hasta <?=$room->getCapacity()?> persona(s)</p>
                            <p class="fw-bold fs-5 mb-3">$<?=number_format($room->getPrice(), 2)?> <small class="text-muted fs-6">MXN / noche</small></p>

                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-item-info"
                                    data-item="<?=e($room->getName())?>"
                                    data-detalle="Tipo: <?=e($room->getType())?> | Capacidad: <?=$room->getCapacity()?> persona(s) | Precio: $<?=number_format($room->getPrice(), 2)?> MXN por noche">Ver</button>
                                <?php if(is_logged()){ ?>
                                <form method="post" action="<?=$baseUrl?>/habitaciones/edit">
                                    <input type="hidden" name="id" value="<?=$room->getId()?>">
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                </form>
                                <form method="post" action="<?=$baseUrl?>/habitaciones/delete" data-confirm="¿Eliminar la habitación «<?=e($room->getName())?>»?">
                                    <input type="hidden" name="id" value="<?=$room->getId()?>">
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
