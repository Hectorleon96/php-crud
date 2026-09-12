<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$updateSessionErrors = $_SESSION["edit_task_form_response"] ?? null;
unset($_SESSION['edit_task_form_response']);

$updatedMessage = $updateSessionErrors["msg"] ?? null;
$updatedMessageType = $updateSessionErrors["msg_type"] ?? null;

$taskId = $task["data"]["id"] ?? null;
$title = $task["data"]["title"] ?? '';
$description = $task["data"]["description"] ?? '';

$message = $task["msg"] ?? null;
$messageType = $task["msg_type"] ?? null;

$msg = $updatedMessage ?? $message;
$msgType = $updatedMessageType ?? $messageType;

?>

<div class="view-header">
    <h2>Edit Task</h2>
    <a href="<?php echo urlsite ?>/?page=tasks">← All Tasks</a>
</div>

<div id="message-container"
    <?php if ($msg && $task["data"] != null): ?>
    data-msg="<?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?>"
    data-type="<?php echo htmlspecialchars($msgType, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>>
</div>

<div class="task-edit-container">

    <?php if ($task["data"] == null): ?>

        <div>
            <p class="<?php echo $msgType == "error"  ? 'error-text' : 'success-text' ?>">
                <?php echo $msg ?>
            </p>
        </div>

    <?php else: ?>

        <form
            action="<?php echo urlsite ?>/?page=tasks-edit-action"
            method="post"
            class="task-edit-form">

            <input
                type="hidden"
                name="id"
                value="<?php echo htmlspecialchars($taskId) ?>" />

            <label for="title">
                Title
                <input
                    id="title"
                    type="text"
                    name="title"
                    class="edit-task-field"
                    value="<?php echo htmlspecialchars($title) ?>" />
            </label>

            <label for="description">
                Description
                <input
                    id="description"
                    type="text"
                    name="description"
                    class="edit-task-field"
                    value="<?php echo htmlspecialchars($description) ?>" />
            </label>

            <button type="submit">Save</button>
        </form>

    <?php endif; ?>

</div>

