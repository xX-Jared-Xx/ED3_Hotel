<?php
class ControllerReservation extends Controller{

    private static ?ControllerReservation $instance = null;
    public static function getInstance(): self{ //Singleton
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    private RepositoryRoom $roomRepository;

    public function __construct(){
        $this->repository = new RepositoryReservation();
        $this->roomRepository = new RepositoryRoom();
    }
    //Validación de las reglas de negocio de una reservación
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if($object->getGuestName() === "") throw new Exception("Se debe proporcionar el nombre del huésped");
        if(!filter_var($object->getGuestEmail(), FILTER_VALIDATE_EMAIL)) throw new Exception("El correo electrónico del huésped no es válido");

        $room = $this->roomRepository->getById($object->getRoomId());
        if($room === null) throw new Exception("La habitación seleccionada no existe");

        $in = DateTime::createFromFormat("Y-m-d", $object->getCheckIn());
        $out = DateTime::createFromFormat("Y-m-d", $object->getCheckOut());
        if(!$in || $in->format("Y-m-d") !== $object->getCheckIn()) throw new Exception("La fecha de llegada no es válida");
        if(!$out || $out->format("Y-m-d") !== $object->getCheckOut()) throw new Exception("La fecha de salida no es válida");
        if($out <= $in) throw new Exception("La fecha de salida debe ser posterior a la de llegada");

        if($object->getGuests() < 1) throw new Exception("Debe haber al menos 1 huésped");
        if($object->getGuests() > $room->getCapacity()) throw new Exception("La habitación seleccionada admite máximo {$room->getCapacity()} huésped(es)");
        if(!in_array($object->getStatus(), Reservation::STATUSES, true)) throw new Exception("El estado de la reservación no es válido");

        if($object->getStatus() !== "Cancelada"
            && $this->getRepository()->existsOverlap($object->getRoomId(), $object->getCheckIn(), $object->getCheckOut(), $object->getId())){
            throw new Exception("La habitación ya está reservada en las fechas seleccionadas");
        }
        return true;
    }
    public function main():void{
        $this->requireLogin();
        $listReservation = array();
        $roomNames = [];
        $errors = $this->takeFlash();
        try{
            $listReservation = $this->getRepository()->getAll();
            foreach($this->roomRepository->getAll() as $room){
                $roomNames[$room->getId()] = $room->getName();
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/reservation/mainReservationView.php");
        return;
    }
    public function new():void{
        $this->requireLogin();
        $objReservation = new Reservation();
        $listRoom = [];
        $errors = [];
        try{
            $listRoom = $this->roomRepository->getAll();
            if(!empty($_POST)){
                $objReservation->setId((int)($_POST["id"] ?? 0));
                $objReservation->setGuestName(trim($_POST["guest_name"] ?? ""));
                $objReservation->setGuestEmail(trim($_POST["guest_email"] ?? ""));
                $objReservation->setRoomId((int)($_POST["room_id"] ?? 0));
                $objReservation->setCheckIn($_POST["check_in"] ?? "");
                $objReservation->setCheckOut($_POST["check_out"] ?? "");
                $objReservation->setGuests((int)($_POST["guests"] ?? 0));
                $objReservation->setStatus($_POST["status"] ?? "");
                if($this->save($objReservation)){
                    $this->redirect("/reservaciones/main");
                }
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        $titleDlg = $objReservation->getId() === 0 ? "Agregar nueva reservación" : "Editar reservación";
        require_once(BASE_PATH . "/view/reservation/dataReservationView.php");
    }
    public function edit():void{
        $this->requireLogin();
        if(empty($_POST)) $this->redirect("/reservaciones/main");
        $titleDlg = "Editar reservación";
        $objReservation = new Reservation();
        $listRoom = [];
        $errors = [];
        try{
            $listRoom = $this->roomRepository->getAll();
            $found = $this->getRepository()->getById((int)$_POST["id"]);
            if($found === null) throw new Exception("No se encontró la reservación solicitada");
            $objReservation = $found;
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/reservation/dataReservationView.php");
    }
    public function delete():void{
        $this->requireLogin();
        try{
            if(!empty($_POST)){
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        }catch(Exception $ex){
            $this->flash($this->errorMessage($ex));
        }
        $this->redirect("/reservaciones/main");
    }
}
?>
