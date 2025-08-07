<x-layout-user>
 


    <x-alert type="success" message="{{session('success')}}" ></x-alert>

    <div class="flex-col px-20 pt-20 pb-7 w-full  space-y-5">


        {{-- Item1 --}}
        
        <div class="w-full h-36 bg-blue-600 rounded-md">
            <h1 class=" pt-5 text-white font-semibold text-2xl text-center">Complaints You Made</h1>
            <h1 class=" pt-5 text-white font-bold text-2xl text-center">{{$complaints}}</h1>
        </div>

         {{-- Item2 --}}
        
        <div class="w-full h-36 bg-teal-600 rounded-md">
            <h1 class=" pt-5 text-white font-semibold text-2xl text-center">Pending</h1>
            <h1 class=" pt-5 text-white font-bold text-2xl text-center">{{$complaintsPending}}</h1>
        </div>

         {{-- Item3 --}}
        <div class="w-full h-36 bg-emerald-500 rounded-md">
            <h1 class=" pt-5 text-white font-semibold text-2xl text-center">Closed</h1>
            <h1 class=" pt-5 text-white font-bold text-2xl text-center">{{$complaintsClosed}}</h1>
        </div>

    
    </div>

</x-layout-user>