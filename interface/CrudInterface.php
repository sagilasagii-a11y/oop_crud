<?php
interface CrudInterface
{

    public function setData($data);
    public function create();
    public function readAll();
    public function readOne($id);
    public function update($id);
    public function delete($id);
}

?>