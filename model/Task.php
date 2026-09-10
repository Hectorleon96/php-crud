<?php

require "model/Connection.php";

class Task
{
    private Connection $_connection;

    public function __construct()
    {
        $this->_connection = new Connection();
    }

    public function getTasks()
    {
        $query = $this->_connection->connect();
        $response = $query->prepare("SELECT * FROM tasks");
        $response->execute();
        $this->_connection->disconnect();
        return $response->fetchAll();
    }

    public function createTask(string $title, string $description)
    {
        try {

            $query = $this->_connection->connect();
            $response = $query->prepare(
                "INSERT INTO tasks (id, title, description) VALUES (:id, :title, :description);"
            );

            $response->execute([
                ':id' => NULL,
                ':title' => $title,
                ':description' => $description
            ]);

            $this->_connection->disconnect();

            return array([
                'created' => true,
            ]);
        } catch (PDOException $error) {
            return array([
                'created' => false,
                'msg' => $error->getMessage(),
            ]);
        }
    }
}
