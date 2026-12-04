<?php
class RepositoryService extends Repository{
    public function __construct(){
        $this->table = "service";
    }
    protected function toObject($row):Service{
        $obj = new Service();
        $obj->setId($row["id"]);
        $obj->setName($row["name"]);
        $obj->setCategory($row["category"]);
        $obj->setPrice((float)$row["price"]);
        $obj->setDescription($row["description"]);
        $obj->setAvailable((int)$row["available"]);
        return $obj;
    }
    protected function toArray($object):array{
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "category" => $object->getCategory(),
            "price" => $object->getPrice(),
            "description" => $object->getDescription(),
            "available" => $object->getAvailable()
        ];
    }
}
?>
