<x-layout>

   <div class="mt-24 max-w-md  mx-auto p-12  bg-gray-200 bg-opacity-70 shadow-2xl rounded-md ">
            <form action="{{route('login.authenticate')}}" method="POST"  class="flex flex-col space-y-5">
                @csrf 
                <h1 class="text-center text-cyan-700 font-bold text-2xl uppercase">Log in</h1>

                <x-inputs.text id="email" name="email" placeholder="Enter Your Email"></x-inputs.text>
                <x-inputs.text id="password" type="password" name="password" placeholder="Enter Your Password"></x-inputs.text>
                <x-button type="submit" width='w-1/2' label="Sign up"> </x-button>

                <a href="{{url('/register')}}" class="text-cyan-700 max-w-sm font-semibold mx-auto">Don't have already account?</a>

            </form>
        </div>
</x-layout>