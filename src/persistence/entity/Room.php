<?php
/* Entidad Room (Habitación) */
class Room{
    //Tipos de habitación permitidos
    public const TYPES = ["Sencilla", "Doble", "Familiar", "Suite"];

    private int $id;
    private string $name;
    private string $type;
    private int $capacity;
    private float $price;
    private string $description;

    public function __construct(){
        $this->id = 0;
        $this->name = "";
        $this->type = "Sencilla";
        $this->capacity = 1;
        $this->price = 0.0;
        $this->description = "";
    }
    public function getId():int{ return $this->id; }
    public function setId(int $value):void{ $this->id = $value; }
    public function getName():string{ return $this->name; }
    public function setName(string $value):void{ $this->name = $value; }
    public function getType():string{ return $this->type; }
    public function setType(string $value):void{ $this->type = $value; }
    public function getCapacity():int{ return $this->capacity; }
    public function setCapacity(int $value):void{ $this->capacity = $value; }
    public function getPrice():float{ return $this->price; }
    public function setPrice(float $value):void{ $this->price = $value; }
    public function getDescription():string{ return $this->description; }
    public function setDescription(string $value):void{ $this->description = $value; }
    //Representación en forma de cadena de texto del objeto
    public function toString(){
        return "[{$this->id}] {$this->name}";
    }
}
?>
