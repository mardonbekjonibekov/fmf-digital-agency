// Навигация на мобильных устройствах раскрывается без сторонних библиотек.
const menuToggle = document.querySelector(".menu-toggle");
const mainNav = document.querySelector(".main-nav");

menuToggle?.addEventListener("click", () => {
  const isOpen = mainNav.classList.toggle("is-open");
  menuToggle.setAttribute("aria-expanded", String(isOpen));
});

// После выбора пункта меню мобильная панель закрывается, чтобы не перекрывать контент.
mainNav?.querySelectorAll("a").forEach((link) => {
  link.addEventListener("click", () => {
    mainNav.classList.remove("is-open");
    menuToggle?.setAttribute("aria-expanded", "false");
  });
});

// Вкладки состава позволяют показать интерактивность без перегрузки страницы текстом.
const tabs = document.querySelectorAll(".tab");
const panels = document.querySelectorAll(".tab-panel");

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    const target = tab.dataset.tab;

    tabs.forEach((item) => {
      const isActive = item === tab;
      item.classList.toggle("is-active", isActive);
      item.setAttribute("aria-selected", String(isActive));
    });

    panels.forEach((panel) => {
      panel.classList.toggle("is-active", panel.dataset.panel === target);
    });
  });
});

// FAQ реализован аккордеоном: одновременно открыт только один ответ.
document.querySelectorAll(".accordion-item").forEach((item) => {
  const button = item.querySelector("button");

  button?.addEventListener("click", () => {
    const shouldOpen = !item.classList.contains("is-open");

    document.querySelectorAll(".accordion-item").forEach((accordionItem) => {
      accordionItem.classList.remove("is-open");
      accordionItem.querySelector("button")?.setAttribute("aria-expanded", "false");
    });

    if (shouldOpen) {
      item.classList.add("is-open");
      button.setAttribute("aria-expanded", "true");
    }
  });
});

// В тестовой форме проверяются обязательные поля и показывается успешное состояние.
const orderForm = document.querySelector(".order-form");
const formStatus = document.querySelector(".form-status");

orderForm?.addEventListener("submit", (event) => {
  event.preventDefault();

  if (!orderForm.checkValidity()) {
    formStatus.textContent = "Пожалуйста, заполните имя и телефон.";
    return;
  }

  formStatus.textContent = "Спасибо! Заявка принята.";
  orderForm.reset();
});
