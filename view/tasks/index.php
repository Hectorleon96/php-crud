<div class="view-header">
    <h2>All Tasks</h2>
    <a href="<?php echo urlsite ?>/?page=tasks-create">Create Task</a>
</div>

<div class="tasks-list">
    <?php if (count($tasksList) > 0): ?>
        <?php foreach ($tasksList as $task): ?>
            <div class="task-item">
                <div class="task-item--data">
                    <h3>
                        <?php echo htmlspecialchars($task['title']); ?>
                    </h3>
                    <p>
                        <?php echo htmlspecialchars($task['description']); ?>
                    </p>
                </div>
                
                <div class="task-item--actions">
                    <a href="<?php echo urlsite; ?>/?page=tasks-edit&task=<?php echo urlencode($task['id']); ?>">
                        Edit
                    </a>
                    <button type="button" data-delete-btn="<?php echo htmlspecialchars($task['id']); ?>">
                        Delete
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No tasks created.</p>
    <?php endif; ?>
</div>