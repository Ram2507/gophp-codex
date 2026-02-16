const nav = document.getElementById("mainNav");

const onScroll = () => {
  if (window.scrollY > 40) {
    nav.classList.add("scrolled");
  } else {
    nav.classList.remove("scrolled");
  }
};

window.addEventListener("scroll", onScroll);

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("in-view");
        observer.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.2 }
);

document.querySelectorAll(".reveal").forEach((el) => observer.observe(el));

const year = document.getElementById("year");
if (year) {
  year.textContent = new Date().getFullYear();
}

const bindPasswordToggles = () => {
  document.querySelectorAll("[data-password-toggle]").forEach((toggleButton) => {
    const targetSelector = toggleButton.getAttribute("data-target");
    if (!targetSelector) {
      return;
    }

    const passwordInput = document.querySelector(targetSelector);
    if (!passwordInput) {
      return;
    }

    toggleButton.addEventListener("click", () => {
      const shouldShow = passwordInput.type === "password";
      passwordInput.type = shouldShow ? "text" : "password";

      const icon = toggleButton.querySelector("i");
      if (icon) {
        icon.classList.toggle("bi-eye", shouldShow);
        icon.classList.toggle("bi-eye-slash", !shouldShow);
      }

      toggleButton.setAttribute("aria-label", shouldShow ? "Hide password" : "Show password");
      toggleButton.setAttribute("aria-pressed", shouldShow ? "true" : "false");
    });
  });
};

bindPasswordToggles();
