<?php
class ControllerRoom extends Controller{

    private static ?ControllerRoom $instance = null; //variable estática que guarda la única instancia
    public static function getInstance(): self{      //Singleton
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryRoom();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if(!in_array($object->getType(), Room::TYPES, true)) throw new Exception("El tipo de habitación no es válido");
        if($object->getCapacity() < 1 || $object->getCapacity() > 10) throw new Exception("La capacidad debe estar entre 1 y 10 personas");
        if($object->getPrice() <= 0) throw new Exception("El precio por noche debe ser mayor a cero");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        return true;
    }
    //Lista de habitaciones (pública)
    public function main():void{
        $listRoom = array();
        $errors = $this->takeFlash();
        try{
            $listRoom = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/room/mainRoomView.php");
        return;
    }
    public function new():void{
        $this->requireLogin();
        $objRoom = new Room();
        $errors = [];
        try{
            if(!empty($_POST)){
                $objRoom->setId((int)($_POST["id"] ?? 0));
                $objRoom->setName(trim($_POST["name"] ?? ""));
                $objRoom->setType($_POST["type"] ?? "");
                $objRoom->setCapacity((int)($_POST["capacity"] ?? 0));
                $objRoom->setPrice((float)($_POST["price"] ?? 0));
                $objRoom->setDescription(trim($_POST["description"] ?? ""));
                if($this->save($objRoom)){
                    $this->redirect("/habitaciones/main");
                }
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        $titleDlg = $objRoom->getId() === 0 ? "Agregar información de habitación" : "Editar información de habitación";
        require_once(BASE_PATH . "/view/room/dataRoomView.php");
    }
    public function edit():void{
        $this->requireLogin();
        if(empty($_POST)) $this->redirect("/habitaciones/main");
        $titleDlg = "Editar información de habitación";
        $objRoom = new Room();
        $errors = [];
        try{
            $found = $this->getRepository()->getById((int)$_POST["id"]);
            if($found === null) throw new Exception("No se encontró la habitación solicitada");
            $objRoom = $found;
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/room/dataRoomView.php");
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
        $this->redirect("/habitaciones/main");
    }
}
?>
