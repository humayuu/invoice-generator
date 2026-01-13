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
     * Function for store data in database 
     */
    public function create($table, $params = [], $redirect)
    {
        if (!$this->tableExists($table)) return false;

        try {
            $columns = implode(', ', array_keys($params));
            $placeHolders = ':' . implode(', :', array_keys($params));

            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("INSERT INTO $table ($columns) VALUES ($placeHolders)");
            $result =  $stmt->execute($params);

            if ($result) {
                $this->conn->commit();
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->conn->rollBack();
            $this->error[] = 'Error in create data into the database ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for fetch all data from database 
     */
    public function all($table, $rows = '*', $join = null, $where = null, $order = null, $limit = null)
    {
        if (!$this->tableExists($table)) return false;

        try {
            $query = "SELECT $rows FROM $table";
            if ($join !== null) $query .= " $join";
            if ($where !== null) $query .= " WHERE $where";
            if ($order !== null) $query .= " ORDER BY $order";
            if ($limit !== null) $query .= " LIMIT $limit";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $this->result  = $stmt->fetchAll();
            return $this->result;
        } catch (Exception $e) {
            $this->error[] = 'Error in fetch all data ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for fetch single row from database 
     */
    public function find($table, $rows = '*', $join = null, $where = null, $order = null, $limit = null)
    {

        if (!$this->tableExists($table)) return false;

        try {
            $query = "SELECT $rows FROM $table";
            if ($join !== null) $query .= " $join";
            if ($where !== null) $query .= " WHERE $where";
            if ($order !== null) $query .= " ORDER BY $order";
            if ($limit !== null) $query .= " LIMIT $limit";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $this->result  = $stmt->fetch(); // Single Row
            return $this->result;
        } catch (Exception $e) {
            $this->error[] = 'Error in fetch all data ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for update data into the database 
     */
    public function update($table, $params = [], $where = null, $redirect)
    {
        if (!$this->tableExists($table)) return false;

        try {
            $columns = implode(', ', array_keys($params));
            $placeHolders = ':' . implode(', :', array_keys($params));
            $values = implode(', ', $params);

            $this->conn->beginTransaction();

            $sql = "UPDATE $table SET $columns = $placeHolders";
            if ($where !== null) $sql .= " WHERE $where";

            $stmt = $this->conn->prepare($sql);
            $result =  $stmt->execute([$values]);

            if ($result) {
                $this->conn->commit();
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->conn->rollBack();
            $this->error[] = 'Error in update data into the database ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for delete data into the database 
     */
    public function delete($table, $where = null, $redirect)
    {
        if (!$this->tableExists($table)) return false;

        try {
            $this->conn->beginTransaction();

            $sql = "DELETE FROM $table";
            if ($where !== null) $sql .= " WHERE $where";

            $stmt = $this->conn->prepare($sql);
            $result =  $stmt->execute();

            if ($result) {
                $this->conn->commit();
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->conn->rollBack();
            $this->error[] = 'Error in delete data into the database ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for Validations 
     */
    public function validate($fields = [])
    {
        if (empty($fields)) {
            $this->error[] = 'All fields are required';
            return false;
        }

        foreach ($fields as $field) {
            if (empty($field)) {
                $this->error[] = 'All fields are required';
                return false;
            }
        }

        return true;
    }

    /**
     * Function for update status
     */
    public function statusUpdate($table, $id, $redirect)
    {
        if (!$this->tableExists($table)) return false;

        try {

            $stmt = $this->conn->prepare("SELECT * FROM $table WHERE id = ? ");
            $stmt->execute([$id]);
            $invoice =  $stmt->fetch();

            $newStatus = ($invoice['status'] === 'active') ? 'inactive' : 'active';

            $sql = $this->conn->prepare("UPDATE $table SET status = ? WHERE id = ?");
            $result = $sql->execute([$newStatus, $id]);

            if ($result) {
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->error[] = 'Error in update Status ' . $e->getMessage();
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
