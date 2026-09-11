<div class="view-header">
    <h2>Edit Task</h2>
    <a href="<?php echo urlsite ?>/?page=tasks">← All Tasks</a>
</div>

<div class="task-edit-container">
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
                class="edit-task-field">
        </label>

        <label for="description">
            Description
            <input
                id="description"
                type="text"
                name="description"
                class="edit-task-field" />
        </label>

        <button type="submit">Save</button>
    </form>
</div>