<?php
class ControllerService extends Controller{

    private static ?ControllerService $instance = null; //variable estática que guarda la única instancia
    public static function getInstance(): self{         //Singleton
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryService();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if(!in_array($object->getCategory(), Service::CATEGORIES, true)) throw new Exception("La categoría del servicio no es válida");
        if($object->getPrice() < 0) throw new Exception("El precio no puede ser negativo");
        if($object->getDescription() === "") throw new Exception("Se debe proporcionar una descripción");
        if(!in_array($object->getAvailable(), [0, 1], true)) throw new Exception("La disponibilidad no es válida");
        return true;
    }
    //Lista de servicios (pública)
    public function main():void{
        $listService = array();
        $errors = $this->takeFlash();
        try{
            $listService = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/service/mainServiceView.php");
        return;
    }
    public function new():void{
        $this->requireLogin();
        $objService = new Service();
        $errors = [];
        try{
            if(!empty($_POST)){
                $objService->setId((int)($_POST["id"] ?? 0));
                $objService->setName(trim($_POST["name"] ?? ""));
                $objService->setCategory($_POST["category"] ?? "");
                $objService->setPrice((float)($_POST["price"] ?? 0));
                $objService->setDescription(trim($_POST["description"] ?? ""));
                $objService->setAvailable((int)($_POST["available"] ?? 0));
                if($this->save($objService)){
                    $this->redirect("/servicios/main");
                }
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        $titleDlg = $objService->getId() === 0 ? "Agregar información de servicio" : "Editar información de servicio";
        require_once(BASE_PATH . "/view/service/dataServiceView.php");
    }
    public function edit():void{
        $this->requireLogin();
        if(empty($_POST)) $this->redirect("/servicios/main");
        $titleDlg = "Editar información de servicio";
        $objService = new Service();
        $errors = [];
        try{
            $found = $this->getRepository()->getById((int)$_POST["id"]);
            if($found === null) throw new Exception("No se encontró el servicio solicitado");
            $objService = $found;
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/service/dataServiceView.php");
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
        $this->redirect("/servicios/main");
    }
}
?>
