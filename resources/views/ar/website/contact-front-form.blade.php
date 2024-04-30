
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
       
<div class="form-group">
                            <h3 class="subtitle text-left">Enter your details here</h3>
                             <form id="contact-us" method="POST"  action="{{ route('contact-us2') }}">
                             @csrf
                                <div class="mb-3">
								 <x-text-input required placeholder="Enter your name" id="name" class="form-control" type="text" name="name" autofocus value="{{ old('name') }}"/>
                    			 <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>
                                
                                                        
                
   				             <div class="mb-3">
								 <x-text-input required placeholder="Enter your email" id="email" class="form-control" type="text" name="email" autofocus value="{{ old('email') }}"/>
                    			 <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>
                                
                                
                             <div class="mb-3">
								 <x-text-input required placeholder="Enter your Phone Number" id="phone_number" class="form-control" type="text" name="phone_number" autofocus value="{{ old('phone_number') }}"/>
                    			 <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                    			 <input type="hidden" id="telephone_code" name="telephone_code">
                                </div>
                
                
                             <div class="mb-3">
								 <x-text-input required  placeholder="Enter the Subject" id="subject" class="form-control" type="text" name="subject" autofocus value="{{ old('subject') }}"/>
                    			 <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                                </div>
                                

                             <div class="mb-3">
								 <x-text-input required placeholder="Enter the Message" id="message" class="form-control" type="text" name="message" autofocus value="{{ old('message') }}"/>
                    			 <x-input-error :messages="$errors->get('message')" class="mt-2" />
                                </div>

                
                                <div>
                                    <button type="submit" name="btn-contact-us" class="btn btn-primary w-50"><span>Send</span></button>
                                </div>
                            </form>
                        </div>
                                         