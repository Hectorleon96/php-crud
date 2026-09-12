export function renderMessage(msg, msgType) {
  const container = document.getElementById("message-container");
  if (!container) return;

  const messageElement = document.createElement("div");
  messageElement.className =
    msgType === "error" ? "error-text" : "success-text";
  messageElement.textContent = msg;

  container.appendChild(messageElement);

  setTimeout(() => {
    messageElement.remove();
  }, 5000);
}

const container = document.getElementById("message-container");
if (container && container.dataset.msg) {
  renderMessage(container.dataset.msg, container.dataset.type);
}
