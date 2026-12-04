<?php
class ControllerEmployee extends Controller{

    private static ?ControllerEmployee $instance = null;
    public static function getInstance(): self{ //Singleton
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryEmployee();
    }
    //Validación de las reglas de negocio de un empleado
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar el nombre del empleado");
        if(!in_array($object->getPosition(), Employee::POSITIONS, true)) throw new Exception("El puesto no es válido");
        if(!filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL)) throw new Exception("El correo electrónico no es válido");
        if(!preg_match('/^[0-9]{10}$/', $object->getPhone())) throw new Exception("El teléfono debe tener 10 dígitos");
        if(!in_array($object->getShift(), Employee::SHIFTS, true)) throw new Exception("El turno no es válido");
        $date = DateTime::createFromFormat("Y-m-d", $object->getHireDate());
        if(!$date || $date->format("Y-m-d") !== $object->getHireDate()) throw new Exception("La fecha de contratación no es válida");
        if($date > new DateTime("today")) throw new Exception("La fecha de contratación no puede ser futura");
        return true;
    }
    public function main():void{
        $this->requireLogin();
        $listEmployee = array();
        $errors = $this->takeFlash();
        try{
            $listEmployee = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/employee/mainEmployeeView.php");
        return;
    }
    public function new():void{
        $this->requireLogin();
        $objEmployee = new Employee();
        $errors = [];
        try{
            if(!empty($_POST)){
                $objEmployee->setId((int)($_POST["id"] ?? 0));
                $objEmployee->setName(trim($_POST["name"] ?? ""));
                $objEmployee->setPosition($_POST["position"] ?? "");
                $objEmployee->setEmail(trim($_POST["email"] ?? ""));
                $objEmployee->setPhone(trim($_POST["phone"] ?? ""));
                $objEmployee->setShift($_POST["shift"] ?? "");
                $objEmployee->setHireDate($_POST["hire_date"] ?? "");
                if($this->save($objEmployee)){
                    $this->redirect("/empleados/main");
                }
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        $titleDlg = $objEmployee->getId() === 0 ? "Agregar nuevo empleado" : "Editar empleado";
        require_once(BASE_PATH . "/view/employee/dataEmployeeView.php");
    }
    public function edit():void{
        $this->requireLogin();
        if(empty($_POST)) $this->redirect("/empleados/main");
        $titleDlg = "Editar empleado";
        $objEmployee = new Employee();
        $errors = [];
        try{
            $found = $this->getRepository()->getById((int)$_POST["id"]);
            if($found === null) throw new Exception("No se encontró el empleado solicitado");
            $objEmployee = $found;
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/employee/dataEmployeeView.php");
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
        $this->redirect("/empleados/main");
    }
}
?>
