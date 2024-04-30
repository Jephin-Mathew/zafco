
@if (session('success'))
<div class="col-sm-12">
	<div class="alert  alert-success alert-dismissible fade show"
		role="alert">{{ session('success') }}</div>
</div>
@endif @if (session('error'))
<div class="col-sm-12">
	<div class="alert  alert-danger alert-dismissible fade show"
		role="alert">{{ session('error') }}</div>
</div>
@endif
<script async src="https://www.google.com/recaptcha/api.js"></script>

<form id="contact-us" method="POST" action="{{ route('contact-us') }}">
	@csrf
	<div class="row">
		<div class="col-12 col-md-4 col-lg-4">
		<div class="get-in-form">
				<div class="form-group contat-newform p-0">
					<div class="mb-3">
						<span class="text-start d-block">First Name</span>
						<x-text-input required  
							id="first_name" class="form-control" type="text"
							name="first_name" autofocus value="{{ old('first_name') }}" />
						<x-input-error :messages="$errors->get('first_name')" class="mt-2" />
					</div>
				</div>
			</div>
		</div>

		<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">
					<div class="mb-3">
						<span class="text-start d-block">Last Name</span>
						<x-text-input required  
							id="last_name" class="form-control" type="text"
							name="last_name" autofocus value="{{ old('last_name') }}" />
						<x-input-error :messages="$errors->get('last_name')" class="mt-2" />
					</div>
				</div>
			</div>
		</div>

 		<div class="col-12 col-md-4 col-lg-4">
		 <div class="get-in-form">
				<div class="form-group contat-newform p-0">

					<div class="">
						<span class="text-start d-block">Country</span>
						 <select required
							name="country" id="contact-form-country"
							class="form-control form-select countrypicker"
							data-live-search="true" data-default="United States"
							data-flag="true">
							<option>-- Select Country --</option>
						</select>
					</div>
				</div>
			</div>
		</div>
			
		
		<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">


					<div class="mb-3">
						<span class="text-start d-block">City/Town</span>
						<x-text-input required 
							id="city" class="form-control" type="text"
							name="city" autofocus value="{{ old('city') }}" />
						<x-input-error :messages="$errors->get('city')" class="mt-2" />
					</div>
				</div>
			</div>
		</div>
	
		<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">
					<div class="mb-3">
						<span class="text-start d-block">Email</span>
						<x-text-input required  
							id="email" class="form-control" type="text"
							name="email" autofocus value="{{ old('email') }}" />
						<x-input-error :messages="$errors->get('email')" class="mt-2" />
					</div>
				</div>
			</div>
		</div>

			<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">
					<div class="mb-6">
						<span class="text-start d-block">Phone Number</span>
						<x-text-input required 
							id="phone_number" class="form-control" type="text"
							name="phone_number" autofocus value="{{ old('phone_number') }}" />
						<x-input-error :messages="$errors->get('phone_number')"
							class="mt-2" />
							
							<input type="hidden" id="telephone_code" name="telephone_code">
					</div>
				</div>
			</div>
		</div>
	
		
		<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">
					<div class="mb-3">
						<span class="text-start d-block">Enquiry Type</span>
						 <select required name="request_type" id="request_type"
							class="form-control form-select">
							<option selected>-- Select Enquiry Type--</option>
							<option value="B2B Enquiry">Consumer</option>
							<option value="B2C Enquiry">Business</option>
						</select>
					</div>
				</div>
			</div>
		</div>

		<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
			<div class="form-group contat-newform p-0">

				<div class="mb-3">
				<span class="text-start d-block">Products</span>

				<select required onchange="toggleInputField()" name ="product_id" id ="catalouge-download-product_id" class="form-control form-select">
                                <option selected disabled>-- Selectn Products --</option>
                               	@foreach($productList as $key => $productItem)
                                <option value="{{ $productItem->id }}"> {{ $productItem->title }}</option>
                                @endforeach
								<option value="0">-- Others --</option>
                            </select>
                            @error('product_id')
    				<ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
				@enderror




				<!-- <select id ="#inputContainer" class="form-control form-select" style="display: none;">
                                <option selected disabled>-- Selectn Products --</option>
                               
                                <option value=0>Passenger Tyres</option>
                            
								<option value=0>Commercial Tyres</option>
                            </select> -->
		</div>

	


		<script async src="https://www.google.com/recaptcha/api.js"></script>

  <script>
    function toggleInputField() {
      var selectedOption = document.getElementById("catalouge-download-product_id").value;
      var inputContainer = document.getElementById("inputContainer");

      // Show or hide the input field based on the selected option
      if (selectedOption === "5") { // Change this condition to the desired option
        inputContainer.style.display = "block";
      } else {
        inputContainer.style.display = "none";
      }
    }
  </script>



	
</div>
</div>
</div>	


<div class="col-12 col-md-4 col-lg-4" id="inputContainer" style="display: none;">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">
					<div class="mb-3">
						<span class="text-start d-block">Tyre Type</span>
						 <select required name="type"
							class="form-control form-select">
							<option selected disabled>-- Select Tyre Type--</option>
							<option value="Passenger">Passenger</option>
							<option value="Commercial">Commercial</option>
						</select>
					</div>
				</div>
			</div>
		</div>

		<div class="col-12 col-md-4 col-lg-4">
			<div class="get-in-form">
				<div class="form-group contat-newform p-0">
				<div class="mb-6">
				<span class="text-start d-block">Brands</span>

                            <select required name ="brand_id" id ="catalouge-download-brand_id" class="form-control form-select">
                                <option selected disabled>-- Select Brands --</option>
                               	<!-- @foreach($brandList as $key => $brandItem)
                              @if(!in_array($brandItem->id, [11, 7, 9, 12]))

                                @continue
                            @endif
                                <option value="{{ $brandItem->id }}"> {{ $brandItem->title  }}</option>
                                @endforeach -->
								
                            </select>
                            @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
</div>
</div>
</div>
</div>

<div class="col-12 col-md-4 col-lg-4">
<div class="get-in-form">
				<div class="form-group contat-newform p-0">
								<span class="text-start d-block">Message</span>
			<x-text-area required   id="message"
				class="form-control" type="text" name="message" autofocus
				value="{{ old('message') }}" />
			<x-input-error :messages="$errors->get('message')" class="mt-2" />
		</div>
</div>
				</div>
			
		</div>
		<div class="g-recaptcha mt-4" data-sitekey="6LcSzWcpAAAAAPIwNV55bvFDASv9ykzc3J66H_zM"></div>

		</div>
		        <!-- Google Recaptcha -->
				
		<div class="get-in-form">
			<button type="submit" name="btn-contact-us"
				class="btn btn-primary w-50 mt-3">
				<span>Send</span>
			</button>
</div>
	</div>
</div>

</form>

<script>


</script>