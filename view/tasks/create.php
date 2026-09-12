<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = $_SESSION["form_response"] ?? null;
unset($_SESSION['form_response']);

$controllerMessage = $errors['msg'] ?? null;
$created = $errors["created"] ?? null;
$oldTitle = $errors['title'] ?? '';
$oldDescription = $errors['description'] ?? '';

?>

<div class="view-header">
    <h2>Create Task</h2>
    <a href="<?php echo urlsite ?>/?page=tasks">← All Tasks</a>
</div>

<div class="task-create-container">
    <form
        action="<?php echo urlsite ?>/?page=tasks-create-action"
        method="post"
        class="task-create-form">

        <label for="title">
            Title
            <?php if ($controllerMessage): ?>
                <p class=<?php echo $created == true ? "success-text" : "error-text" ?>>
                    <?php echo htmlspecialchars($controllerMessage); ?>
                </p>
            <?php endif; ?>

            <input
                id="title"
                type="text"
                name="title"
                class="new-task-field"
                value="<?php echo $created ? '' : htmlspecialchars($oldTitle); ?>"
                required>
        </label>

        <label for="description">
            Description
            <input
                id="description"
                type="text"
                name="description"
                class="new-task-field"
                value="<?php echo $created ? '' : htmlspecialchars($oldDescription); ?>" />
        </label>

        <button type="submit">Create</button>
    </form>
</div>