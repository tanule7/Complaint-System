@props([
    'url' =>'',
    'round' => 'rounded-full',
    'center' => 'text-center',
    'color' => 'bg-gray-200',
    'hovercolor' => 'hover:bg-gray-300',
    'opacity' => 'bg-opacity-80',
    'text' => 'text-gray-700',
    'font' => 'font-bold',
    'width' => 'w-24',
    'label' => '',
    'mx' => 'mx-auto',
])


<a href="{{ $url }}" 
   class="{{ $round }} {{ $center }} {{ $color }} {{ $opacity }} {{ $text }} {{ $font }} {{ $width }} {{ $mx }} {{ $hovercolor }} px-2 py-1 mt-5 hover:bg-opacity-70 inline-block text-sm">
   {{ $label }}
</a>
