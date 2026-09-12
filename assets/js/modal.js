const modal = document.getElementById("modal");
const openButtons = document.querySelectorAll(".btn-open");
const closeButton = modal?.querySelector(".btn-close");
const modalInputId = document.getElementById("modal-task-id");
const modalTaskTitle = document.getElementById("modal-task-title");

openButtons.forEach((boton) => {
  boton.addEventListener("click", () => {
    const taskId = boton.getAttribute("data-id");
    const taskTitle = boton.getAttribute("data-title");

    modalInputId.value = taskId;
    modalTaskTitle.textContent = taskTitle;

    modal.showModal();
  });
});

closeButton?.addEventListener("click", () => {
  modal.close();
});

modal?.addEventListener("click", (e) => {
  const dimensions = modal.getBoundingClientRect();
  if (
    e.clientX < dimensions.left ||
    e.clientX > dimensions.right ||
    e.clientY < dimensions.top ||
    e.clientY > dimensions.bottom
  ) {
    modal.close();
  }
});
