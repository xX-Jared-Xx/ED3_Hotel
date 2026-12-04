<?php
$baseUrl = base_url();
$shiftColor = ["Matutino" => "warning text-dark", "Vespertino" => "info", "Nocturno" => "dark"];
?>
<!-- Main Empleados (sección protegida) -->
<section id="empleados" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Empleados</h2>
            <p class="text-muted">Administra el personal del hotel</p>
             <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar por nombre o puesto..." aria-label="Filtrar empleados">
                </div>
                <div class="col-md-3">
                    <a href="<?=$baseUrl?>/empleados/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nuevo empleado</a>
                </div>
                <div class="col-md-12">
                    <!-- Sección de errores -->
                    <?php foreach($errors as $error){ ?>
                        <div class="alert alert-danger mt-3 mb-0" role="alert"><?=e($error)?></div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Empleado</th>
                            <th scope="col">Puesto</th>
                            <th scope="col">Teléfono</th>
                            <th scope="col">Turno</th>
                            <th scope="col">Contratación</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="items-list">
                        <?php foreach($listEmployee as $emp){ ?>
                            <tr class="item-card" data-nombre="<?=e($emp->getName() . ' ' . $emp->getPosition())?>">
                                <td><?=$emp->getId()?></td>
                                <td>
                                    <span class="fw-semibold"><?=e($emp->getName())?></span><br>
                                    <small class="text-muted"><?=e($emp->getEmail())?></small>
                                </td>
                                <td><?=e($emp->getPosition())?></td>
                                <td><?=e($emp->getPhone())?></td>
                                <td><span class="badge bg-<?=$shiftColor[$emp->getShift()] ?? 'secondary'?>"><?=e($emp->getShift())?></span></td>
                                <td><?=e($emp->getHireDate())?></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <form method="post" action="<?=$baseUrl?>/empleados/edit">
                                            <input type="hidden" name="id" value="<?=$emp->getId()?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="<?=$baseUrl?>/empleados/delete" data-confirm="¿Eliminar al empleado «<?=e($emp->getName())?>»?">
                                            <input type="hidden" name="id" value="<?=$emp->getId()?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if(empty($listEmployee)){ ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Aún no hay empleados registrados.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
