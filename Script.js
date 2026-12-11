$(function(){
//Livecharactercounter(jQuery)
 
$("#notes").on("input",function(){$("#count").text(this.value.length+"/200");
}).trigger("input");


//Digitsonlyin phonefield
$("#phone").on("input", function(){this.value=this.value.replace(/\D/g, "");});


//Client-sidevalidationbeforesubmit function setErr(id, msg) {
$('[data-for="'+id+'"]').text(msg);
$("#"+id).toggleClass("invalid",!!msg); return !msg;
}
$("#appForm").on("submit",function(e){ var ok = true;
ok=setErr("name",$.trim($("#name").val())?"":"Enteryourfullname.")&&ok;
ok=setErr("email",/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($("#email").val())?"":"Entera valid email address.") && ok;
ok=setErr("phone",/^\d{10}$/.test($("#phone").val())?"":"Phonenumber must be10 digits.") && ok;
ok=setErr("course", $("#course").val()?"":"Selectacourse.")&&ok;
if(!ok){e.preventDefault();$(".invalid").first().focus();}
});


//Printbuttonontheresultcard
$("#printBtn").on("click",function(){window.print();});
//Bringtheresultintoview
if($("#result").length){$("html,body").animate({scrollTop:$("#result").offset().top -20
},300);}
});
