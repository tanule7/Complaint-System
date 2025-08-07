 {{-- Main Title --}}
        <div class="mt-60 max-w-3xl  mx-auto p-12  bg-gray-200 bg-opacity-70 shadow-2xl rounded-full">
            <h1 class="font-bold text-center text-cyan-800 text-4xl opacity-100">How Can We Help You?</h1>
            <p class="py-2 text-bold text-center font-sm text-cyan-800">Search here your complaint status.</p>
            {{-- Button part --}}
            <div class="mt-6 flex justify-between space-x-3">
                {{-- Left Side --}}
                <input type="text" placeholder="Enter Your complaint number" class="w-3/4 px-6 py-4 text-center text-white font-bold shadow-2xl placeholder:text-gray-300 rounded-l-full bg-cyan-700 tracking-wide focus:outline-none opacity-90">
          
                {{-- Right Side --}}
                <x-button round="rounded-r-full" label="Search"> </x-button>
            </div>
        </div>