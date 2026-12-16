import { createAirportPicker } from "./airports";
import { createDatePicker } from "./datepicker";

window.safwaAirportPicker = createAirportPicker;
window.safwaDatePicker = createDatePicker;

let pageAbortController = null;
let revealObserver = null;

function cleanupPageHandlers() {
    if (pageAbortController) {
        pageAbortController.abort();
        pageAbortController = null;
    }

    if (revealObserver) {
        revealObserver.disconnect();
        revealObserver = null;
    }
}

function getLocalToday() {
    const today = new Date();

    return new Date(today.getTime() - today.getTimezoneOffset() * 60000)
        .toISOString()
        .split("T")[0];
}

function initNavbar(signal) {
    const navbar = document.getElementById("mainNavbar");

    if (navbar) {
        function updateNavbar() {
            if (window.scrollY > 30) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        }

        window.addEventListener("scroll", updateNavbar, {
            passive: true,
            signal,
        });

        updateNavbar();
    }

    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {
        function closeMenu() {
            navLinks.classList.remove("show");
            menuToggle.setAttribute("aria-expanded", "false");
            menuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
        }

        menuToggle.addEventListener(
            "click",
            () => {
                const isOpen = navLinks.classList.toggle("show");

                menuToggle.setAttribute("aria-expanded", String(isOpen));
                menuToggle.innerHTML = isOpen
                    ? '<i class="fa-solid fa-xmark"></i>'
                    : '<i class="fa-solid fa-bars"></i>';
            },
            { signal },
        );

        navLinks.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", closeMenu, { signal });
        });

        window.addEventListener(
            "resize",
            () => {
                if (window.innerWidth > 767) {
                    closeMenu();
                }
            },
            { signal },
        );
    }
}

function initRevealAnimations() {
    const revealElements = document.querySelectorAll(".reveal");

    if (revealElements.length === 0) {
        return;
    }

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    if (reduceMotion || !("IntersectionObserver" in window)) {
        revealElements.forEach((element) => {
            element.classList.add("show");
        });
        return;
    }

    revealObserver = new IntersectionObserver(
        (entries, observerInstance) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                    observerInstance.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.05,
            rootMargin: "0px 0px -20px 0px",
        },
    );

    revealElements.forEach((element) => {
        const rect = element.getBoundingClientRect();
        const isInInitialViewport =
            rect.top < window.innerHeight && rect.bottom > 0;

        if (isInInitialViewport) {
            element.classList.add("show");
        } else {
            revealObserver.observe(element);
        }
    });
}

function initBookingAndHomeForms(signal) {
    const bookingTabs = document.querySelectorAll(".booking-tab");
    const bookingPanels = document.querySelectorAll(".booking-panel");

    bookingTabs.forEach((tab) => {
        tab.addEventListener(
            "click",
            () => {
                bookingTabs.forEach((item) => {
                    item.classList.remove("active");
                });

                bookingPanels.forEach((panel) => {
                    panel.classList.add("hidden");
                });

                tab.classList.add("active");

                const selectedTab = tab.getAttribute("data-tab");
                const selectedPanel = selectedTab
                    ? document.getElementById(selectedTab)
                    : null;

                if (selectedPanel) {
                    selectedPanel.classList.remove("hidden");
                }
            },
            { signal },
        );
    });

    const localToday = getLocalToday();

    document.querySelectorAll('input[type="date"]').forEach((input) => {
        input.setAttribute("min", localToday);
    });
}

function initUmrahPage(signal) {
    const filterButtons = document.querySelectorAll(".package-filter:not([data-alpine-filter])");
    const packageCards = document.querySelectorAll(".package-card:not([data-alpine-filter])");

    filterButtons.forEach((button) => {
        button.addEventListener(
            "click",
            () => {
                const selectedCategory = button.dataset.filter;

                filterButtons.forEach((btn) => {
                    btn.classList.remove("active");
                });

                button.classList.add("active");

                packageCards.forEach((card) => {
                    const cardCategory = card.dataset.category;
                    const shouldShow =
                        selectedCategory === "all" ||
                        cardCategory === selectedCategory;

                    card.style.display = shouldShow ? "" : "none";
                });
            },
            { signal },
        );
    });

    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach((item) => {
        const question = item.querySelector(".faq-question");

        if (!question) {
            return;
        }

        question.addEventListener(
            "click",
            () => {
                const isAlreadyOpen = item.classList.contains("active");

                faqItems.forEach((faq) => {
                    faq.classList.remove("active");

                    const faqQuestion = faq.querySelector(".faq-question");

                    if (faqQuestion) {
                        faqQuestion.setAttribute("aria-expanded", "false");
                    }
                });

                if (!isAlreadyOpen) {
                    item.classList.add("active");
                    question.setAttribute("aria-expanded", "true");
                }
            },
            { signal },
        );
    });

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    document
        .querySelectorAll('.umrah-page a[href^="#"], .about-page a[href^="#"]')
        .forEach((link) => {
            link.addEventListener(
                "click",
                (event) => {
                    const targetId = link.getAttribute("href");

                    if (!targetId || targetId === "#") {
                        return;
                    }

                    const target = document.querySelector(targetId);

                    if (target) {
                        event.preventDefault();
                        target.scrollIntoView({
                            behavior: reduceMotion ? "auto" : "smooth",
                            block: "start",
                        });
                    }
                },
                { signal },
            );
        });
}

