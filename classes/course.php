<?php
require_once __DIR__ . "/../interface/CrudInterface.php";
require_once __DIR__ . "/../Database/DatabaseTrait.php";

class Course implements CrudInterface
{
    use DatabaseTrait;

    private $course_name;
    private $description;
    private $start_date;
    private $end_date;

    public function __construct() {
        $this->connect(); // DatabaseTrait‑ல் DB connect
    }

    public function setData($data) {
        $this->course_name = $data['course_name'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->start_date  = $data['start_date'] ?? null;
        $this->end_date    = $data['end_date'] ?? null;
    }

    // Create
    public function create() {
        $sql = "INSERT INTO course (course_name, description, start_date, end_date)
                VALUES ('$this->course_name', '$this->description', '$this->start_date', '$this->end_date')";
        return mysqli_query($this->conn, $sql);
    }

    // Read all
    public function readAll() {
        $sql = "SELECT * FROM course";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Read one
    public function readOne($id) {
        $sql = "SELECT * FROM course WHERE course_id = $id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    // Update
    public function update($id) {
        $sql = "UPDATE course SET
                    course_name = '$this->course_name',
                    description = '$this->description',
                    start_date  = '$this->start_date',
                    end_date    = '$this->end_date'
                WHERE course_id = $id";
        return mysqli_query($this->conn, $sql);
    }

    // Delete
    public function delete($id) {
        $sql = "DELETE FROM course WHERE course_id = $id";
        return mysqli_query($this->conn, $sql);
    }
}
