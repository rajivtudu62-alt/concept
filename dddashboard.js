/* ==========================================
   CONCEPT ACADEMY
   STUDENT DASHBOARD JS
========================================== */

document.addEventListener("DOMContentLoaded", () => {

    /* ==========================
       Sidebar Toggle
    ========================== */

    const menuBtn = document.querySelector(".menu-toggle");
    const sidebar = document.querySelector(".sidebar");
    const overlay = document.querySelector(".sidebar-overlay");

    if(menuBtn && sidebar){

        menuBtn.addEventListener("click", () => {

            sidebar.classList.toggle("active");

            if(overlay){
                overlay.classList.toggle("show");
            }

        });

    }

    if(overlay){

        overlay.addEventListener("click", () => {

            sidebar.classList.remove("active");
            overlay.classList.remove("show");

        });

    }


    /* ==========================
       Auto Close Sidebar
    ========================== */

    document.querySelectorAll(".menu a").forEach(link=>{

        link.addEventListener("click",()=>{

            if(window.innerWidth<=992){

                sidebar.classList.remove("active");

                if(overlay){
                    overlay.classList.remove("show");
                }

            }

        });

    });


    /* ==========================
       Active Menu
    ========================== */

    let current=window.location.pathname.split("/").pop();

    document.querySelectorAll(".menu a").forEach(link=>{

        let file=link.getAttribute("href");

        if(file===current){

            link.classList.add("active");

        }

    });


    /* ==========================
       Scroll To Top
    ========================== */

    const scrollBtn=document.querySelector(".scroll-top");

    if(scrollBtn){

        window.addEventListener("scroll",()=>{

            if(window.scrollY>300){

                scrollBtn.classList.add("show");

            }else{

                scrollBtn.classList.remove("show");

            }

        });

        scrollBtn.addEventListener("click",()=>{

            window.scrollTo({

                top:0,
                behavior:"smooth"

            });

        });

    }


    /* ==========================
       Counter Animation
    ========================== */

    const counters=document.querySelectorAll(".counter");

    counters.forEach(counter=>{

        let target=parseInt(counter.innerText);

        if(isNaN(target)) return;

        let count=0;

        let speed=Math.max(1,Math.ceil(target/80));

        counter.innerText="0";

        let update=()=>{

            count+=speed;

            if(count>=target){

                counter.innerText=target;

            }else{

                counter.innerText=count;

                requestAnimationFrame(update);

            }

        }

        update();

    });


    /* ==========================
       Card Animation
    ========================== */

    const cards=document.querySelectorAll(".card");

    const observer=new IntersectionObserver(entries=>{

        entries.forEach(entry=>{

            if(entry.isIntersecting){

                entry.target.classList.add("fade-up");

            }

        });

    },{

        threshold:.2

    });

    cards.forEach(card=>{

        observer.observe(card);

    });


    /* ==========================
       Ripple Effect
    ========================== */

    document.querySelectorAll(".card").forEach(card=>{

        card.addEventListener("mousemove",(e)=>{

            let rect=card.getBoundingClientRect();

            let x=e.clientX-rect.left;

            let y=e.clientY-rect.top;

            card.style.background=
            `radial-gradient(circle at ${x}px ${y}px,#ffffff,#f8fbff)`;

        });

        card.addEventListener("mouseleave",()=>{

            card.style.background="#fff";

        });

    });


    /* ==========================
       Loader
    ========================== */

    const loader=document.querySelector(".loader");

    if(loader){

        window.addEventListener("load",()=>{

            loader.style.opacity="0";

            setTimeout(()=>{

                loader.style.display="none";

            },400);

        });

    }


    /* ==========================
       Dark Mode
    ========================== */

    const darkBtn=document.querySelector(".dark-mode");

    if(localStorage.getItem("theme")==="dark"){

        document.body.classList.add("dark");

    }

    if(darkBtn){

        darkBtn.addEventListener("click",()=>{

            document.body.classList.toggle("dark");

            if(document.body.classList.contains("dark")){

                localStorage.setItem("theme","dark");

            }else{

                localStorage.setItem("theme","light");

            }

        });

    }


    /* ==========================
       Current Time
    ========================== */

    const clock=document.querySelector(".clock");

    if(clock){

        setInterval(()=>{

            let now=new Date();

            clock.innerHTML=
            now.toLocaleTimeString();

        },1000);

    }


    /* ==========================
       Greeting
    ========================== */

    const greet=document.querySelector(".greeting");

    if(greet){

        let hour=new Date().getHours();

        let text="";

        if(hour<12){

            text="🌞 Good Morning";

        }else if(hour<17){

            text="☀ Good Afternoon";

        }else{

            text="🌙 Good Evening";

        }

        greet.innerHTML=text;

    }


    /* ==========================
       Attendance Progress
    ========================== */

    document.querySelectorAll(".progress-fill").forEach(bar=>{

        let width=bar.style.width;

        bar.style.width="0";

        setTimeout(()=>{

            bar.style.width=width;

        },300);

    });


    /* ==========================
       Toast Message
    ========================== */

    window.showToast=function(message){

        let toast=document.createElement("div");

        toast.className="toast";

        toast.innerHTML=message;

        document.body.appendChild(toast);

        Object.assign(toast.style,{
            position:"fixed",
            right:"20px",
            bottom:"20px",
            background:"#2563eb",
            color:"#fff",
            padding:"14px 20px",
            borderRadius:"10px",
            zIndex:"9999",
            boxShadow:"0 10px 20px rgba(0,0,0,.2)"
        });

        setTimeout(()=>{

            toast.remove();

        },3000);

    };

});