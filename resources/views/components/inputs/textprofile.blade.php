@props(['name' => '', 'id'=>'', 'type' => 'text', 'label'=>'', 'value'=>'', 'height' => '', 'disabled'=>false])



 <div class="flex flex-col  ">
        <label for="{{$name}}">{{$label}}</label>
        <input 
            name="{{$name}}"
            id={{$id}}
            type={{$type}}
            value="{{$value}}"
            @if($disabled) disabled @endif
            class="{{$height}} w-full p-2 focus:outline-none bg-gray-200 rounded-md ">

            @error($name)
                <small class="text-danger text-red-600">{{ $message }}</small>
            @enderror
            
</div>
                   