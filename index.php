<?php

require "config.php";
require "controller/TaskController.php";
require "view/layouts/header.php";

$tasks = new TaskController();
$page = "";

if (isset($_GET["page"])) {
    $page = $_GET["page"];
}

switch ($page) {
    case "tasks-create":
        $tasks->create();
        break;

    case "tasks-create-action":
        $tasks->createAction();
        break;

    case "tasks-edit":
        $tasks->edit();
        break;

    case "tasks-edit-action":
        $tasks->editAction();
        break;

    case "tasks-delete":
        $tasks->deleteAction();
        break;

    default:
        $tasks->index();
}

require "view/layouts/footer.php";
