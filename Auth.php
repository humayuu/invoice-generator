<?php

require './Database.php';

/**
 * Class for User Authentication 
 * 
 */

class Auth extends Database
{


    /**
     * Function user Registration
     */
    public function store($table, $fullname, $email, $password, $confirmPassword, $redirect)
    {
        // Check table is exists 
        if (!$this->tableExists($table)) return false;

        // Fields validations
        if (empty($fullname) || empty($email) || empty($password)) {
            $this->error[] = 'All Fields are required';
            return false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error[] = 'Invalid email address';
            return false;
        } elseif (strlen($password) < 8) {
            $this->error[] = 'Password must be in 8 characters';
            return false;
        } elseif ($password !== $confirmPassword) {
            $this->error[] = 'Password and confirm password must be matched';
            return false;
        }

        // Create Hash Password
        $hashPassword = password_hash($password, PASSWORD_DEFAULT);

        try {

            // Check if user is already exists or not
            $sql = $this->conn->prepare("SELECT * FROM $table");
            $sql->execute();
            $users = $sql->fetchAll();
            foreach ($users as $user) {
                if ($user['user_email'] == $email) {
                    $this->error[] = 'User is already exists.';
                    return false;
                }
            }

            // Register new user
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare("INSERT INTO $table (user_fullname, user_email, user_password) VALUES (:fullname, :email, :password)");
            $stmt->bindParam(':fullname', $fullname);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $hashPassword);
            $result = $stmt->execute();

            if ($result) {
                $this->conn->commit();

                // Redirect to inserted Location
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->conn->rollBack();
            $this->error[] = 'Error in user Registration ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for attempt user login
     */
    public function attempt($table, $email, $password, $redirect)
    {

        // Check table is exists 
        if (!$this->tableExists($table)) return false;

        // Fields validations
        if (empty($email) || empty($password)) {
            $this->error[] = 'All Fields are required';
            return false;
        }


        try {

            $stmt = $this->conn->prepare("SELECT * FROM $table WHERE user_email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if (!$user) {
                $this->error[] = 'Invalid user email';
                return false;
            }

            if (!password_verify($password, $user['user_password'])) {
                $this->error[] = 'Invalid user password';
                return false;
            }

            if (session_status() === PHP_SESSION_NONE) session_start();

            // Store user data to session variable
            $_SESSION['userLoggedIn'] = true;
            $_SESSION['userId']       = $user['id'];
            $_SESSION['userFullname'] = $user['user_fullname'];
            $_SESSION['userEmail']    = $user['user_email'];

            if ($redirect) {
                // Redirect to inserted Location
                header('Location: ' . $redirect);
                exit;
            }
        } catch (Exception $e) {
            $this->error[] = 'Error in user attempt to login ' . $e->getMessage();
            return false;
        }
    }

    /**
     * Function for Check user is LoggedIn 
     */
    public function checkUser($redirect)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['userLoggedIn']) || $_SESSION['userLoggedIn'] !== true) {
            // Redirect to inserted Location
            header('Location: ' . $redirect);
            exit;
        }
    }

    /**
     * Function for Check user is already LoggedIn 
     */
    public function loggedInUser($redirect)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (isset($_SESSION['userLoggedIn']) || $_SESSION['userLoggedIn'] == true) {
            // Redirect to inserted Location
            header('Location: ' . $redirect);
            exit;
        }
    }


    /**
     * Function for user Logout
     */
    public function logout($redirect)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_unset();
        if (session_destroy()) {
            // Redirect to inserted Location
            header('Location: ' . $redirect);
            exit;
        }
    }
}
