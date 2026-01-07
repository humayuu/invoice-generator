<?php

/**
 * Class for Connection to Database and Authentication
 *
 */

// Session start
if (session_status() === PHP_SESSION_NONE) session_start();

class Database
{
    public $conn;
    public $error = [];
    public $result = [];

    /**
     * Function for Connection to Database
     *
     */

    public function __construct(string $host, string $dbname, string $user, string $password)
    {
        try {

            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $user,
                $password,
                [
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                ],
            );
        } catch (PDOException $e) {
            throw new PDOException('Database connection error ' . $e->getMessage());
        }
    }

    /**
     * Function for check if table is exists or not in Database
     */
    public function tableExists(string $table)
    {
        try {
            $tableIDB = $this->conn->query('SHOW TABLES LIKE ' . $this->conn->quote($table));
            if ($tableIDB->rowCount() > 0) {
                return true;
            } else {
                $this->error[] = 'Table ' . $table . ' does not exists in this database.';
                return false;
            }
        } catch (Exception $e) {
            $this->error[] = 'Error in finding table ' . $e->getMessage();
            return false;
        }
    }



































    /**
     * Function for get result
     */
    public function getResult()
    {
        return $this->result;
    }

    /**
     * Function for get errors
     */
    public function getErrors()
    {
        return $this->error;
    }


    /**
     * Function for close connection database
     *
     */

    public function __destruct()
    {
        $this->conn = null;
    }
}