<?php
require_once __DIR__ . "/../Database/DatabaseTrait.php";
require_once __DIR__ . "/../interface/CrudInterface.php";



class Student implements CrudInterface
{
    use DatabaseTrait;

    private $first_name;
    private $last_name;
    private $email;
    private $phone;
    private $address;

    public function __construct()
    {
        $this->connect();  //database connection
    }

    public function setData($data)
    {
        $this->first_name = $data['first_name'] ?? null;
        $this->last_name = $data['last_name'] ?? null;
        $this->email = $data['email'] ?? null;
        $this->phone = $data['phone'] ?? null;
        $this->address = $data['address'] ?? null;
    }

    public function create()
    {
        $sql = "INSERT INTO student 
                (first_name,last_name,email,phone,address) 
                VALUES ('$this->first_name','$this->last_name','$this->email','$this->phone','$this->address')";
        return mysqli_query($this->conn, $sql);
    }

    public function readAll()
    {
        $sql = "SELECT * FROM student";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function readOne($id)
    {
        $sql = "SELECT * FROM student WHERE id=$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function update($id)
    {
        $sql = "UPDATE student SET 
                    first_name='$this->first_name',
                    last_name='$this->last_name',
                    email='$this->email',
                    phone='$this->phone',
                    address='$this->address'
                WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM student WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }
}
