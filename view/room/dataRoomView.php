<?php $baseUrl = base_url(); ?>
<section id="habitacion-form" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=e($titleDlg)?></h2>
            <p class="text-muted">Proporciona los datos de la habitación</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger" role="alert"><?=e($error)?></div>
            <?php } ?>

            <form method="post" action="<?=$baseUrl?>/habitaciones/new" class="text-start">
                <input type="hidden" id="id" name="id" value="<?=$objRoom->getId()?>">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Ej. Suite Jardín" value="<?=e($objRoom->getName())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="type" class="form-label">Tipo de habitación</label>
                        <select id="type" name="type" class="form-select" required>
                            <?php foreach(Room::TYPES as $type){ ?>
                                <option value="<?=e($type)?>" <?=$objRoom->getType() === $type ? "selected" : ""?>><?=e($type)?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-3">
                        <label for="capacity" class="form-label">Capacidad (personas)</label>
                        <input type="number" id="capacity" name="capacity" class="form-control" min="1" max="10" value="<?=$objRoom->getCapacity()?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="price" class="form-label">Precio por noche (MXN)</label>
                        <input type="number" id="price" name="price" class="form-control" min="1" step="0.01" value="<?=$objRoom->getPrice() > 0 ? $objRoom->getPrice() : ""?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="description" class="form-label">Descripción</label>
                        <input type="text" id="description" name="description" class="form-control" placeholder="Proporciona la descripción" value="<?=e($objRoom->getDescription())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-6 d-flex gap-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                        <a href="<?=$baseUrl?>/habitaciones/main" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
