<?php
/* Entidad Reservation (Reservación) */
class Reservation{
    //Estados permitidos
    public const STATUSES = ["Pendiente", "Confirmada", "Cancelada"];

    private int $id;
    private string $guestName;
    private string $guestEmail;
    private int $roomId;
    private string $checkIn;
    private string $checkOut;
    private int $guests;
    private string $status;

    public function __construct(){
        $this->id = 0;
        $this->guestName = "";
        $this->guestEmail = "";
        $this->roomId = 0;
        $this->checkIn = "";
        $this->checkOut = "";
        $this->guests = 1;
        $this->status = "Pendiente";
    }
    public function getId():int{ return $this->id; }
    public function setId(int $value):void{ $this->id = $value; }
    public function getGuestName():string{ return $this->guestName; }
    public function setGuestName(string $value):void{ $this->guestName = $value; }
    public function getGuestEmail():string{ return $this->guestEmail; }
    public function setGuestEmail(string $value):void{ $this->guestEmail = $value; }
    public function getRoomId():int{ return $this->roomId; }
    public function setRoomId(int $value):void{ $this->roomId = $value; }
    public function getCheckIn():string{ return $this->checkIn; }
    public function setCheckIn(string $value):void{ $this->checkIn = $value; }
    public function getCheckOut():string{ return $this->checkOut; }
    public function setCheckOut(string $value):void{ $this->checkOut = $value; }
    public function getGuests():int{ return $this->guests; }
    public function setGuests(int $value):void{ $this->guests = $value; }
    public function getStatus():string{ return $this->status; }
    public function setStatus(string $value):void{ $this->status = $value; }
    //Representación en forma de cadena de texto del objeto
    public function toString(){
        return "[{$this->id}] {$this->guestName} ({$this->checkIn} - {$this->checkOut})";
    }
}
?>
