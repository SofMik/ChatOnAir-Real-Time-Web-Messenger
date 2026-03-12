document.addEventListener("DOMContentLoaded", () => {
  // ---------------------------------------------------------
  // 🟦 Функция форматирования даты (как в PHP)
  // ---------------------------------------------------------
  function formatDate(dateString) {
    const d = new Date(dateString);
    return d.toLocaleString("ru-RU", {
      day: "2-digit",
      month: "2-digit",
      year: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  }

  const chatEl = document.getElementById("chat");
  if (!chatEl) return;

  let notifyEnabled = chatEl.dataset.notify === "1";
  // Авто‑обновление notifyEnabled, если data-notify изменилось извне
  const observer = new MutationObserver(() => {
    notifyEnabled = chatEl.dataset.notify === "1";
  });

  observer.observe(chatEl, {
    attributes: true,
    attributeFilter: ["data-notify"],
  });
  const chatId = parseInt(chatEl.dataset.chatId, 10);
  const userId = parseInt(chatEl.dataset.userId, 10);
  const messagesDiv = document.getElementById("messages");
  const input = document.getElementById("messageInput");
  const sendBtn = document.getElementById("sendBtn");

  let lastId = 0;

  function playNotifySound() {
    if (document.hidden) return; // вкладка не активна → не играем звук

    const audio = document.getElementById("notifySound");
    if (audio) audio.play().catch(() => {});
  }

  const lastMsg = messagesDiv.querySelector(".message:last-of-type");
  if (lastMsg && lastMsg.dataset.id) {
    lastId = parseInt(lastMsg.dataset.id, 10);
  }

  function scrollToBottom() {
    messagesDiv.scrollTop = messagesDiv.scrollHeight;
  }
  scrollToBottom();

  // ----------------------------------------------------
  // ОТПРАВКА НОВОГО СООБЩЕНИЯ ИЛИ РЕДАКТИРОВАНИЕ
  // ----------------------------------------------------
  sendBtn.addEventListener("click", async () => {
    const text = input.value.trim();
    if (!text) return;

    const editingId = input.dataset.editing;

    // ----------------------------------------------------
    // 🔥 РЕДАКТИРОВАНИЕ
    // ----------------------------------------------------
    if (editingId) {
      try {
        const res = await fetch("/ChatOnAir/public/messages/edit", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({
            message_id: editingId,
            text: text,
            csrf_token: window.csrfToken,
          }),
        });

        const data = await res.json();
        if (data.status === "ok") {
          const msg = document.querySelector(
            `.message[data-id="${editingId}"]`,
          );
          if (msg) {
            msg.querySelector(".text").innerText = text;

            const meta = msg.querySelector(".meta");
            if (meta) {
              meta.innerText = "edited • " + formatDate();
            }
          }

          input.value = "";
          delete input.dataset.editing;
        }
      } catch (e) {
        console.error("Edit error", e);
      }

      return;
    }

    // ----------------------------------------------------
    // 🔥 ОТПРАВКА НОВОГО СООБЩЕНИЯ
    // ----------------------------------------------------
    input.value = "";
    sendBtn.disabled = true;

    try {
      const res = await fetch("/ChatOnAir/public/messages/send", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
          chat_id: chatId,
          text: text,
          csrf_token: window.csrfToken,
        }),
      });

      const data = await res.json();
      if (data.status === "ok") {
        const div = document.createElement("div");
        div.classList.add("message");
        div.dataset.id = data.id;

        div.style.padding = "6px 10px";
        div.style.borderRadius = "6px";
        div.style.maxWidth = "70%";
        div.style.margin = "4px 0";
        div.style.alignSelf = "flex-end";
        div.style.background = "#d1ffd1";

        div.innerHTML = `
                    <div><strong>You</strong></div>
                    <div class="text">${text}</div>
                    <div class="meta" style="font-size:11px; opacity:0.6;">${formatDate(new Date())}</div>
                `;

        messagesDiv.appendChild(div);
        lastId = data.id;
        scrollToBottom();
      }
    } catch (e) {
      console.error("Send error", e);
    }

    sendBtn.disabled = false;
  });

  // ----------------------------------------------------
  // LONG POLLING — НОВЫЕ СООБЩЕНИЯ
  // ----------------------------------------------------
  async function poll() {
    try {
      const res = await fetch(
        `/ChatOnAir/public/messages/poll?chat_id=${chatId}&last_id=${lastId}`,
      );
      const data = await res.json();

      if (Array.isArray(data) && data.length > 0) {
        data.forEach((msg) => {
          // 🔥 Защита от дублей
          if (document.querySelector(`.message[data-id="${msg.id}"]`)) {
            lastId = msg.id;
            return;
          }

          // 🔊 Проигрываем звук, если сообщение НЕ от меня

          if (msg.user_id != userId && notifyEnabled) {
            playNotifySound();
          }

          const div = document.createElement("div");
          div.classList.add("message");
          div.dataset.id = msg.id;

          div.style.padding = "6px 10px";
          div.style.borderRadius = "6px";
          div.style.maxWidth = "70%";
          div.style.margin = "4px 0";
          div.style.alignSelf =
            msg.user_id == userId ? "flex-end" : "flex-start";
          div.style.background = msg.user_id == userId ? "#d1ffd1" : "#f1f1f1";

          // 🔥 Обработка удалённых и отредактированных сообщений
          let textContent;
          let metaText;

          if (msg.is_deleted == 1) {
            textContent = "Message deleted";
            metaText = "deleted";
            div.style.background = "#e0e0e0";
            div.classList.add("deleted");
          } else if (msg.is_edited == 1) {
            textContent = msg.text;
            metaText = `edited • ${formatDate(msg.updated_at)}`;
          } else {
            textContent = msg.text;
            metaText = msg.created_at;
          }

          div.innerHTML = `
                        <div><strong>${msg.user_id == userId ? "You" : msg.nickname || msg.email}</strong></div>
                        <div class="text">${textContent}</div>
                        <div class="meta" style="font-size:11px; opacity:0.6;">${metaText}</div>
                    `;

          messagesDiv.appendChild(div);
          lastId = msg.id;
        });

        scrollToBottom();
      }
    } catch (e) {
      console.error("Poll error", e);
    }

    setTimeout(poll, 1000);
  }

  // 🔥 Первый запуск poll() — задержка, чтобы избежать дубля первого сообщения
  setTimeout(poll, 1500);
});
