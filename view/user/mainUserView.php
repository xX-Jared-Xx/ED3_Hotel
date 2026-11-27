<?php $baseUrl = base_url(); ?>
<!-- Main Usuarios (sección protegida) -->
<section id="usuarios" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Usuarios</h2>
            <p class="text-muted">Lista de usuarios del sistema</p>
             <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar usuario por nombre..." aria-label="Filtrar usuarios">
                </div>
                <div class="col-md-3">
                    <a href="<?=$baseUrl?>/user/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo usuario</a>
                </div>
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
            foreach($listUser as $user){?>
                <div class="col-md-4 item-card" data-nombre="<?=e($user->getName())?>">
                    <div class="card h-100 shadow-sm border-0 hover-lift text-center">
                        <div class="card-body p-4">
                            <div class="bg-success text-white rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fa-solid fa-user fs-4"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-2"><?=e($user->getName())?></h3>
                            <p class="mb-1"><?=e($user->getEmail())?></p>
                            <p><?=e($user->getPhone())?></p>

                            <div class="d-flex justify-content-center flex-wrap gap-1">
                                <button type="button" class="btn btn-outline-primary btn-sm btn-item-info"
                                    data-item="<?=e($user->getName())?>"
                                    data-detalle="Correo: <?=e($user->getEmail())?> | Teléfono: <?=e($user->getPhone())?>">Ver</button>
                                <form method="post" action="<?=$baseUrl?>/user/edit">
                                    <input type="hidden" name="id" value="<?=$user->getId()?>">
                                    <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                </form>
                                <form method="post" action="<?=$baseUrl?>/user/delete" data-confirm="¿Eliminar al usuario «<?=e($user->getName())?>»?">
                                    <input type="hidden" name="id" value="<?=$user->getId()?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                </form>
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
