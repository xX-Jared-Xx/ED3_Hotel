<?php
/* Entidad Employee (Empleado) */
class Employee{
    //Puestos y turnos permitidos
    public const POSITIONS = ["Gerente", "Recepcionista", "Camarista", "Chef", "Mantenimiento", "Botones"];
    public const SHIFTS = ["Matutino", "Vespertino", "Nocturno"];

    private int $id;
    private string $name;
    private string $position;
    private string $email;
    private string $phone;
    private string $shift;
    private string $hireDate;

    public function __construct(){
        $this->id = 0;
        $this->name = "";
        $this->position = "Recepcionista";
        $this->email = "";
        $this->phone = "";
        $this->shift = "Matutino";
        $this->hireDate = "";
    }
    public function getId():int{ return $this->id; }
    public function setId(int $value):void{ $this->id = $value; }
    public function getName():string{ return $this->name; }
    public function setName(string $value):void{ $this->name = $value; }
    public function getPosition():string{ return $this->position; }
    public function setPosition(string $value):void{ $this->position = $value; }
    public function getEmail():string{ return $this->email; }
    public function setEmail(string $value):void{ $this->email = $value; }
    public function getPhone():string{ return $this->phone; }
    public function setPhone(string $value):void{ $this->phone = $value; }
    public function getShift():string{ return $this->shift; }
    public function setShift(string $value):void{ $this->shift = $value; }
    public function getHireDate():string{ return $this->hireDate; }
    public function setHireDate(string $value):void{ $this->hireDate = $value; }
    //Representación en forma de cadena de texto del objeto
    public function toString(){
        return "[{$this->id}] {$this->name} ({$this->position})";
    }
}
?>
