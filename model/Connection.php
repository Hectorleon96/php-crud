<?php

class Connection
{
    public PDO | null $_connection;

    public function connect()
    {
        try {
            $this->_connection = new PDO("mysql:host=localhost;dbname=" . DB_NAME, DB_USER, DB_PASS);
            $this->_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->_connection;
        } catch (PDOException $error) {
            return $error->getMessage();
        }
    }

    public function disconnect()
    {
        $this->_connection = null;
    }
}
