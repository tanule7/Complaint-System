{{-- Header link Container --}}
        <div class="flex justify-between ">
            {{-- Left Side --}}
                <a href="{{url('/')}}" class="p-4 text-left bg-cyan-700 rounded-full  text-white font-semibold text-4xl uppercase tracking-wide ">Complaint</a>
            
            {{-- Right Side --}}
                <div class="flex space-x-8 p-3">
                    {{-- Item1 --}}
                    <a href="{{url('login')}}" class="text-xl text-white hover:scale-105 duration-100 {{request()->is('login')?  'text-cyan-900 font-semibold' : '' }}">User Login</a>
                    <a href="{{route('register')}}" class="text-xl text-white hover:scale-105 duration-100 {{request()->is('register')?  'text-cyan-900 font-semibold' : '' }}">User Registration</a>
                     <a href="{{url('login')}}" class="text-xl text-white hover:scale-105 duration-100 {{request()->is('')?  'text-cyan-900 font-semibold' : '' }}">Admin</a>
                </div>
        </div>