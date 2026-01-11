<?php
trait DatabaseTrait
{
    protected $conn; // Class accessible variable

    protected function connect()
    {
        $this->conn = new mysqli("localhost", "root", "", "student_enrollment");

        // Check connection
        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }

        // Optional: Charset set
        $this->conn->set_charset("utf8");
    }
}
?>