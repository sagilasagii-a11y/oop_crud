<?php
require_once __DIR__ . "/../Database/DatabaseTrait.php";

class Report
{
    use DatabaseTrait;

    public function __construct()
    {
        $this->connect(); // Initialize DB connection
    }

    public function readAll()
    {
        // Join only enrollment, student, and course tables
        $sql = "
            SELECT 
                c.course_name,
                CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                e.status,
                e.enrollment_date
            FROM enrollment e
            JOIN student s ON e.student_id = s.id
            JOIN course c ON e.course_id = c.course_id
            ORDER BY e.enrollment_date DESC
        ";

        $result = $this->conn->query($sql);

        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }

        return $data;
    }
}
?>
