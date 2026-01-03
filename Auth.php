<?php

/**
 * Class for User Authentication 
 * 
 */

class Auth extends Database
{


    /**
     * Function user Registration
     */
    public function store($table, $fullname, $email, $password)
    {
        if (!$this->tableExists($table)) return false;

        try{

        }catch(Exception $e){
            $this->error[] = ''
        }
    }
}