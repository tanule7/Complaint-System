@props(['color'=>'text-white',
    'text' => '',
    'font' => '' ,
    ])


<form method="POST" action="{{route('logout')}}">
    @csrf
    <button type="submit" class="{{$color}} {{$text}} {{$font}}  "> 
        <i class="fa fa-sign-out"></i>Logout
    </button>
</form>