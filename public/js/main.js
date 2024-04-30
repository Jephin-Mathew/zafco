
$(document).ready(function () {
	
	$("#catalouge-download-product_id").on("change", function (e){
	var product_id = $(this).val();	
	
	
	$.ajax({
	  url: "/product/get-brand",
		method:"POST",
		data:{"product_id" :product_id},
	  success: function(html){
	    $("#catalouge-download-brand_id").html(html);
	  }
	});
	
		
	});
	
	
	
	
	

	$("#phone_number").intlTelInput({
        initialCountry: "us",
        separateDialCode: true,
        // utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"
    });

	
	
$("#phone_number").on("countrychange", function(e) {
    var selectedCountry= $(this).intlTelInput("getSelectedCountryData");
console.log(selectedCountry);
    $("#telephone_code").val(selectedCountry.dialCode);

});





});

