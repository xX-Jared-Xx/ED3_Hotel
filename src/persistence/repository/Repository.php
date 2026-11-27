<?php
/* Patrón Repositorio: CRUD genérico sobre PDO. Las clases hijas solo indican
   la tabla y cómo convertir fila <-> objeto. */
abstract class Repository{

    //variable no inicializada porque debe inicializarse en las clases hijas
    protected string $table;

    public function getAll():array{
        try{
            $sql = "SELECT * FROM {$this->table} ORDER BY id";
            $resultset = MyConnection::getInstance()->query($sql, []);
            $array = [];
            foreach($resultset as $row){
                $array[] = $this->toObject($row);
            }
            return $array;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion getAll", ["error" => $ex->getMessage(), "clase"=>get_class($this)]);
            throw $ex;
        }
    }

    //recibe un entero y devuelve un objeto (o null si no existe)
    public function getById(int $id):?object{
        try{
            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $parameters = ["id"=>$id];
            $resultset = MyConnection::getInstance()->query($sql, $parameters);
            $object = null;
            foreach($resultset as $row){
                $object = $this->toObject($row);
            }
            return $object;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion getById", ["error" => $ex->getMessage(), "clase"=>get_class($this)]);
            throw $ex;
        }
    }

    //recibe un objeto y lo guarda: INSERT si es nuevo (id = 0), UPDATE si ya existe
    public function save($object){
        try{
            $array = $this->toArray($object);
            $columns = array_keys($array);
            if($array["id"] === 0){
                //Registro nuevo: la BD asigna el AUTO_INCREMENT
                unset($array["id"]);
                $columns = array_keys($array);
                $names = implode(",", $columns);
                $values = implode(",", array_map(fn($c) => ":" . $c, $columns));
                $sql = "INSERT INTO {$this->table} ({$names}) VALUES ({$values})";
            }else{
                //Registro existente: se actualizan todas las columnas excepto el id
                $sets = implode(",", array_map(fn($c) => "$c = :$c",
                    array_filter($columns, fn($c) => $c !== "id")));
                $sql = "UPDATE {$this->table} SET {$sets} WHERE id = :id";
            }
            MyConnection::getInstance()->execute($sql, $array);
            return true;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion save", ["error" => $ex->getMessage(), "clase"=>get_class($this)]);
            throw $ex;
        }
    }

    //true si se borró el registro, false si no existía
    public function delete(int $id):bool{
        try{
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $parameters = ["id"=>$id];
            $response = MyConnection::getInstance()->execute($sql, $parameters);
            return $response > 0;
        }catch(Exception $ex){
            SimpleLogger::getInstance()->error("Se ha generado un error al procesar la funcion delete", ["error" => $ex->getMessage(), "clase"=>get_class($this)]);
            throw $ex;
        }
    }

    //convierte una fila (array) en objeto
    abstract protected function toObject($row):object;
    //convierte un objeto en array (columna => valor)
    abstract protected function toArray($object):array;
}
?>
