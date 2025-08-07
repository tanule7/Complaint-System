<x-layout-admin>


    <x-alert type="success" message="{{session('success')}}" ></x-alert>

    <div class="flex-col px-20 pt-20 pb-7 w-full  space-y-5">


        {{-- Item1 --}}
        {{-- Provera da li je admin ulogovan ili subadmin pa u odnosu na to prikaz koliko ima todo da uradi --}}
        @php 
            $totalToDo = auth()->user()->role === 'admin' ? $numComplaints : $assignedComplaintsSub;
        @endphp
        <div class="w-full h-36 bg-blue-600 rounded-md">
            <h1 class=" pt-5 text-white font-semibold text-2xl text-center">Total To Do</h1>
            <h1 class=" pt-5 text-white font-bold text-2xl text-center">{{$totalToDo}}</h1>
        </div>

         {{-- Item2 --}}
         @php 
            $totalClosed = auth()->user()->role === 'admin' ? $closedComplaints : $closedComplaintsSub;
        @endphp
        <div class="w-full h-36 bg-teal-600 rounded-md">
            <h1 class=" pt-5 text-white font-semibold text-2xl text-center">Closed</h1>
            <h1 class=" pt-5 text-white font-bold text-2xl text-center">{{$totalClosed}}</h1>
        </div>

         {{-- Item3 --}}
        <div class="w-full h-36 bg-emerald-500 rounded-md">
            <h1 class=" pt-5 text-white font-semibold text-2xl text-center">Sub-Admins</h1>
            <h1 class=" pt-5 text-white font-bold text-2xl text-center">{{$subAdmins}}</h1>
        </div>

    
    </div>


</x-layout-admin>