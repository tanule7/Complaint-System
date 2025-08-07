<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Home</title>
</head>
<body>
    
    {{-- Background Container --}}
    <div class="p-10 h-screen bg-cover bg-center"
        style="background-image: url('{{ asset('images/photos/slika2.jpg') }}');"
    >
      <x-header/>   
      @if(request()->is('/'))
            <x-title/>
            @auth
                
            @endauth
      
      @endif

      {{$slot}}

    </div>
</body>
</html>