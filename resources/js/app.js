import "./bootstrap";
import "../css/app.css";
import { createIcons } from "lucide";

// =====================
// INIT (ONE ENTRY POINT)
// =====================
document.addEventListener("DOMContentLoaded", () => {
    initReveal();
    initGalleryGestures();
    createIcons(); // muhimu kwa icons 🔥
});

// =====================
// SCROLL REVEAL
// =====================
function initReveal() {
    const elements = document.querySelectorAll(".reveal");

    const observer = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );

    elements.forEach((el) => observer.observe(el));
}

// =====================
// GALLERY FILTER
// =====================
window.filterGallery = function (category, el) {
    const items = document.querySelectorAll(".gallery-item");
    const buttons = document.querySelectorAll(".filter-btn");

    buttons.forEach((btn) => btn.classList.remove("active"));
    if (el) el.classList.add("active");

    requestAnimationFrame(() => {
        items.forEach((item) => {
            const itemCategory = item.getAttribute("data-category");

            if (category === "all" || itemCategory === category) {
                item.classList.remove("gallery-hide");
                item.classList.add("gallery-show");
            } else {
                item.classList.remove("gallery-show");
                item.classList.add("gallery-hide");
            }
        });
    });
};

// =====================
// MODAL SYSTEM
// =====================
let currentIndex = 0;

window.openModal = function (index) {
    currentIndex = index;

    const modal = document.getElementById("modalBackdrop");
    modal.classList.remove("hidden");
    modal.classList.add("flex");

    setModalImage(window.galleryImages[currentIndex].src);
};

window.closeModal = function () {
    const modal = document.getElementById("modalBackdrop");
    modal.classList.add("hidden");
    modal.classList.remove("flex");
};

window.nextImage = function () {
    currentIndex = (currentIndex + 1) % window.galleryImages.length;
    setModalImage(window.galleryImages[currentIndex].src);
};

window.prevImage = function () {
    currentIndex =
        (currentIndex - 1 + window.galleryImages.length) %
        window.galleryImages.length;

    setModalImage(window.galleryImages[currentIndex].src);
};

// =====================
// GESTURES (ZOOM + DRAG + SWIPE)
// =====================
function initGalleryGestures() {
    const modal = document.getElementById("modalBackdrop");
    const img = document.getElementById("modalImage");
    if (!modal || !img) return;

    let scale = 1;
    let posX = 0,
        posY = 0;
    let isDragging = false;
    let startX = 0,
        startY = 0;

    function applyTransform() {
        img.style.transform = `translate(${posX}px, ${posY}px) scale(${scale})`;
    }

    function resetTransform() {
        scale = 1;
        posX = 0;
        posY = 0;
        applyTransform();
        img.style.cursor = "grab";
    }

    // Hook functions
    const _open = window.openModal;
    window.openModal = function (index) {
        _open(index);
        resetTransform();
    };

    const _next = window.nextImage;
    window.nextImage = function () {
        _next();
        resetTransform();
    };

    const _prev = window.prevImage;
    window.prevImage = function () {
        _prev();
        resetTransform();
    };

    // ZOOM (mouse wheel)
    img.addEventListener(
        "wheel",
        (e) => {
            e.preventDefault();
            const factor = e.deltaY < 0 ? 1.1 : 0.9;
            scale = Math.min(Math.max(1, scale * factor), 4);
            applyTransform();
        },
        { passive: false },
    );

    // DRAG
    img.addEventListener("mousedown", (e) => {
        if (scale <= 1) return;
        isDragging = true;
        startX = e.clientX - posX;
        startY = e.clientY - posY;
        img.style.cursor = "grabbing";
    });

    window.addEventListener("mousemove", (e) => {
        if (!isDragging) return;
        posX = e.clientX - startX;
        posY = e.clientY - startY;
        applyTransform();
    });

    window.addEventListener("mouseup", () => {
        isDragging = false;
        if (scale > 1) img.style.cursor = "grab";
    });

    // TOUCH (SWIPE + PINCH)
    let touchStartX = 0;
    let touchStartY = 0;
    let initialDist = null;

    function getDistance(touches) {
        const [a, b] = touches;
        return Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY);
    }

    modal.addEventListener("touchstart", (e) => {
        if (e.touches.length === 1) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        }

        if (e.touches.length === 2) {
            initialDist = getDistance(e.touches);
        }
    });

    modal.addEventListener("touchmove", (e) => {
        if (e.touches.length === 2 && initialDist) {
            const newDist = getDistance(e.touches);
            const ratio = newDist / initialDist;

            scale = Math.min(Math.max(1, ratio), 4);
            applyTransform();
        }
    });

    modal.addEventListener("touchend", (e) => {
        if (scale > 1) return;

        const endX = e.changedTouches[0]?.clientX ?? touchStartX;
        const endY = e.changedTouches[0]?.clientY ?? touchStartY;

        const dx = touchStartX - endX;
        const dy = touchStartY - endY;

        if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy)) {
            if (dx > 0) window.nextImage();
            else window.prevImage();
        }
    });
}

// =====================
// IMAGE LOADING (SMOOTH)
// =====================
function preloadImage(src, callback) {
    const img = new Image();
    img.src = src;
    img.onload = callback;
}

function setModalImage(src) {
    const modalImg = document.getElementById("modalImage");

    modalImg.classList.add("modal-loading");
    modalImg.classList.remove("modal-loaded");

    preloadImage(src, () => {
        modalImg.src = src;

        modalImg.classList.remove("modal-loading");
        modalImg.classList.add("modal-loaded");
    });
}
