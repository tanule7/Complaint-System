@props([ 'id', 'name', 'type' =>'text', 'placeholder','value' => ''

])


 @error($name)
     <p class="mx-auto  text-center tex-xs font-semibold text-orange-400">{{$message}}</p>
 @enderror


<input 
    id = "{{$id}}"
    name = "{{$name}}"
    type = "{{$type}}"
    placeholder = "{{$placeholder}}"
    value = "{{old($name, $value)}}" 


 class=" py-3 px-8 text-center rounded-full placeholder:text-cyan-700 focus:outline-none placeholder:font-bold placeholder:opacity-50 @error($name) border  @enderror ">


