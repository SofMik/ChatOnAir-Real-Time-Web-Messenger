document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".notify-icon").forEach((icon) => {
    icon.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();

      const contactId = icon.dataset.contactId;

      fetch("/ChatOnAir/public/messages/toggleNotifications", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: new URLSearchParams({
          contact_id: contactId,
          csrf_token: window.csrfToken,
        }),
      })
        .then((r) => r.json())
        .then((data) => {
          if (data.status === "ok") {
            if (data.value == 1) {
              icon.textContent = "🔔";
              icon.classList.remove("muted");
            } else {
              icon.textContent = "🔕";
              icon.classList.add("muted");
            }
            // Если открыт чат с этим контактом — обновляем notify
            const chatEl = document.getElementById("chat");
            if (chatEl) {
              chatEl.dataset.notify = data.value;
            }
          }
        });
    });
  });
});

document.getElementById("burgerContacts").addEventListener("click", () => {
  document.querySelector(".contacts-panel").classList.toggle("open");
});

document.getElementById("burgerNav").addEventListener("click", () => {
  document.querySelector(".nav-panel").classList.toggle("open");
});
