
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
	

});