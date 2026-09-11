<div class="view-header">
    <h2>All Tasks</h2>
    <a href="<?php echo urlsite ?>/?page=tasks-create">Create Task</a>
</div>

<div class="tasks-list">
    <?php

    if (count($tasksList) > 0) {
        foreach ($tasksList as $task) {
            $title = $task["title"];
            $description = $task["description"];
            $editLink = urlsite . "/?page=tasks-edit&task=" . $task["id"];
            $deleteLink = urlsite . "/?page=tasks-delete&task=" . $task["id"];

            echo "
            <div class='task-item'>
                <div class='task-item--data'>
                    <h3>$title</h3>
                    <p>$description</p>
                </div>
                <div class='task-item--actions'>
                    <a href='$editLink'>Edit</a>
                    <a href='$deleteLink'>Delete</a>
                </div>
            </div>
        ";
        }
    } else {
        echo "<p>No tasks created yet.</p>";
    }

    ?>
</div>