<?php $baseUrl = base_url(); ?>
<section id="reservacion-form" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2"><?=e($titleDlg)?></h2>
            <p class="text-muted">Proporciona los datos de la reservación</p>

            <!-- Sección de errores -->
            <?php foreach($errors as $error){ ?>
                <div class="alert alert-danger" role="alert"><?=e($error)?></div>
            <?php } ?>

            <form method="post" action="<?=$baseUrl?>/reservaciones/new" class="text-start">
                <input type="hidden" id="id" name="id" value="<?=$objReservation->getId()?>">
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="guest_name" class="form-label">Nombre del huésped</label>
                        <input type="text" id="guest_name" name="guest_name" class="form-control" placeholder="Proporciona el nombre" value="<?=e($objReservation->getGuestName())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="guest_email" class="form-label">Correo del huésped</label>
                        <input type="email" id="guest_email" name="guest_email" class="form-control" placeholder="Proporciona el email" value="<?=e($objReservation->getGuestEmail())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <label for="room_id" class="form-label">Habitación</label>
                        <select id="room_id" name="room_id" class="form-select" required>
                            <option value="">Selecciona una habitación...</option>
                            <?php foreach($listRoom as $room){ ?>
                                <option value="<?=$room->getId()?>" <?=$objReservation->getRoomId() === $room->getId() ? "selected" : ""?>>
                                    <?=e($room->getName())?> (<?=e($room->getType())?>, máx. <?=$room->getCapacity()?>) - $<?=number_format($room->getPrice(), 2)?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-3">
                        <label for="check_in" class="form-label">Llegada</label>
                        <input type="date" id="check_in" name="check_in" class="form-control" value="<?=e($objReservation->getCheckIn())?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="check_out" class="form-label">Salida</label>
                        <input type="date" id="check_out" name="check_out" class="form-control" value="<?=e($objReservation->getCheckOut())?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-3">
                        <label for="guests" class="form-label">Huéspedes</label>
                        <input type="number" id="guests" name="guests" class="form-control" min="1" max="10" value="<?=$objReservation->getGuests()?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Estado</label>
                        <select id="status" name="status" class="form-select" required>
                            <?php foreach(Reservation::STATUSES as $status){ ?>
                                <option value="<?=e($status)?>" <?=$objReservation->getStatus() === $status ? "selected" : ""?>><?=e($status)?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="row justify-content-center mt-4">
                    <div class="col-md-6 d-flex gap-2">
                        <input type="submit" class="btn btn-outline-primary" value="Guardar">
                        <a href="<?=$baseUrl?>/reservaciones/main" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
