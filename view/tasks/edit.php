<?php

$title = $task["data"]["title"] ?? '';
$description = $task["data"]["description"] ?? '';

$message = $task["msg"];
$messageType = $task["msg_type"];

?>

<div class="view-header">
    <h2>Edit Task</h2>
    <a href="<?php echo urlsite ?>/?page=tasks">← All Tasks</a>
</div>

<div class="task-edit-container">

    <?php if ($task["data"] == null): ?>

        <div>
            <p class="<?php echo $messageType == "error"  ? 'error-text' : 'success-text' ?>">
                <?php echo $message ?>
            </p>
        </div>

    <?php else: ?>

        <form
            action="<?php echo urlsite ?>/?page=tasks-edit-action"
            method="post"
            class="task-edit-form">

            <label for="title">
                Title

                <input
                    id="title"
                    type="text"
                    name="title"
                    class="edit-task-field"
                    value="<?php echo htmlspecialchars($title) ?>">
            </label>

            <label for="description">
                Description
                <input
                    id="description"
                    type="text"
                    name="description"
                    class="edit-task-field"
                    value="<?php echo htmlspecialchars($description) ?>">
            </label>

            <button type="submit">Save</button>
        </form>


    <?php endif; ?>

</div>