function initUmrahDetailPage(signal) {
    const mainImage = document.getElementById("mainPackageImage");
    const thumbnails = document.querySelectorAll(".gallery-thumb");

    thumbnails.forEach((thumbnail) => {
        thumbnail.addEventListener(
            "click",
            function () {
                const imageUrl = this.dataset.image;

                if (!mainImage || !imageUrl) {
                    return;
                }

                mainImage.style.opacity = "0.4";

                const newImage = new Image();

                newImage.onload = function () {
                    mainImage.src = imageUrl;
                    mainImage.style.opacity = "1";
                };

                newImage.onerror = function () {
                    mainImage.style.opacity = "1";
                };

                newImage.src = imageUrl;

                thumbnails.forEach((item) => {
                    item.classList.remove("active");
                });

                this.classList.add("active");
            },
            { signal },
        );
    });

    const travelDate = document.getElementById("travel_date");
    const returnDate = document.getElementById("return_date");

    if (travelDate) {
        travelDate.min = getLocalToday();

        travelDate.addEventListener(
            "change",
            function () {
                if (returnDate) {
                    returnDate.min = this.value;

                    if (returnDate.value && returnDate.value < this.value) {
                        returnDate.value = "";
                    }
                }
            },
            { signal },
        );
    }

    const bookingForm = document.getElementById("umrahBookingForm");

    if (bookingForm) {
        bookingForm.addEventListener(
            "submit",
            (event) => {
                if (!bookingForm.checkValidity()) {
                    event.preventDefault();
                    bookingForm.reportValidity();
                    return;
                }

                if (
                    travelDate &&
                    returnDate &&
                    travelDate.value &&
                    returnDate.value &&
                    returnDate.value < travelDate.value
                ) {
                    event.preventDefault();
                    returnDate.setCustomValidity(
                        "Return date cannot be earlier than travel date.",
                    );
                    returnDate.reportValidity();
                    returnDate.setCustomValidity("");
                }
            },
            { signal },
        );
    }
}

function initPoliciesPage(signal) {
    const policyNavLinks = document.querySelectorAll(".policy-nav a");
    const policySections = document.querySelectorAll(".policy-card");

    if (policyNavLinks.length === 0 || policySections.length === 0) {
        return;
    }

    policyNavLinks.forEach((link) => {
        link.addEventListener(
            "click",
            function (event) {
                const targetId = this.getAttribute("href");
                const target = targetId
                    ? document.querySelector(targetId)
                    : null;

                if (target) {
                    event.preventDefault();
                    target.scrollIntoView({
                        behavior: "smooth",
                        block: "start",
                    });

                    policyNavLinks.forEach((item) => {
                        item.classList.remove("active");
                    });

                    this.classList.add("active");
                }
            },
            { signal },
        );
    });

    function updateActiveLink() {
        let currentSection = "";

        policySections.forEach((section) => {
            const sectionTop = section.getBoundingClientRect().top;

            if (sectionTop <= 160) {
                currentSection = section.getAttribute("id") || "";
            }
        });

        policyNavLinks.forEach((link) => {
            link.classList.remove("active");

            if (link.getAttribute("href") === "#" + currentSection) {
                link.classList.add("active");
            }
        });
    }

    window.addEventListener("scroll", updateActiveLink, {
        passive: true,
        signal,
    });

    updateActiveLink();
}

function initPage() {
    cleanupPageHandlers();

    pageAbortController = new AbortController();
    const { signal } = pageAbortController;

    initNavbar(signal);
    initRevealAnimations();
    initBookingAndHomeForms(signal);
    initUmrahPage(signal);
    initUmrahDetailPage(signal);
    initPoliciesPage(signal);
}

document.addEventListener("livewire:navigated", initPage);

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initPage, { once: true });
} else {
    initPage();
}
