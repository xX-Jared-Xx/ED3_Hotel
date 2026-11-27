<?php
$baseUrl = base_url();
$statusColor = ["Pendiente" => "warning text-dark", "Confirmada" => "success", "Cancelada" => "secondary"];
?>
<!-- Main Reservaciones (sección protegida) -->
<section id="reservaciones" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Reservaciones</h2>
            <p class="text-muted">Administra las reservaciones del hotel</p>
             <div class="row justify-content-center mt-3">
                <div class="col-md-6">
                    <input type="text" id="filter-items" class="form-control" placeholder="🔍 Filtrar por huésped o habitación..." aria-label="Filtrar reservaciones">
                </div>
                <div class="col-md-3">
                    <a href="<?=$baseUrl?>/reservaciones/new" class="btn btn-outline-primary btn-sm mt-2">Agregar nueva reservación</a>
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
                            <th scope="col">Huésped</th>
                            <th scope="col">Habitación</th>
                            <th scope="col">Llegada</th>
                            <th scope="col">Salida</th>
                            <th scope="col" class="text-center">Huéspedes</th>
                            <th scope="col">Estado</th>
                            <th scope="col" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="items-list">
                        <?php foreach($listReservation as $res){
                            $roomName = $roomNames[$res->getRoomId()] ?? "(sin habitación)";
                        ?>
                            <tr class="item-card" data-nombre="<?=e($res->getGuestName() . ' ' . $roomName)?>">
                                <td><?=$res->getId()?></td>
                                <td>
                                    <span class="fw-semibold"><?=e($res->getGuestName())?></span><br>
                                    <small class="text-muted"><?=e($res->getGuestEmail())?></small>
                                </td>
                                <td><?=e($roomName)?></td>
                                <td><?=e($res->getCheckIn())?></td>
                                <td><?=e($res->getCheckOut())?></td>
                                <td class="text-center"><?=$res->getGuests()?></td>
                                <td><span class="badge bg-<?=$statusColor[$res->getStatus()] ?? 'secondary'?>"><?=e($res->getStatus())?></span></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <form method="post" action="<?=$baseUrl?>/reservaciones/edit">
                                            <input type="hidden" name="id" value="<?=$res->getId()?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="<?=$baseUrl?>/reservaciones/delete" data-confirm="¿Eliminar la reservación de «<?=e($res->getGuestName())?>»?">
                                            <input type="hidden" name="id" value="<?=$res->getId()?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                        <?php if(empty($listReservation)){ ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">Aún no hay reservaciones registradas.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
