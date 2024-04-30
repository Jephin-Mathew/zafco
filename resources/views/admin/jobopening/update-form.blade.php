<section>

   
   <form method="POST" action="{{ route('admin.job-opening.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="title" :value="__('Title')" />
                    <x-text-input id="title" class="block mt-1 w-full slug-helper" type="text" name="title" autofocus value="{{ $data->title }}"/>
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                </div>
                
                 <div class="mt-4">
                    <x-input-label for="slug" :value="__('Slug')" />
                    <x-text-input id="slug" class="block mt-1 w-full slug-wrapper" type="text" name="slug" autofocus value="{{ $data->slug }}"/>
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="title_ar" :value="__('Title (AR)')" />
                    <x-text-input id="title_ar" class="block mt-1 w-full" type="text" name="title_ar" autofocus value="{{ $data->title_ar }}"/>
                    <x-input-error :messages="$errors->get('title_ar')" class="mt-2" />
                </div>



	<div class="mt-4">
                    <x-input-label for="sub_title" :value="__('Sub Title ')" />
                    <x-text-area id="sub_title" class="block mt-1 w-full" type="text" name="sub_title" autofocus value="{!! $data->sub_title  !!}"/>
                    <x-input-error :messages="$errors->get('sub_title')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="sub_title_ar" :value="__('Sub Title AR')" />
                    <x-text-area id="sub_title_ar" class="block mt-1 w-full" type="text" name="sub_title_ar" autofocus value="{!! $data->sub_title_ar !!}"/>
                    <x-input-error :messages="$errors->get('sub_title_ar')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description" :value="__('Short Description')" />
                    <x-text-area name="short_description" id="short_description" value="{!! $data->short_description !!}"/>
                    <x-input-error :messages="$errors->get('short_description')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="short_description_ar" :value="__('Short Description Ar')" />
                    <x-text-area placeholder="Add description" name="short_description_ar" id="short_description_ar" value="{!! $data->short_description_ar !!}"/>
                    <x-input-error :messages="$errors->get('short_description_ar')" class="mt-2" />
                </div>

                  
                  <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <x-text-area name="description" id="description" value="{!! $data->description !!}"/>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="description_ar" :value="__('Description Ar')" />
                    <x-text-area name="description_ar" id="description_ar" value="{!! $data->description_ar !!}"/>
                    <x-input-error :messages="$errors->get('description_ar')" class="mt-2" />
                </div>
                
                
                    <div class="mt-4">
                    <x-input-label for="about_team" :value="__('About Team')" />
                    <x-text-area name="about_team" id="about_team" value="{!! $data->about_team  !!}"/>
                    <x-input-error :messages="$errors->get('about_team')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="about_team_ar" :value="__('About Team Ar')" />
                    <x-text-area name="about_team_ar" id="about_team_ar" value="{!! $data->about_team_ar !!}"/>
                    <x-input-error :messages="$errors->get('about_team_ar')" class="mt-2" />
                </div>
                
                
                
                
                
                 <div class="mt-4">
                    <x-input-label for="requirement" :value="__('Requirement')" />
                    <x-text-area name="requirement" id="requirement" value="{!! $data->requirement !!}"/>
                    <x-input-error :messages="$errors->get('requirement')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="requirement_ar" :value="__('Requirement Ar')" />
                    <x-text-area name="requirement_ar" id="requirement_ar" value="{!! $data->requirement_ar !!}"/>
                    <x-input-error :messages="$errors->get('requirement_ar')" class="mt-2" />
                </div>
                
                
                
                
                   <div class="mt-4">
                    <x-input-label for="benefits" :value="__('Benefits')" />
                    <x-text-area name="benefits" id="benefits" value="{!! $data->benefits !!}"/>
                    <x-input-error :messages="$errors->get('benefits')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="benefits_ar" :value="__('Benefits Ar')" />
                    <x-text-area name="benefits_ar" id="benefits_ar" value="{!! $data->benefits_ar !!}"/>
                    <x-input-error :messages="$errors->get('benefits_ar')" class="mt-2" />
                </div>
                
                
                 <div class="mt-4">
                    <x-input-label for="priority" :value="__('Priority')" />
                    <x-text-input id="priority" class="block mt-1 w-full" type="text" name="priority" autofocus value="{{ $data->priority }}"/>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <label for="status" >Publish</label>
                    <input id="status" class="block mt-1" type="checkbox" name="status" @if($data->status) checked ="checked" @endif autofocus />
                </div>
                
               
                

                <div class="flex items-center justify-end mt-4">
                    <x-primary-button class="ml-3">
                        Update
                    </x-primary-button>
                </div>
            </form>
            
</section>
