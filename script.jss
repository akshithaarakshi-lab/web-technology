$(function(){
//Time-basedgreeting(JavaScript) var h = new Date().getHours();
varg=h<12?"Goodmorning":h<17? "Goodafternoon":"Goodevening";
$("#greeting").text(g+"!Thanksforvisiting.");


//Animateskillbars(jQuery)
$(".bari").each(function(){
$(this).animate({width:$(this).data("w")+"%"},900);
});


//Toggleprojectssection(jQuery)
$("#projHead").on("click",function(){$("#projBody").slideToggle(250);});


//Revealcontactdetails(jQuery)
$("#showContact").on("click",function(){
$("#contact").fadeToggle(200);
 
$(this).text($("#contact").is(":visible")?"Hidecontact":"Showcontact");
});


//Printresume
$("#printBtn").on("click",function(){window.print();});
});
