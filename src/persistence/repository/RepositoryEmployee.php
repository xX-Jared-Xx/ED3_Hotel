<?php
class RepositoryEmployee extends Repository{
    public function __construct(){
        $this->table = "employee";
    }
    protected function toObject($row):Employee{
        $obj = new Employee();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setPosition($row["position"]);
        $obj->setEmail($row["email"]);
        $obj->setPhone($row["phone"]);
        $obj->setShift($row["shift"]);
        $obj->setHireDate($row["hire_date"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "position" => $object->getPosition(),
            "email" => $object->getEmail(),
            "phone" => $object->getPhone(),
            "shift" => $object->getShift(),
            "hire_date" => $object->getHireDate()
        ];
    }
}
?>
