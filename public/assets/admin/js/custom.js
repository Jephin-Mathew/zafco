$( document ).ready(function() {
  
	  $(".slug-helper").keyup(function(){
		  			
		  			var text = $(this).val(); 
			  		text = text.trim().replace(/\s+/g,"-").toLowerCase();
			  		
			  		text = text.replace(/([~!@#$%^*()_+=`{}\[\]\|\\:;'<>,.\/? ])+/g, '').replace(/^(-)+|(-)+$/g,'');
			  		
			  		text = text.replace(/([&])+/g, '').replace(/^(-)+|(-)+$/g,'');
			  		
			  		text = text.replace("--","-");
			  		
			  		$(".slug-wrapper").val(text);	
		  		
	  });
	
	  
	  $(".slug-wrapper").blur(function(){
		  var text = $(this).val(); 
		  text = text.trim().replace(/\s+/g,"-").toLowerCase();
		  text = text.replace(/([~!@#$%^&*()_+=`{}\[\]\|\\:;'<>,.\/? ])+/g, '').replace(/^(-)+|(-)+$/g,'');
		  $(this).val(text);
	  });


CKEDITOR.editorConfig = function( config ) {
	config.enterMode = CKEDITOR.ENTER_BR,
	//config.removePlugins= 'toolbar',
	config.extraAllowedContent = '*(*);*{*}',
	config.allowedContent = true,
	config.extraPlugins= 'print,format,font,colorbutton,justify,uploadimage, filebrowser',
	config.removeDialogTabs = 'image:advanced;link:advanced',
	config.removeButtons = 'PasteFromWord',
    config.filebrowserBrowseUrl = '/../ckfinder/ckfinder.html',
   config.filebrowserImageBrowseUrl = '/../ckfinder/ckfinder.html?type=Images',
   config.filebrowserUploadUrl = '/../ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
   config.filebrowserImageUploadUrl = '/../ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images' 
};


           if( $('#description').length ){
	
	CKEDITOR.replace( 'description', {
						extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );


			}



			 if( $('#description_ar').length ){							
				CKEDITOR.replace( 'description_ar', {
						extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				
				}


			 if( $('#description_rs').length ){							
				CKEDITOR.replace( 'description_rs', {
						extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				
				}
				
				
				 if( $('#description_one').length ){
				
				CKEDITOR.replace( 'description_one', {
					extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				}
				
				
				 if( $('#description_one_ar').length ){
				
					CKEDITOR.replace( 'description_one_ar', {
					extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				
				}
				
				
				 if( $('#description_one_rs').length ){
				
					CKEDITOR.replace( 'description_one_rs', {
					extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				
				}
				
				
				 if( $('#description_two').length ){
				
					CKEDITOR.replace( 'description_two', {
						extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				}


 if( $('#description_two_ar').length ){
CKEDITOR.replace( 'description_two_ar', {
				extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				}


 if( $('#description_two_rs').length ){
CKEDITOR.replace( 'description_two_rs', {
				extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				}


 if( $('#description_three').length ){
CKEDITOR.replace( 'description_three', {
					extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );
				}
				
				

 if( $('#description_three_ar').length ){
CKEDITOR.replace( 'description_three_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}
				

 if( $('#description_three_rs').length ){
CKEDITOR.replace( 'description_three_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


	  
 if( $('#our_brand_description').length ){
CKEDITOR.replace( 'our_brand_description', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}

 if( $('#our_brand_description_ar').length ){
CKEDITOR.replace( 'our_brand_description_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}

 if( $('#our_brand_description_rs').length ){
CKEDITOR.replace( 'our_brand_description_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}
	 

 if( $('#partner_brand_description').length ){
CKEDITOR.replace( 'partner_brand_description', {
										extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


 if( $('#partner_brand_description_ar').length ){
CKEDITOR.replace( 'partner_brand_description_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


 if( $('#partner_brand_description_rs').length ){
CKEDITOR.replace( 'partner_brand_description_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}




 if( $('#banner_title').length ){
CKEDITOR.replace( 'banner_title', {
										extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



 if( $('#banner_title_ar').length ){
CKEDITOR.replace( 'banner_title_ar', {
										extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



 if( $('#banner_title_rs').length ){
CKEDITOR.replace( 'banner_title_rs', {
										extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


 if( $('#short_description').length ){
CKEDITOR.replace( 'short_description', {
					extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'
				} );

}

 if( $('#short_description_ar').length ){
CKEDITOR.replace( 'short_description_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}

 if( $('#short_description_rs').length ){
CKEDITOR.replace( 'short_description_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



if( $('#requirement').length ){
CKEDITOR.replace( 'requirement', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


if( $('#requirement_ar').length ){
CKEDITOR.replace( 'requirement_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


if( $('#requirement_rs').length ){
CKEDITOR.replace( 'requirement_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



if( $('#benefits').length ){
CKEDITOR.replace( 'benefits', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



if( $('#benefits_ar').length ){
CKEDITOR.replace( 'benefits_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



if( $('#benefits_rs').length ){
CKEDITOR.replace( 'benefits_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}



if( $('#about_team').length ){
CKEDITOR.replace( 'about_team', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


if( $('#about_team_ar').length ){
CKEDITOR.replace( 'about_team_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


if( $('#about_team_rs').length ){
CKEDITOR.replace( 'about_team_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}




if( $('#sub_title').length ){
CKEDITOR.replace( 'sub_title', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


if( $('#sub_title_ar').length ){
CKEDITOR.replace( 'sub_title_ar', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


if( $('#sub_title_rs').length ){
CKEDITOR.replace( 'sub_title_rs', {
									extraAllowedContent : '*(*);*{*};h1{clear};',

					allowedContent: true,
					ignoreEmptyParagraph :  true,

					//removeFormatAttributes:"",
					// Adding drag and drop image upload.
					extraPlugins: 'print,format,font,colorbutton,justify,uploadimage',
					uploadUrl: '/ckeditor/upload',

					// Configure your file manager integration. This example uses CKFinder 3 for PHP.
				//	filebrowserBrowseUrl:'http://upskilpro.local/uploads',
                 //   filebrowserUploadUrl: '/ckeditor/upload',

                    filebrowserImageUploadUrl: '/admin/ckeditor/upload',
                  //  filebrowserImageBrowseUrl:'http://upskilpro.local/uploads',
					height: 350,

					removeDialogTabs: 'image:advanced;link:advanced',
					removeButtons: 'PasteFromWord'

				} );

}


});
