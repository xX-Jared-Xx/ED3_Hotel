<?php
class ControllerUser extends Controller{

    private static ?ControllerUser $instance = null;
    public static function getInstance(): self{ //Singleton
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function __construct(){
        $this->repository = new RepositoryUser();
    }
    protected function validate($object):bool{
        if($object->getId() < 0) throw new Exception("El ID del objeto no es válido");
        if($object->getName() === "") throw new Exception("Se debe proporcionar un nombre");
        if($object->getPhone() === "") throw new Exception("Se debe proporcionar un teléfono");
        if($object->getEmail() === "") throw new Exception("Se debe proporcionar un correo electrónico");
        if(!filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL)) throw new Exception("El correo electrónico no es válido");
        if($object->getPassword() === "") throw new Exception("Se debe proporcionar una contraseña");
        return true;
    }
    public function main():void{
        $this->requireLogin();
        $listUser = array();
        $errors = $this->takeFlash();
        try{
            $listUser = $this->getRepository()->getAll();
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/user/mainUserView.php");
        return;
    }
    public function new():void{
        $this->requireLogin();
        $objUser = new User();
        $errors = [];
        try{
            if(!empty($_POST)){
                $objUser->setId((int)($_POST["id"] ?? 0));
                $objUser->setName(trim($_POST["name"] ?? ""));
                $objUser->setPhone(trim($_POST["phone"] ?? ""));
                $objUser->setEmail(trim($_POST["email"] ?? ""));
                $plainPassword = $_POST["password"] ?? "";

                if($plainPassword !== ""){
                    if(strlen($plainPassword) < 6) throw new Exception("La contraseña debe tener al menos 6 caracteres");
                    //password_hash() cifra la contraseña antes de guardarla
                    $objUser->setPassword(password_hash($plainPassword, PASSWORD_DEFAULT));
                }elseif($objUser->getId() !== 0){
                    //Edición sin contraseña nueva: se conserva la que ya tenía
                    $current = $this->getRepository()->getById($objUser->getId());
                    if($current !== null) $objUser->setPassword($current->getPassword());
                }
                if($this->save($objUser)){
                    $this->redirect("/user/main");
                }
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        $isEdit = $objUser->getId() !== 0;
        $titleDlg = $isEdit ? "Editar información de usuario" : "Agregar información de usuario";
        require_once(BASE_PATH . "/view/user/dataUserView.php");
    }
    public function edit():void{
        $this->requireLogin();
        if(empty($_POST)) $this->redirect("/user/main");
        $titleDlg = "Editar información de usuario";
        $isEdit = true;
        $objUser = new User();
        $errors = [];
        try{
            $found = $this->getRepository()->getById((int)$_POST["id"]);
            if($found === null) throw new Exception("No se encontró el usuario solicitado");
            $objUser = $found;
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        require_once(BASE_PATH . "/view/user/dataUserView.php");
    }
    public function delete():void{
        $this->requireLogin();
        try{
            if(!empty($_POST)){
                $target = $this->getRepository()->getById((int)$_POST["id"]);
                if($target !== null && $target->getEmail() === ($_SESSION["userEmail"] ?? "")){
                    throw new Exception("No puedes eliminar el usuario con el que iniciaste sesión");
                }
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        }catch(Exception $ex){
            $this->flash($this->errorMessage($ex));
        }
        $this->redirect("/user/main");
    }

    /* Inicio de sesión: valida correo y contraseña (password_verify) y abre la sesión */
    public function login(){
        if(is_logged()) $this->redirect("/");
        $errors = [];
        $email = "";
        try{
            if(!empty($_POST)){
                $email = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";

                $user = $this->getRepository()->getByEmail($email);
                if($user === null || !password_verify($password, $user->getPassword())){
                    SimpleLogger::getInstance()->info("Intento de login fallido", ["email" => $email]);
                    throw new Exception("Correo o contraseña incorrectos");
                }
                session_regenerate_id(true); //evita fijación de sesión
                $_SESSION["userName"] = $user->getName();
                $_SESSION["userEmail"] = $user->getEmail();
                $_SESSION["login"] = 1;
                SimpleLogger::getInstance()->info("Login exitoso", ["email" => $email]);
                $this->redirect("/");
            }
        }catch(Exception $ex){
            $errors[] = $this->errorMessage($ex);
        }
        $errors = array_merge($this->takeFlash(), $errors);
        require_once(BASE_PATH . "/view/user/loginUserView.php");
    }

    /* Cierre de sesión seguro */
    public function logout(){
        $_SESSION = [];
        session_destroy();
        $this->redirect("/");
    }
}
?>
