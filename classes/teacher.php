<?php
require_once __DIR__ . "/../interface/CrudInterface.php";
require_once __DIR__ . "/../Database/DatabaseTrait.php";

class Teacher implements CrudInterface
{
    use DatabaseTrait; 

    private $teacher_name;
    private $subject;
    private $email;
    private $phone;
    private $hire_date;

    public function __construct()
    {
        $this->connect(); //connect database
    }

    public function setData($data)
    {
        $this->teacher_name = $data['teacher_name'] ?? null;
        $this->subject      = $data['subject'] ?? null;
        $this->email        = $data['email'] ?? null;
        $this->phone        = $data['phone'] ?? null;
        $this->hire_date    = $data['hire_date'] ?? null;
    }

    public function create()
    {
        $tn = mysqli_real_escape_string($this->conn, $this->teacher_name);
        $sb = mysqli_real_escape_string($this->conn, $this->subject);
        $em = mysqli_real_escape_string($this->conn, $this->email);
        $ph = mysqli_real_escape_string($this->conn, $this->phone);
        $hd = mysqli_real_escape_string($this->conn, $this->hire_date);

        $sql = "INSERT INTO teachers (teacher_name, subject, email, phone, hire_date)
                VALUES ('$tn', '$sb', '$em', '$ph', '$hd')";

        return mysqli_query($this->conn, $sql);
    }

    public function readAll()
    {
        $sql = "SELECT * FROM teachers";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function readOne($id)
    {
        $id = (int)$id;
        $sql = "SELECT * FROM teachers WHERE id=$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function update($id)
    {
        $id = (int)$id;
        $tn = mysqli_real_escape_string($this->conn, $this->teacher_name);
        $sb = mysqli_real_escape_string($this->conn, $this->subject);
        $em = mysqli_real_escape_string($this->conn, $this->email);
        $ph = mysqli_real_escape_string($this->conn, $this->phone);
        $hd = mysqli_real_escape_string($this->conn, $this->hire_date);

        $sql = "UPDATE teachers SET
                    teacher_name='$tn',
                    subject='$sb',
                    email='$em',
                    phone='$ph',
                    hire_date='$hd'
                WHERE id=$id";

        return mysqli_query($this->conn, $sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM teachers WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }
}
