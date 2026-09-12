<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sessionResponse = $_SESSION["form_response"] ?? null;
unset($_SESSION['form_response']);

$insertId = $sessionResponse["insertId"] ?? null;
$msg = $sessionResponse["msg"] ?? null;
$msgType = $sessionResponse["msg_type"] ?? null;

?>

<div class="view-header">
    <h2>All Tasks</h2>
    <a href="<?php echo urlsite ?>/?page=tasks-create">Create Task</a>
</div>

<dialog id="modal">
    <h2>¿Delete task?</h2>
    <p>
        ¿Are you sure to <span class="delete-string-warning">DELETE</span> task:<br> <span id="modal-task-title"></span>
    </p>

    <form method="post" action="<?php echo urlsite . "/?page=tasks-delete" ?>" class="delete-task-form">
        <input type="hidden" name="id" id="modal-task-id" value="" />
        <button type="button" class="btn-close">Cancelar</button>
        <button type="submit">Eliminar</button>
    </form>
</dialog>

<div id="message-container"
    <?php if ($msg): ?>
    data-msg="<?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?>"
    data-type="<?php echo htmlspecialchars($msgType, ENT_QUOTES, 'UTF-8'); ?>"
    <?php endif; ?>>
</div>

<div class="tasks-list">
    <?php if (count($tasksList) > 0): ?>
        <?php foreach ($tasksList as $task): ?>
            <div class="task-item <?php echo $insertId == $task["id"] ? 'inserted' : '' ?>">
                <div class="task-item--data">

                    <?php if ($insertId == $task["id"]): ?>
                        <p class="success-text__left">New</p>
                    <?php endif ?>

                    <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                    <p><?php echo htmlspecialchars($task['description']); ?></p>
                </div>

                <div class="task-item--actions">
                    <a href="<?php echo urlsite; ?>/?page=tasks-edit&task=<?php echo urlencode($task['id']); ?>">
                        Edit
                    </a>

                    <button type="button" class="btn-open"
                        data-id="<?php echo $task['id']; ?>"
                        data-title="<?php echo htmlspecialchars($task['title']); ?>">
                        Delete
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No tasks created.</p>
    <?php endif; ?>
</div>