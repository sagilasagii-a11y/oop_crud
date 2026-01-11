<?php
require_once __DIR__ . "/../Database/DatabaseTrait.php";
require_once __DIR__ . "/../interface/CrudInterface.php";

class Enrollment implements CrudInterface
{
    use DatabaseTrait; // handles mysqli connection

    private $student_id;
    private $course_id;
    private $status;
    private $enrollment_date;

    public function __construct()
    {
        $this->connect(); // from DatabaseTrait
    }

    public function setData($data)
    {
        $this->student_id      = $data['student_id'] ?? null;
        $this->course_id       = $data['course_id'] ?? null;
        $this->status          = $data['status'] ?? null;
        $this->enrollment_date = $data['enrollment_date'] ?? null;
    }

    public function create()
    {
        $sid = (int)$this->student_id;
        $cid = (int)$this->course_id;
        $status = mysqli_real_escape_string($this->conn, $this->status);
        $edate  = mysqli_real_escape_string($this->conn, $this->enrollment_date);

        $sql = "INSERT INTO enrollment (student_id, course_id, status, enrollment_date)
                VALUES ($sid, $cid, '$status', '$edate')";

        return mysqli_query($this->conn, $sql);
    }

    public function readAll()
    {
        $sql = "SELECT e.enrollment_id, s.first_name, s.last_name, c.course_name, 
                       e.status, e.enrollment_date
                FROM enrollment e
                JOIN student s ON e.student_id = s.id
                JOIN course c ON e.course_id = c.course_id
                ORDER BY e.enrollment_id DESC";

        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function readOne($id)
    {
        $id = (int)$id;
        $sql = "SELECT * FROM enrollment WHERE enrollment_id = $id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function update($id)
    {
        $id = (int)$id;
        $sid = (int)$this->student_id;
        $cid = (int)$this->course_id;
        $status = mysqli_real_escape_string($this->conn, $this->status);
        $edate  = mysqli_real_escape_string($this->conn, $this->enrollment_date);

        $sql = "UPDATE enrollment SET
                    student_id = $sid,
                    course_id = $cid,
                    status = '$status',
                    enrollment_date = '$edate'
                WHERE enrollment_id = $id";

        return mysqli_query($this->conn, $sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM enrollment WHERE enrollment_id = $id";
        return mysqli_query($this->conn, $sql);
    }
}
?>
