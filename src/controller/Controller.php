<?php
/* Patrón Controlador: interconecta la vista con el repositorio y contiene la lógica de negocio. */
abstract class Controller{

    protected ?Repository $repository;

    public function getRepository():Repository{
        return $this->repository;
    }
    //Cada controlador hijo define sus propias reglas de validación
    protected abstract function validate(object $object):bool;

    public function save($object):bool{
        try{
            if($this->validate($object)){
                return $this->repository->save($object);
            }
            return false;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion save", ["error" => $ex->getMessage(), "clase"=>get_class($this)]);
            throw $ex;
        }
    }

    /* Redirige a una ruta interna (ej. "/habitaciones/main") y termina la petición */
    protected function redirect(string $path):void{
        while(ob_get_level() > 0){ ob_end_clean(); }
        header("Location: " . base_url() . $path);
        exit;
    }

    /* Control de acceso: si no hay sesión activa manda al login */
    protected function requireLogin():void{
        if(!is_logged()){
            $this->flash("Debes iniciar sesión para acceder a esta sección.");
            $this->redirect("/user/login");
        }
    }

    /* Mensajes que sobreviven a una redirección (se leen una sola vez) */
    protected function flash(string $message):void{
        $_SESSION["flash"][] = $message;
    }
    protected function takeFlash():array{
        $messages = $_SESSION["flash"] ?? [];
        unset($_SESSION["flash"]);
        return $messages;
    }

    /* Convierte una excepción en un mensaje entendible para el usuario */
    protected function errorMessage(Exception $ex):string{
        if($ex instanceof PDOException){
            $msg = $ex->getMessage();
            if(stripos($msg, "Duplicate entry") !== false){
                return "Ya existe un registro con ese dato (valor duplicado).";
            }
            if(stripos($msg, "foreign key") !== false){
                return "No se puede completar la operación: el registro está relacionado con otros datos (por ejemplo, una habitación con reservaciones).";
            }
            return "Ocurrió un error en la base de datos. Revisa logs/app.log.";
        }
        return $ex->getMessage();
    }
}
?>
