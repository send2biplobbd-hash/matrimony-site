(() => {
    "use strict";

    const site = window.I18N?.site ?? {};
    const t = (key, fallback) => site[key] ?? fallback;

    const header = document.querySelector(".site-header");
    const navToggle = document.querySelector("[data-nav-toggle]");
    const mobileMenu = document.getElementById("mobile-menu");
    const backToTop = document.querySelector(".back-to-top");
    const filters = document.querySelector(".filters");
    const filtersToggle = document.querySelector("[data-filters-toggle]");

    const onScroll = () => {
        if (header) {
            header.classList.toggle("is-scrolled", window.scrollY > 8);
        }

        if (backToTop) {
            backToTop.classList.toggle("is-visible", window.scrollY > 520);
        }
    };

    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }

    if (navToggle && mobileMenu) {
        const closeMenu = () => {
            mobileMenu.classList.remove("is-open");
            navToggle.setAttribute("aria-expanded", "false");
        };

        navToggle.addEventListener("click", () => {
            const isOpen = mobileMenu.classList.toggle("is-open");
            navToggle.setAttribute("aria-expanded", String(isOpen));
        });

        mobileMenu.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", closeMenu);
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                closeMenu();
            }
        });
    }

    if (filtersToggle && filters) {
        filtersToggle.addEventListener("click", () => {
            const isOpen = filters.classList.toggle("is-open");
            filtersToggle.setAttribute("aria-expanded", String(isOpen));

            const label = filtersToggle.querySelector("span");
            if (label) {
                label.textContent = isOpen
                    ? t("filters_hide", "ফিল্টার লুকান")
                    : t("filters_show", "ফিল্টার");
            }
        });
    }

    document.querySelectorAll("[data-auto-submit]").forEach((control) => {
        control.addEventListener("change", () => control.form?.requestSubmit());
    });

    document.querySelectorAll("[data-toggle-password]").forEach((button) => {
        button.addEventListener("click", () => {
            const input = document.getElementById(button.dataset.togglePassword);

            if (!input) {
                return;
            }

            const isPassword = input.type === "password";
            input.type = isPassword ? "text" : "password";
            button.setAttribute(
                "aria-label",
                isPassword ? t("password_hide", "পাসওয়ার্ড লুকান") : t("password_show", "পাসওয়ার্ড দেখুন"),
            );
        });
    });

    document.querySelectorAll(".flash").forEach((flash) => {
        const hide = () => {
            flash.classList.add("is-hiding");
            window.setTimeout(() => flash.remove(), 320);
        };

        flash.querySelector(".flash__close")?.addEventListener("click", hide);
        window.setTimeout(hide, 6500);
    });

    let toastTimer;

    const showToast = (message) => {
        let toast = document.querySelector(".toast");

        if (!toast) {
            toast = document.createElement("div");
            toast.className = "toast";
            document.body.appendChild(toast);
        }

        toast.textContent = message;
        window.requestAnimationFrame(() => toast.classList.add("is-visible"));
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove("is-visible"), 2800);
    };

    window.showToast = showToast;

    document.querySelectorAll("[data-copy-link]").forEach((button) => {
        button.addEventListener("click", async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                showToast(t("copy_success", "প্রোফাইল লিংক কপি হয়েছে"));
            } catch {
                showToast(t("copy_error", "লিংক কপি করা যায়নি"));
            }
        });
    });

    document.querySelectorAll("[data-newsletter]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            showToast(t("newsletter_success", "ধন্যবাদ! আপনার ইমেইল সংরক্ষণ করা হয়েছে।"));
            form.reset();
        });
    });
})();
