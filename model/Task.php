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
        try {

            $query = $this->_connection->connect();
            $response = $query->prepare("SELECT * FROM tasks");
            $response->execute();
            $this->_connection->disconnect();

            return $response->fetchAll();
        } catch (PDOException $error) {
            echo "Something went wrong fetching tasks list";
        }
    }

    public function getTaskById(string $taskId)
    {
        $response = array(
            "data" => null,
            "msg" => null,
            "msg_type" => "success",
        );

        try {
            $query = $this->_connection->connect();
            $queryResponse = $query->prepare("SELECT * FROM tasks WHERE id = :id");
            $queryResponse->execute([
                ':id' => $taskId,
            ]);

            $this->_connection->disconnect();
            $task = $queryResponse->fetch(PDO::FETCH_ASSOC);

            if ($task) {
                $response["data"] = $task;
            } else {
                $response["msg"] = "Task not found";
                $response["msg_type"] = "error";
            }

            return $response;
        } catch (PDOException $error) {
            $response["msg"] = "Something went wrong";
            $response["msg_type"] = "error";
            return $response;
        }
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
