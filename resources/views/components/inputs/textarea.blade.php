@props(['name' => '', 'id'=>'', 'type' => 'text', 'label'=>'', 'value'=>'', 'height' => '', 'disabled'=>false, 'bg'=>'bg-gray-200'])



 <div class="flex flex-col">
        <label for="{{$name}}">{{$label}}</label>
        <textarea
            name="{{$name}}"
            id={{$id}}
            type={{$type}}
            value="{{$value}}"
            @if($disabled) disabled @endif
            class="{{$height}} w-full p-2 focus:outline-none {{$bg}} rounded-md "></textarea>
        
    
 </div>
            

