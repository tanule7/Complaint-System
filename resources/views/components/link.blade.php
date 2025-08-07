@props([
    'label' => '',
    'url' =>'',
    'text' => 'text-xl',
    'font' => 'font-medium' ,
    'color' =>'text-gray-600'
 ])


<a  href="{{$url}}" class="p-3 {{$color}} text-center {{$font}} {{$text}} hover:bg-purple-200 hover:rounded-md duration-150 hover:bg-opacity-20">{{$label}}</a>
