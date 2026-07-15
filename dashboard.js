

/* ============================================================
   CONCEPT ACADEMY
   PROFESSIONAL STUDENT DASHBOARD
   dashboard.js
   PART 1A
============================================================ */

/* ===========================
   STRICT MODE
=========================== */

"use strict";

/* ===========================
   DOM READY
=========================== */

document.addEventListener("DOMContentLoaded", function () {

    Dashboard.init();

});

/* ===========================
   MAIN DASHBOARD OBJECT
=========================== */

const Dashboard = {

    init: function () {

        this.cacheDom();

        this.liveClock();

        this.greeting();

        this.sidebarToggle();

        this.activeMenu();

        this.notificationAnimation();

        this.cardAnimation();

        this.bannerAnimation();

        this.profileImageEffect();

        this.autoRefreshClock();

    },

    /* =======================
       CACHE DOM
    ======================== */

    cacheDom: function () {

        this.sidebar =
            document.querySelector(".sidebar");

        this.menu =
            document.querySelector(".menu");

        this.menuToggle =
            document.querySelector(".menu-toggle");

        this.notification =
            document.querySelector(".notification");

        this.cards =
            document.querySelectorAll(".dash-card");

        this.banner =
            document.querySelector(".welcome-banner");

        this.clock =
            document.getElementById("clock");

        this.today =
            document.getElementById("today");

        this.welcome =
            document.querySelector(".welcome h1");

        this.profile =
            document.querySelector(".student-photo img");

    },



    /* =======================
       LIVE DATE & TIME
    ======================== */

    liveClock: function () {

        const self = this;

        function update() {

            const now = new Date();

            const dateOptions = {

                weekday: "long",

                year: "numeric",

                month: "long",

                day: "numeric"

            };

            if (self.today) {

                self.today.innerHTML =
                    now.toLocaleDateString(
                        "en-IN",
                        dateOptions
                    );

            }

            if (self.clock) {

                self.clock.innerHTML =
                    now.toLocaleTimeString(
                        "en-IN"
                    );

            }

        }

        update();

    },



    autoRefreshClock: function () {

        setInterval(() => {

            this.liveClock();

        }, 1000);

    },



    /* =======================
       GREETING
    ======================== */

    greeting: function () {

        if (!this.welcome) return;

        const hour = new Date().getHours();

        let text = "";

        if (hour < 12) {

            text = "🌅 Good Morning";

        }

        else if (hour < 17) {

            text = "☀️ Good Afternoon";

        }

        else if (hour < 21) {

            text = "🌇 Good Evening";

        }

        else {

            text = "🌙 Good Night";

        }

        const current =
            this.welcome.innerHTML;

        const name =
            current.replace(
                "👋 Welcome Back,",
                ""
            );

        this.welcome.innerHTML =
            text + "," + name;

    },



    /* =======================
       SIDEBAR TOGGLE
    ======================== */

    sidebarToggle: function () {

        if (!this.menuToggle) return;

        this.menuToggle.addEventListener(

            "click",

            () => {

                this.sidebar.classList.toggle(

                    "show"

                );

            }

        );

    },



    /* =======================
       ACTIVE MENU
    ======================== */

    activeMenu: function () {

        const links =
            document.querySelectorAll(

                ".menu a"

            );

        const page =
            location.pathname
            .split("/")
            .pop();

        links.forEach(link => {

            const href =
                link.getAttribute("href");

            if (href === page) {

                link.classList.add(

                    "active"

                );

            }

        });

    },



    /* =======================
       NOTIFICATION BELL
    ======================== */

    notificationAnimation: function () {

        if (!this.notification) return;

        setInterval(() => {

            this.notification.classList.add(

                "ring"

            );

            setTimeout(() => {

                this.notification.classList.remove(

                    "ring"

                );

            }, 900);

        }, 5000);

    },



    /* =======================
       PROFILE IMAGE EFFECT
    ======================== */

    profileImageEffect: function () {

        if (!this.profile) return;

        this.profile.addEventListener(

            "mouseenter",

            function () {

                this.style.transform =
                    "scale(1.08) rotate(2deg)";

            }

        );

        this.profile.addEventListener(

            "mouseleave",

            function () {

                this.style.transform =
                    "scale(1) rotate(0deg)";

            }

        );

    },



    /* =======================
       CARD ENTRANCE
    ======================== */

    cardAnimation: function () {

        let delay = 0;

        this.cards.forEach(card => {

            card.style.opacity = "0";

            card.style.transform =
                "translateY(40px)";

            setTimeout(() => {

                card.style.transition =
                    ".6s ease";

                card.style.opacity = "1";

                card.style.transform =
                    "translateY(0)";

            }, delay);

            delay += 120;

        });

    },



    /* =======================
       BANNER ANIMATION
    ======================== */

    bannerAnimation: function () {

        if (!this.banner) return;

        this.banner.style.opacity = "0";

        this.banner.style.transform =
            "translateY(40px)";

        setTimeout(() => {

            this.banner.style.transition =
                ".8s";

            this.banner.style.opacity = "1";

            this.banner.style.transform =
                "translateY(0)";

        }, 300);

    }

};

/* ======== END OF PART 1A ======== */

