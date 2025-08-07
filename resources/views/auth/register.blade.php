<x-layout>

   <div class="mt-24 max-w-md  mx-auto p-12  bg-gray-200 bg-opacity-70 shadow-2xl rounded-md ">
            <form action="{{route('register.store')}}" method="POST" class="flex flex-col space-y-5">
                @csrf 
                <h1 class="text-center text-cyan-700 font-bold text-2xl uppercase">Register</h1>
                
                <x-inputs.text id="name" name="name" placeholder="Enter your Full Name"> </x-inputs.text>
                <x-inputs.text id="email" name="email" placeholder="Enter your email"> </x-inputs.text>
                <x-inputs.text id="password" name="password" type="password" placeholder="Enter your password"> </x-inputs.text>
                <x-inputs.text id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm your password"> </x-inputs.text>

               
              

                <x-button width='w-1/2' label="Sign up"> </x-button>

                <a href="{{route('login')}}" class="text-cyan-700 max-w-sm font-semibold mx-auto">You have already account?</a>

            </form>
        </div>
</x-layout>