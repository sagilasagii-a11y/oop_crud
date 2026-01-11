<?php
require_once __DIR__ . "/../Database/DatabaseTrait.php";
require_once __DIR__ . "/../interface/CrudInterface.php";

class CourseTeacher implements CrudInterface
{
    use DatabaseTrait; // mysqli connection handle

    private $course_id;
    private $teacher_id;

    public function __construct()
    {
        $this->connect(); // DatabaseTrait-ல் define பண்ணிய connect
    }

    public function setData($data)
    {
        $this->course_id  = $data['course_id'] ?? null;
        $this->teacher_id = $data['teacher_id'] ?? null;
    }

    public function create()
    {
        $cid = (int)$this->course_id;
        $tid = (int)$this->teacher_id;

        $sql = "INSERT INTO course_teacher (course_id, teacher_id)
                VALUES ($cid, $tid)";
        return mysqli_query($this->conn, $sql);
    }

    public function readAll()
    {
        $sql = "SELECT ct.id, c.course_name, t.teacher_name
                FROM course_teacher ct
                JOIN course c ON ct.course_id = c.course_id
                JOIN teachers t ON ct.teacher_id = t.id
                ORDER BY ct.id DESC";

        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function readOne($id)
    {
        $id = (int)$id;
        $sql = "SELECT * FROM course_teacher WHERE id=$id";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }

    public function update($id)
    {
        $id  = (int)$id;
        $cid = (int)$this->course_id;
        $tid = (int)$this->teacher_id;

        $sql = "UPDATE course_teacher SET
                    course_id=$cid,
                    teacher_id=$tid
                WHERE id=$id";

        return mysqli_query($this->conn, $sql);
    }

    public function delete($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM course_teacher WHERE id=$id";
        return mysqli_query($this->conn, $sql);
    }
}
?>
