<?php

require "config.php";
require "view/layouts/header.php";

$page = "";

if (isset($_GET["page"])) {
    $page = $_GET["page"];
}

switch ($page) {
    case "login":
        echo "login view";
        break;

    case "tasks":
        require "controller/TaskController.php";
        $tasks = new TaskController();
        $tasks->index();
        break;

    case "tasks-create":
        require "controller/TaskController.php";
        $tasks = new TaskController();
        $tasks->create();
        break;

    case "tasks-create-action":
        require "controller/TaskController.php";
        $tasks = new TaskController();
        $tasks->createAction();
        break;

    case "tasks-edit":
        require "controller/TaskController.php";
        $tasks = new TaskController();
        $tasks->edit();
        break;

    case "tasks-edit-action":
        require "controller/TaskController.php";
        $tasks = new TaskController();
        $tasks->editAction();
        break;

    case "tasks-delete":
        echo "task delete view";
        break;

    default:
        echo "Welcome";
}

require "view/layouts/footer.php";
