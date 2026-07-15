/*==============================
      LIVE SEARCH
==============================*/

const searchInput = document.getElementById("searchInput");

if(searchInput){

searchInput.addEventListener("keyup",function(){

let filter=this.value.toUpperCase();

let table=document.getElementById("studentTable");

let tr=table.getElementsByTagName("tr");

for(let i=1;i<tr.length;i++){

let txt=tr[i].textContent || tr[i].innerText;

if(txt.toUpperCase().indexOf(filter)>-1){

tr[i].style.display="";

}else{

tr[i].style.display="none";

}

}

});

}

/*==============================
      PRINT
==============================*/

const printBtn=document.querySelector(".print-btn");

if(printBtn){

printBtn.addEventListener("click",function(){

window.print();

});

}

/*==============================
      EXPORT TO EXCEL
==============================*/

const excelBtn=document.querySelector(".excel-btn");

if(excelBtn){

excelBtn.addEventListener("click",exportTable);

}

function exportTable(){

let table=document.getElementById("studentTable");

let html=table.outerHTML.replace(/ /g,"%20");

let a=document.createElement("a");

a.href='data:application/vnd.ms-excel,'+html;

a.download='Class_Students.xls';

a.click();

}

/*==============================
      ROW HOVER EFFECT
==============================*/

const rows=document.querySelectorAll("#studentTable tbody tr");

rows.forEach(function(row){

row.addEventListener("mouseenter",function(){

this.style.transform="scale(1.01)";

});

row.addEventListener("mouseleave",function(){

this.style.transform="scale(1)";

});

});

/*==============================
      PAGE LOADER
==============================*/

window.addEventListener("load",function(){

document.body.style.opacity="1";

});

document.body.style.opacity="0";

document.body.style.transition=".4s";

/*==============================
      DATE & TIME
==============================*/

function updateClock(){

let now=new Date();

let h=String(now.getHours()).padStart(2,"0");

let m=String(now.getMinutes()).padStart(2,"0");

let s=String(now.getSeconds()).padStart(2,"0");

let clock=document.getElementById("clock");

if(clock){

clock.innerHTML=h+":"+m+":"+s;

}

}

setInterval(updateClock,1000);

updateClock();

/*==============================
      TOOLTIP
==============================*/

document.querySelectorAll("[title]").forEach(function(item){

item.addEventListener("mouseenter",function(){

this.style.cursor="pointer";

});

});

/*==============================
      SUCCESS MESSAGE
==============================*/

function showMessage(msg){

let div=document.createElement("div");

div.innerHTML=msg;

div.style.position="fixed";

div.style.right="20px";

div.style.bottom="20px";

div.style.background="#1565c0";

div.style.color="#fff";

div.style.padding="12px 20px";

div.style.borderRadius="10px";

div.style.boxShadow="0 10px 25px rgba(0,0,0,.2)";

div.style.zIndex="9999";

document.body.appendChild(div);

setTimeout(function(){

div.remove();

},2500);

}