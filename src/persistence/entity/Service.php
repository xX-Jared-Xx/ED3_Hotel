<?php
/* Entidad Service (Servicio del hotel) */
class Service{
    //Categorías permitidas
    public const CATEGORIES = ["Spa", "Restaurante", "Transporte", "Entretenimiento", "Lavandería"];

    private int $id;
    private string $name;
    private string $category;
    private float $price;
    private string $description;
    private int $available;

    public function __construct(){
        $this->id = 0;
        $this->name = "";
        $this->category = "Spa";
        $this->price = 0.0;
        $this->description = "";
        $this->available = 1;
    }
    public function getId():int{ return $this->id; }
    public function setId(int $value):void{ $this->id = $value; }
    public function getName():string{ return $this->name; }
    public function setName(string $value):void{ $this->name = $value; }
    public function getCategory():string{ return $this->category; }
    public function setCategory(string $value):void{ $this->category = $value; }
    public function getPrice():float{ return $this->price; }
    public function setPrice(float $value):void{ $this->price = $value; }
    public function getDescription():string{ return $this->description; }
    public function setDescription(string $value):void{ $this->description = $value; }
    public function getAvailable():int{ return $this->available; }
    public function setAvailable(int $value):void{ $this->available = $value; }
    //Representación en forma de cadena de texto del objeto
    public function toString(){
        return "[{$this->id}] {$this->name}";
    }
}
?>
