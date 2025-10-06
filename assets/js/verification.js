$(document).ready(function () {
    
$("#btnButtonshort").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha3');
				var name = $("#first_nameshort").val();
                var email = $("#emailshort").val();
                var phone = $("#mobileshort").val();
                var countrycodeshort = $("#countrycodeshort").val();
               //alert(countrycodeshort);
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(countrycodeshort=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
    $('#btnButtonshort').attr('disabled', true);
    $("#btnButtonshortfrm").click(); 
							//document.getElementById("nriform").reset();
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
          	
});   
 $("#btnButtonshortsub").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha8');
				var name = $("#first_nameshortsub").val();
                var email = $("#emailshortsub").val();
                var phone = $("#mobileshortsub").val();
               var countrycodeshortsub = $("#countrycodeshortsub").val();
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodeshortsub=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
    
   $('#btnButtonshortsub').attr('disabled', true);
    $("#btnButtonshortsubfrm").click(); 
    
                
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
   
                	
});
$("#btnButtondbook").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha9');
				var name = $("#first_namedbook").val();
                var email = $("#emaildbook").val();
                var phone = $("#mobiledbook").val();
               var countrycodedbook = $("#countrycodedbook").val();
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodedbook=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
    
     $('#btnButtondbook').attr('disabled', true);
    $("#btnButtondbookfrm").click(); 
    
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
        	
}); 
$("#btnButtondownload").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha7');
				var name = $("#first_namedownload").val();
                var email = $("#emaildownload").val();
                var phone = $("#mobiledownload").val();
               var countrycodedownload = $("#countrycodedownload").val();
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodedownload=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
      $('#btnButtondownload').attr('disabled', true);
    $("#btnButtondownloadfrm").click(); 
    
    
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
   
           	
});   
$("#btnButtonbootom").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha4');
				var name = $("#first_namebootom").val();
                var email = $("#emailbootom").val();
                var phone = $("#mobilebootom").val();
                var countrycodebootom = $("#countrycodebootom").val();
                document.getElementById("bootomFormheight").style.height = "100px";
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodebootom=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
    
    $('#btnButtonbootom').attr('disabled', true);
    $("#btnButtonbootomfrm").click();
    
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
   	
});
$("#btnButtonside").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha2');
				var name = $("#first_nameside").val();
                var email = $("#emailside").val();
                var phone = $("#mobileside").val();
               var countrycodeside = $("#countrycodeside").val();
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodeside=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
    
    $('#btnButtonside').attr('disabled', true);
    $("#btnButtonsidefrm").click();
    
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
   	
}); 
$("#btnButtonbook").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha1');
				var name = $("#first_namebook").val();
                var email = $("#emailbook").val();
                var phone = $("#mobilebook").val();
               var countrycodebook = $("#countrycodebook").val();
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodebook=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
    $('#btnButtonbook').attr('disabled', true);
    $("#btnButtonbookfrm").click();
   
    
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
   
              
});   
$("#btnButtonunlock").click(function () {
               var validFirstName=/^[a-zA-Z ]*$/; 
               var validEmailAddress=/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
               var validMobileNumber=/^[0-9]*$/;
              var Errdiv=document.getElementById('captcha5');
				var name = $("#first_nameunlock").val();
                var email = $("#emailunlock").val();
                var phone = $("#mobileunlock").val();
               var countrycodeunlock = $("#countrycodeunlock").val();
                 if(name=="")
   {
    Errdiv.innerHTML="First Name is required";
   }
   else if(!validFirstName.test(name)){
     Errdiv.innerHTML="First Name must be only string without white spaces";
   }
    else if(email=="")
   {
    Errdiv.innerHTML="Email is required";
   }
   else if(!validEmailAddress.test(email)){
     Errdiv.innerHTML="Email must be in valid formate with @ symbol";
   }
    else if(phone=="")
   {
    Errdiv.innerHTML="Mobile Number is required";
   }
   else if(!validMobileNumber.test(phone)){
     Errdiv.innerHTML="Mobile Number must be a number";
   }
   else if(countrycodeunlock=="91")
   {
       if(phone.length!=10){
                Errdiv.innerHTML="Plz Enter 10 Digit Only!!";
                return false;
                }
    else{
        return true;
    }
   }
else if (name != '' && email != '' && phone != '' && validFirstName.test(name) && validEmailAddress.test(email) && validMobileNumber.test(phone)){ 
     $('#btnButtonunlock').attr('disabled', true);
    $("#btnButtonunlockfrm").click();
    
						}
    else{
        
      Errdiv.innerHTML="Please Fill The Valid Details";  
    }
   
});
});