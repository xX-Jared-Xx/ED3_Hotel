<?php
class RepositoryReservation extends Repository{
    public function __construct(){
        $this->table = "reservation";
    }
    protected function toObject($row):Reservation{
        $obj = new Reservation();
        $obj->setId($row["id"]);
        $obj->setGuestName($row["guest_name"]);
        $obj->setGuestEmail($row["guest_email"]);
        $obj->setRoomId($row["room_id"]);
        $obj->setCheckIn($row["check_in"]);
        $obj->setCheckOut($row["check_out"]);
        $obj->setGuests($row["guests"]);
        $obj->setStatus($row["status"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "guest_name" => $object->getGuestName(),
            "guest_email" => $object->getGuestEmail(),
            "room_id" => $object->getRoomId(),
            "check_in" => $object->getCheckIn(),
            "check_out" => $object->getCheckOut(),
            "guests" => $object->getGuests(),
            "status" => $object->getStatus()
        ];
    }
    //¿La habitación ya está reservada (no cancelada) en alguna parte de ese rango de fechas?
    public function existsOverlap(int $roomId, string $checkIn, string $checkOut, int $excludeId = 0): bool{
        try{
            $sql = "SELECT COUNT(*) AS total FROM {$this->table}
                    WHERE room_id = :room_id AND status <> 'Cancelada' AND id <> :id
                    AND check_in < :check_out AND check_out > :check_in";
            $parameters = [
                "room_id" => $roomId,
                "id" => $excludeId,
                "check_in" => $checkIn,
                "check_out" => $checkOut
            ];
            $resultset = MyConnection::getInstance()->query($sql, $parameters);
            return (int)$resultset[0]["total"] > 0;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion existsOverlap", ["error" => $ex->getMessage(), "clase" => get_class($this)]);
            throw $ex;
        }
    }
}
?>
