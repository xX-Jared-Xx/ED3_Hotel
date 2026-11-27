<?php $baseUrl = base_url(); ?>
<section id="usuario-form" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=e($titleDlg)?></h2>
            <p class="text-muted">Proporciona los datos del usuario</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger" role="alert"><?=e($error)?></div>
            <?php } ?>

            <form method="post" action="<?=$baseUrl?>/user/new" class="text-start">
                <input type="hidden" id="id" name="id" value="<?=$objUser->getId()?>">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Proporciona el nombre" value="<?=e($objUser->getName())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Teléfono</label>
                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Proporciona el teléfono" value="<?=e($objUser->getPhone())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Proporciona el email" value="<?=e($objUser->getEmail())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label"><?=$isEdit ? "Nueva contraseña (déjala vacía para conservar la actual)" : "Contraseña"?></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Proporciona la contraseña" minlength="6" autocomplete="new-password" <?=$isEdit ? "" : "required"?>>
                    </div>
                </div>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-6 d-flex gap-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                        <a href="<?=$baseUrl?>/user/main" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
