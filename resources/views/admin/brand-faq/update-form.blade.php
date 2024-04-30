<section>

   
   <form method="POST" action="{{ route('admin.brand-faq.update', $data->id) }}" enctype="multipart/form-data">
                @csrf
                     <div class="mt-4">
    <label for ="brand_id">Brand</label>
                <select  class="form-control" name="brand_id" id = "brand_id">
    <option value="" selected>Select any brand</option>
    @foreach ($brandList as $key => $val)
       @if ($data->brand_id == $key)
      <option value="{{ $key }}" selected>{{ $val }}</option>
        @else
              <option value="{{ $key }}">{{ $val }}</option>
        @endif
    @endforeach
    </select>
   
    @error('brand_id')
    <ul class="text-sm text-red-600 dark:text-red-400 space-y-1 mt-2">
                    <li>{{ $message }}</li>
                    </ul>
@enderror
     
    </div>
                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="question" :value="__('Question')" />
                    <x-text-input id="question" class="block mt-1 w-full" type="text" name="question" autofocus value="{{ $data->question }}"/>
                    <x-input-error :messages="$errors->get('question')" class="mt-2" />
                </div>
                
                <div class="mt-4">
                    <x-input-label for="question_ar" :value="__('Question Ar')" />
                    <x-text-input id="question_ar" class="block mt-1 w-full" type="text" name="question_ar" autofocus value="{{ $data->question_ar }}"/>
                    <x-input-error :messages="$errors->get('question_ar')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="answer" :value="__('Answer')" />
                    <x-text-area name="answer" id="answer" value="{!! $data->answer !!}"/>
                    <x-input-error :messages="$errors->get('answer')" class="mt-2" />
                </div>
                
                
                <div class="mt-4">
                    <x-input-label for="answer_ar" :value="__('Answer AR')" />
                    <x-text-area name="answer_ar" id="answer_ar" value="{!! $data->question_ar !!}"/>
                    <x-input-error :messages="$errors->get('answer_ar')" class="mt-2" />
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
