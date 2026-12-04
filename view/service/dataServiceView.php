<?php $baseUrl = base_url(); ?>
<section id="servicio-form" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=e($titleDlg)?></h2>
            <p class="text-muted">Proporciona los datos del servicio</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger" role="alert"><?=e($error)?></div>
            <?php } ?>

            <form method="post" action="<?=$baseUrl?>/servicios/new" class="text-start">
                <input type="hidden" id="id" name="id" value="<?=$objService->getId()?>">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Masaje relajante" value="<?=e($objService->getName())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-3">
                        <label for="category" class="form-label">Categoría</label>
                        <select id="category" name="category" class="form-select" required>
                            <?php foreach(Service::CATEGORIES as $category){ ?>
                                <option value="<?=e($category)?>" <?=$objService->getCategory() === $category ? "selected" : ""?>><?=e($category)?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="price" class="form-label">Precio (MXN, 0 = cortesía)</label>
                        <input type="number" id="price" name="price" class="form-control" min="0" step="0.01" value="<?=$objService->getPrice()?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="available" class="form-label">Disponibilidad</label>
                        <select id="available" name="available" class="form-select" required>
                            <option value="1" <?=$objService->getAvailable() === 1 ? "selected" : ""?>>Disponible</option>
                            <option value="0" <?=$objService->getAvailable() === 0 ? "selected" : ""?>>No disponible</option>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="description" class="form-label">Descripción</label>
                        <input type="text" id="description" name="description" class="form-control" placeholder="Proporciona la descripción" value="<?=e($objService->getDescription())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-6 d-flex gap-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                        <a href="<?=$baseUrl?>/servicios/main" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
