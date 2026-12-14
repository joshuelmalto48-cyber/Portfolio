
document.addEventListener("DOMContentLoaded", function () {

    // Mobile navigation
    const menuToggle = document.getElementById("menuToggle");
    const navLinks = document.getElementById("navLinks");

    if (menuToggle && navLinks) {
        menuToggle.addEventListener("click", function () {
            navLinks.classList.toggle("open");
        });

        navLinks.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                navLinks.classList.remove("open");
            });
        });
    }

    // Member profile switching
    const memberTabs = document.querySelectorAll(".member-tab");
    const memberProfiles = document.querySelectorAll(".member-profile");

    memberTabs.forEach(function (tab) {
        tab.addEventListener("click", function () {
            const memberId = tab.dataset.member;

            memberTabs.forEach(function (item) {
                item.classList.remove("active");
            });

            memberProfiles.forEach(function (profile) {
                profile.classList.remove("active");
            });

            tab.classList.add("active");

            const selectedProfile = document.querySelector(
                '[data-profile="' + memberId + '"]'
            );

            if (selectedProfile) {
                selectedProfile.classList.add("active");
            }
        });
    });

    // Scroll reveal animation
    const revealElements = document.querySelectorAll(".reveal");

    if ("IntersectionObserver" in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("show");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12
        });

        revealElements.forEach(function (element) {
            observer.observe(element);
        });
    } else {
        revealElements.forEach(function (element) {
            element.classList.add("show");
        });
    }

});
