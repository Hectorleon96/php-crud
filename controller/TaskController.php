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

    public function createAction()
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

    public function editAction()
    {
        $editActionResponse = array(
            "msg" => null,
            "msg_type" => "success",
        );

        $id = $_POST["id"];
        $title = trim($_POST["title"]);
        $description = isset($_POST["description"]) ? trim($_POST["description"]) : "";

        if (!isset($id) || !isset($title)) {
            $editActionResponse["msg"] = "Some data of the task is not found";
            $editActionResponse["msg_type"] = "error";
        } else {
            $tasks = new Task();
            $response = $tasks->editTask($id, $title, $description);

            $editActionResponse["msg"] = $response["msg"] ?? "No changes made";

            if ($response["updated"] == false) {
                $editActionResponse["msg_type"] = "error";
            }

            $_SESSION["edit_task_form_response"] = $editActionResponse;
            header("location:" . urlsite . "?page=tasks-edit&task=" . $id);
            exit;
        }
    }
}
