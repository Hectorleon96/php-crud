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

<div class="tasks-list">
    <?php if (count($tasksList) > 0): ?>
        <?php foreach ($tasksList as $task): ?>
            <div class="task-item">
                <div class="task-item--data">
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