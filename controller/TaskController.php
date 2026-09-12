<?php

require "model/Task.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class TaskController
{
    public Task $_tasks;

    public function __construct()
    {
        $this->_tasks = new Task();
    }

    public function index()
    {
        $tasksList = $this->_tasks->getTasks();
        require "view/tasks/index.php";
    }

    public function create()
    {
        require "view/tasks/create.php";
    }

    public function createAction()
    {

        $controllerResponse = array(
            'insertId' => null,
            'msg' => "",
            'created' => false,
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? ''
        );

        if (isset($_POST["title"]) && trim($_POST["title"]) !== "") {

            $title = trim($_POST["title"]);
            $description = isset($_POST["description"]) ? trim($_POST["description"]) : "";
            $response = $this->_tasks->createTask($title, $description);

            if ($response["created"] == false && isset($response["msg"])) {
                $controllerResponse["msg"] = $response["msg"];
            } else {
                $controllerResponse["created"] = true;
                $controllerResponse["msg"] = "Task created successfully!";
                $controllerResponse["insertId"] = $response["id"];
            }
        } else {
            $controllerResponse["msg"] = "Title is required";
        }

        $_SESSION["form_response"] = $controllerResponse;

        $redirectResolve = $controllerResponse["created"] == false ? "?page=tasks-create" : "";
        $redirectUrl = "location:" . urlsite . "/" . $redirectResolve;

        header($redirectUrl);
        exit;
    }


    public function edit()
    {
        $taskId = $_GET["task"];
        $task = $this->_tasks->getTaskById($taskId);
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
            $response = $this->_tasks->editTask($id, $title, $description);

            $editActionResponse["msg"] = $response["msg"] ?? "No changes made";

            if ($response["updated"] == false) {
                $editActionResponse["msg_type"] = "error";
            }

            $_SESSION["edit_task_form_response"] = $editActionResponse;
            header("location:" . urlsite . "?page=tasks-edit&task=" . $id);
            exit;
        }
    }

    public function deleteAction()
    {

        $deleteActionResponse = array(
            "msg" => null,
            "msg_type" => "success",
        );

        $taskId = $_POST["id"];

        if (!isset($taskId)) {
            $deleteActionResponse["msg"] = "The task can't be deleted";
            $deleteActionResponse["msg_type"] = "error";
        } else {
            $result = $this->_tasks->deleteTask($taskId);

            $deleteActionResponse["msg"] = $result["msg"];

            if ($result["deleted"] == false) {
                $deleteActionResponse["msg_type"] = "error";
            }

            $_SESSION["form_response"] = $deleteActionResponse;
            header("location:" . urlsite . "/");
            exit;
        }
    }
}
