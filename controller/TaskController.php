<?php

require "model/Task.php";

session_start();

class TaskController
{
    public function index()
    {
        $tasks = new Task();
        $tasksList = $tasks->getTasks();
        require "view/tasks/index.php";
    }

    public function create()
    {
        require "view/tasks/create.php";
    }

    public function createTaskAction()
    {
        $controllerResponse = array(
            'msg' => "",
            'created' => false,
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? ''
        );

        if (isset($_POST["title"]) && trim($_POST["title"]) !== "") {

            $title = trim($_POST["title"]);
            $description = isset($_POST["description"]) ? trim($_POST["description"]) : "";
            $tasks = new Task();
            $response = $tasks->createTask($title, $description);

            if ($response["created"] == false && isset($response["msg"])) {
                $controllerResponse["msg"] = $response["msg"];
            } else {
                $controllerResponse["created"] = true;
                $controllerResponse["msg"] = "Task created successfully!";
            }
        } else {
            $controllerResponse["msg"] = "Title is required";
        }

        $_SESSION["form_response"] = $controllerResponse;
        header("location:" . urlsite . "?page=tasks-create");
        exit;
    }

    public function edit()
    {
        $tasks = new Task();
        $taskId = $_GET["task"];
        $task = $tasks->getTaskById($taskId);
        require "view/tasks/edit.php";
    }
}
