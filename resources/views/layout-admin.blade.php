<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <title>Document</title>
</head>
<body>
    
    <main class="flex p-5 pl-16 pt-20 w-max-full min-h-screen bg-slate-300">
        
        {{-- Left side --}}
        <x-nav-admin> </x-nav-admin>
        {{-- Rigth side --}}
        <div class=" ml-20 p-10 min-w-[1100px] h-[790px]  bg-white rounded-md shadow-xl ">

            {{$slot}}
    
        </div>

    </main>

    <script src="{{asset('js/script.js')}}"></script>
</body>
</html>