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
    public function all($table, $rows = '*', $join = null, $where = null, $order = null, $limit = null, $offset = null)
    {
        if (!$this->tableExists($table)) return false;

        try {
            $query = "SELECT $rows FROM $table";
            if ($join !== null) $query .= " $join";
            if ($where !== null) $query .= " WHERE $where";
            if ($order !== null) $query .= " ORDER BY $order";
            if ($limit !== null || $offset !== null) $query .= " LIMIT $offset, $limit";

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
    public function find($table, $rows = '*', $join = null, $where = null, $order = null, $limit = null, $offset = null)
    {

        if (!$this->tableExists($table)) return false;

        try {
            $query = "SELECT $rows FROM $table";
            if ($join !== null) $query .= " $join";
            if ($where !== null) $query .= " WHERE $where";
            if ($order !== null) $query .= " ORDER BY $order";
            if ($limit !== null || $offset !== null) $query .= " LIMIT $offset, $limit";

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
     * Function for Update Data into Database
     */

    public function update($table, $params = [], $where = null, $redirect)
    {
        if (!$this->tableExists($table)) return false;

        $setClauses = [];

        foreach (array_keys($params) as $columns) {
            $setClauses[] = "$columns = :$columns";
        }

        $toString = implode(', ', $setClauses);

        $sql = "UPDATE $table SET $toString";
        if ($where !== null) {
            $sql .= " WHERE $where";
        }

        try {

            $this->conn->beginTransaction();


            $stmt = $this->conn->prepare($sql);

            $result = $stmt->execute($params);

            if ($result) {
                $this->conn->commit();
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->conn->rollBack();
            $this->error[] = 'Error in update data ' . $e->getMessage();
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
    /**
     * Function to toggle invoice status
     */
    public function statusUpdate($table, $id, $redirect)
    {
        if (!$this->tableExists($table)) return false;


        try {
            // Use correct column name
            $stmt = $this->conn->prepare("SELECT * FROM $table WHERE invoice_id = ?");
            $stmt->execute([$id]);
            $invoice = $stmt->fetch();

            if (!$invoice) {
                die("Invoice not found.");
            }

            // Toggle status
            $newStatus = ($invoice['status'] === 'active') ? 'inactive' : 'active';

            $sql = $this->conn->prepare("UPDATE $table SET status = ? WHERE invoice_id = ?");
            $result = $sql->execute([$newStatus, $id]);

            if ($result) {
                header('Location: ' . $redirect);
                exit;
            } else {
                die("Failed to update status.");
            }
        } catch (Exception $e) {
            die("Error updating status: " . $e->getMessage());
        }
    }

    /**
     * Function for Pagination
     */
    public function paginator($table, $pageNo, $limit)
    {
        if (!$this->tableExists($table)) return false;

        if (empty($pageNo)) {
            $this->error[] = "Page no is required";
            return false;
        }

        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM $table");
        $stmt->execute();
        $totalRows = $stmt->fetch()['total'];
        $totalPages = ceil($totalRows / $limit);


        if ($totalRows > 5) {

            echo '<nav aria-label="Page navigation example">
                <ul class="pagination justify-content-end">';

            if ($pageNo > 1) {
                echo ' <li class="page-item">
                <a href="?page=' . ($pageNo - 1) . '" class="page-link">Previous</a>
            </li>';
            } else {
                echo '<li class="page-item disabled">
                <span class="page-link">Previous</span>
            </li>';
            }

            for ($i = 1; $i <= $totalPages; $i++) {
                $activeClass = ($i == $pageNo) ? 'active' : '';
                echo "<li class='page-item'><a class='page-link " . $activeClass . "' href='?page=" . $i . "'>$i</a></li>";
            }


            if ($pageNo < $totalPages) {
                echo ' <li class="page-item">
                <a href="?page=' . ($pageNo + 1) . '" class="page-link">Next</a>
            </li>';
            } else {
                echo '<li class="page-item disabled">
                <span class="page-link">Next</span>
            </li>';
            }

            echo '</ul>
          </nav>';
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