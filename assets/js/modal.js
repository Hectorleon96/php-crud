export function deleteTaskModal(taskId) {
  console.log("Delete task with id:", taskId);
}

document.addEventListener("click", (event) => {
  const button = event.target.closest("[data-delete-btn]");

  if (button) {
    const taskId = button.getAttribute("data-delete-btn");
    deleteTaskModal(taskId);
  }
});
