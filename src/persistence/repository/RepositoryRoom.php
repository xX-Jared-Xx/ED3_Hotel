<?php
class RepositoryRoom extends Repository{
    public function __construct(){
        $this->table = "room";
    }
    protected function toObject($row):Room{
        $obj = new Room();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setType($row["type"]);
        $obj->setCapacity($row["capacity"]);
        $obj->setPrice((float)$row["price"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "type" => $object->getType(),
            "capacity" => $object->getCapacity(),
            "price" => $object->getPrice(),
            "description" => $object->getDescription()
        ];
    }
}
?>
