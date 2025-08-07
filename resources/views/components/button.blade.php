@props([
    'url' =>'',
    'round' => 'rounded-full',
    'center' => 'text-center',
    'color' => 'bg-orange-400',
    'hovercolor' => 'hover:bg-orange-500',
    'opacity' => 'bg-opacity-80',
    'text' => 'text-white',
    'font' => 'font-bold',
    'width' => 'w-1/4',
    'label' => '',
    'mx' => 'mx-auto',
])


<button href="{{$url}}"  class="{{$round}} {{$center}} {{$color}} {{$opacity}} {{$opacity}} {{$text}} {{$font}} {{$width}} {{$mx}}  {{$hovercolor}}   px-6 py-4 hover:bg-opacity-70">{{$label}}</button>

