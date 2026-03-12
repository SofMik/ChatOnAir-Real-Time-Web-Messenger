document.addEventListener("DOMContentLoaded", () => {
  const menu = document.getElementById("msg-menu");
  const input = document.getElementById("messageInput");
  const messagesDiv = document.getElementById("messages");

  let currentMessageId = null;
  let currentMessageElement = null;

  // Открытие меню по правому клику
  document.addEventListener("contextmenu", function (e) {
    const msg = e.target.closest(".message");
    if (!msg) return;

    // Если сообщение удалено — меню не показываем
    if (msg.classList.contains("deleted")) return;

    e.preventDefault();

    currentMessageId = msg.dataset.id;
    currentMessageElement = msg;

    menu.style.left = e.pageX + "px";
    menu.style.top = e.pageY + "px";
    menu.style.display = "block";
  });

  // Скрытие меню
  document.addEventListener("click", function () {
    menu.style.display = "none";
  });

  // Клики по пунктам меню
  menu.addEventListener("click", function (e) {
    const action = e.target.dataset.action;
    if (!action) return;

    if (action === "edit") {
      startEditMessage();
    }

    if (action === "delete") {
      deleteMessage();
    }

    if (action === "forward") {
      openForwardModal();
    }

    menu.style.display = "none";
  });

  // Начать редактирование
  function startEditMessage() {
    if (!currentMessageElement) return;

    const text = currentMessageElement.querySelector(".text").innerText;

    input.value = text;
    input.focus();

    input.dataset.editing = currentMessageId;
  }

  // Удаление сообщения
  function deleteMessage() {
    if (!currentMessageId) return;

    fetch("/ChatOnAir/public/messages/delete", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        message_id: currentMessageId,
        csrf_token: window.csrfToken,
      }),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.status === "ok") {
          currentMessageElement.querySelector(".text").innerText =
            "Message deleted";

          const meta = currentMessageElement.querySelector(".meta");
          if (meta) meta.innerText = "deleted";

          currentMessageElement.style.background = "#e0e0e0";
          currentMessageElement.classList.add("deleted");
        }
      });
  }

  function openForwardModal() {
    const modal = document.getElementById("forward-modal");
    const list = document.getElementById("forward-contact-list");

    fetch("/ChatOnAir/public/contacts/list")
      .then((res) => res.json())
      .then((contacts) => {
        list.innerHTML = "";

        contacts.forEach((c) => {
          const div = document.createElement("div");
          div.style.padding = "8px";
          div.style.cursor = "pointer";
          div.style.borderBottom = "1px solid #eee";
          div.innerText = c.nickname || c.email;

          div.onclick = () => forwardToUser(c.id);

          list.appendChild(div);
        });

        modal.style.display = "flex";
      });
  }

  function forwardToUser(targetUserId) {
    fetch("/ChatOnAir/public/messages/forward", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        message_id: currentMessageId,
        target_user_id: targetUserId,
        csrf_token: window.csrfToken,
      }),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.status === "ok") {
          // Открываем чат с этим пользователем
          window.location =
            "/ChatOnAir/public/chats/open?contact_id=" + targetUserId;
        }
      });
  }
});
