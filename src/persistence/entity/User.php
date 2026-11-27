<?php
/* Entidad User */
class User{
    private int $id;
    private string $name;
    private string $phone;
    private string $email;
    private string $password;

    public function __construct(){
        $this->id = 0;
        $this->name = "";
        $this->phone = "";
        $this->email = "";
        $this->password = "";
    }
    public function getId():int{ return $this->id; }
    public function setId(int $value):void{ $this->id = $value; }
    public function getName():string{ return $this->name; }
    public function setName(string $value):void{ $this->name = $value; }
    public function getPhone():string{ return $this->phone; }
    public function setPhone(string $value):void{ $this->phone = $value; }
    public function getEmail():string{ return $this->email; }
    public function setEmail(string $value):void{ $this->email = $value; }
    public function getPassword():string{ return $this->password; }
    public function setPassword(string $value):void{ $this->password = $value; }
    //Representación en forma de cadena de texto del objeto
    public function toString(){
        return "[{$this->id}] {$this->name}";
    }
}
?>
