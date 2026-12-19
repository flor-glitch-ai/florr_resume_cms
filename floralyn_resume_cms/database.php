<?php

class Database
{
    private $host = "sql302.infinityfree.com";
    private $db_name = "if0_43686503_resume_cms";
    private $username = "if0_43686503";
    private $password = "Floralyn123";

    public function connect()
    {
        try {
            $db = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $db;

        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection failed. Please check your hosting configuration.");
        }
    }
}
