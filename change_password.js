/* ==========================================
   SHOW / HIDE PASSWORD
========================================== */

function togglePassword(id, element)
{
    let input = document.getElementById(id);
    let icon  = element.querySelector("i");

    if(input.type === "password")
    {
        input.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
    else
    {
        input.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}


/* ==========================================
   PASSWORD STRENGTH
========================================== */

const password = document.getElementById("new_password");
const strength = document.getElementById("strengthText");

password.addEventListener("keyup", function(){

    let value = password.value;

    let score = 0;

    if(value.length >= 8) score++;
    if(/[A-Z]/.test(value)) score++;
    if(/[a-z]/.test(value)) score++;
    if(/[0-9]/.test(value)) score++;
    if(/[^A-Za-z0-9]/.test(value)) score++;

    if(value.length === 0)
    {
        strength.innerHTML="";
        return;
    }

    if(score <= 2)
    {
        strength.innerHTML="🔴 Weak Password";
        strength.style.color="#ff4d4d";
    }
    else if(score <=4)
    {
        strength.innerHTML="🟡 Medium Password";
        strength.style.color="#ffcc00";
    }
    else
    {
        strength.innerHTML="🟢 Strong Password";
        strength.style.color="#00ff88";
    }

});


/* ==========================================
   CONFIRM PASSWORD MATCH
========================================== */

const confirmPassword = document.getElementById("confirm_password");

const confirmMessage = document.createElement("div");

confirmMessage.style.marginTop = "8px";
confirmMessage.style.fontSize = "14px";
confirmPassword.parentNode.parentNode.appendChild(confirmMessage);

function checkPasswordMatch()
{

    if(confirmPassword.value === "")
    {
        confirmMessage.innerHTML="";
        return;
    }

    if(password.value === confirmPassword.value)
    {
        confirmMessage.innerHTML="✅ Password Matched";
        confirmMessage.style.color="#00ff88";
    }
    else
    {
        confirmMessage.innerHTML="❌ Password Not Matched";
        confirmMessage.style.color="#ff4d4d";
    }

}

password.addEventListener("keyup",checkPasswordMatch);
confirmPassword.addEventListener("keyup",checkPasswordMatch);


/* ==========================================
   CAPS LOCK WARNING
========================================== */

const capsWarning = document.createElement("div");

capsWarning.style.color="#ffd54f";
capsWarning.style.fontSize="14px";
capsWarning.style.marginTop="8px";

document.querySelector(".password-box").after(capsWarning);

document.addEventListener("keyup",function(e){

    if(e.getModifierState("CapsLock"))
    {
        capsWarning.innerHTML="⚠️ Caps Lock is ON";
    }
    else
    {
        capsWarning.innerHTML="";
    }

});


/* ==========================================
   DISABLE MULTIPLE SUBMIT
========================================== */

const form = document.getElementById("passwordForm");
const button = document.getElementById("submitBtn");

form.addEventListener("submit",function(){
     console.log("Form Submitted");

});


/* ==========================================
   PASSWORD REQUIREMENTS
========================================== */

const requirement = document.createElement("div");

requirement.style.marginTop="10px";
requirement.style.fontSize="13px";
requirement.style.color="#ffffff";

strength.after(requirement);

password.addEventListener("keyup",function(){

    let p=password.value;

    requirement.innerHTML=`

<div>${p.length>=8 ? "✅" : "❌"} Minimum 8 Characters</div>

<div>${/[A-Z]/.test(p) ? "✅" : "❌"} Uppercase Letter</div>

<div>${/[a-z]/.test(p) ? "✅" : "❌"} Lowercase Letter</div>

<div>${/[0-9]/.test(p) ? "✅" : "❌"} Number</div>

<div>${/[^A-Za-z0-9]/.test(p) ? "✅" : "❌"} Special Character</div>

`;

});


/* ==========================================
   INPUT ANIMATION
========================================== */

document.querySelectorAll("input").forEach(function(input){

    input.addEventListener("focus",function(){

        this.style.transform="scale(1.02)";

    });

    input.addEventListener("blur",function(){

        this.style.transform="scale(1)";

    });

});


/* ==========================================
   ENTER KEY
========================================== */

document.addEventListener("keypress",function(e){

    if(e.key==="Enter")
    {
        form.requestSubmit();
    }

});


/* ==========================================
   AUTO HIDE ALERT
========================================== */

let success=document.querySelector(".success");
let error=document.querySelector(".error");

if(success)
{
    setTimeout(function(){

        success.style.opacity="0";

        success.style.transition=".5s";

        setTimeout(function(){

            success.remove();

        },500);

    },4000);
}

if(error)
{
    setTimeout(function(){

        error.style.opacity="0";

        error.style.transition=".5s";

        setTimeout(function(){

            error.remove();

        },500);

    },5000);
}