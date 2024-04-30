
 @if (session('success'))
    <div class="col-sm-12">
        <div class="alert  alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="col-sm-12">
        <div class="alert  alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
        </div>
    </div>
@endif
        <script async src="https://www.google.com/recaptcha/api.js"></script>
<div class="form-group">
                            <h3 class="subtitle text-left">Enter your details here</h3>
                             <form id="contact-us" method="POST"  action="https://forms.zohopublic.com/zafcofzco/form/Test/formperma/tTmbVfQ4NzH1loyfafFw5xKFqrUW-FDMMZYXs_cSsnk/htmlRecords/submit">
                                <input type="hidden" name="zf_redirect_url" value="https://zafco.com/homepage">
                             @csrf
                                <div class="mb-3">
								 <x-text-input required placeholder="First name" id="name" class="form-control" type="text" name="name"  value="{{ old('name') }}"/>
                    			 <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                
                                <div class="mb-3">
                                <input type="text" maxlength="255" name="Name_Last" class="form-control" fieldType=7 placeholder="Last Name"/> 
                    			 <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>                        
                
   				             <div class="mb-3">
								 <x-text-input required placeholder="Enter your email" id="email" class="form-control" type="text" name="email"  value="{{ old('email') }}"/>
                    			 <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                                
                                
                             <div class="mb-3">
								 <x-text-input required placeholder="Enter your Phone Number" id="phone_number" class="form-control" type="text" name="phone_number" value="{{ old('phone_number') }}"/>
                    			 <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                    			 <input type="hidden" id="telephone_code" name="telephone_code">
                                </div>
                
                
                             <div class="mb-3">
								 <x-text-input required  placeholder="Enter the Subject" id="subject" class="form-control" type="text" name="subject"  value="{{ old('subject') }}"/>
                    			 <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                                </div>
                                

                             <div class="mb-3">
								 <x-text-input required placeholder="Enter the Message" id="message" class="form-control" type="text" name="message"  value="{{ old('message') }}"/>
                    			 <x-input-error :messages="$errors->get('message')" class="mt-2" />
                                </div>
          <!-- Google Recaptcha -->
                            <!-- <div class="g-recaptcha mt-4" data-sitekey="6LcSzWcpAAAAAPIwNV55bvFDASv9ykzc3J66H_zM"></div> -->   



                                <div>
                                    <button type="submit" name="btn-contact-us" class="btn btn-primary w-100"><span>Send</span></button>
                                    
                                </div>
                            </form>
                        </div>


                                                                
 