<?php $baseUrl = base_url(); ?>
<section id="empleado-form" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=e($titleDlg)?></h2>
            <p class="text-muted">Proporciona los datos del empleado</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger" role="alert"><?=e($error)?></div>
            <?php } ?>

            <form method="post" action="<?=$baseUrl?>/empleados/new" class="text-start">
                <input type="hidden" id="id" name="id" value="<?=$objEmployee->getId()?>">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Nombre completo</label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="Proporciona el nombre" value="<?=e($objEmployee->getName())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Proporciona el email" value="<?=e($objEmployee->getEmail())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-3">
                        <label for="position" class="form-label">Puesto</label>
                        <select id="position" name="position" class="form-select" required>
                            <?php foreach(Employee::POSITIONS as $position){ ?>
                                <option value="<?=e($position)?>" <?=$objEmployee->getPosition() === $position ? "selected" : ""?>><?=e($position)?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="shift" class="form-label">Turno</label>
                        <select id="shift" name="shift" class="form-select" required>
                            <?php foreach(Employee::SHIFTS as $shift){ ?>
                                <option value="<?=e($shift)?>" <?=$objEmployee->getShift() === $shift ? "selected" : ""?>><?=e($shift)?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-3">
                        <label for="phone" class="form-label">Teléfono (10 dígitos)</label>
                        <input type="text" id="phone" name="phone" class="form-control" pattern="[0-9]{10}" maxlength="10" placeholder="7771234567" value="<?=e($objEmployee->getPhone())?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="hire_date" class="form-label">Fecha de contratación</label>
                        <input type="date" id="hire_date" name="hire_date" class="form-control" max="<?=date('Y-m-d')?>" value="<?=e($objEmployee->getHireDate())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-6 d-flex gap-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                        <a href="<?=$baseUrl?>/empleados/main" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
