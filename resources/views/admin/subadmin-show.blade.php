<x-layout-admin>

    <h1 class="font-bold text-teal-500 text-xl mb-10 uppercase ">{{$user->name}}'s Information</h1>

    
    {{-- Informations About Sub-admin --}}
     <table class="min-w-full table-auto border border-gray-300 ">
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Sub-Admin Num</td>
                <td class="px-4 py-2 border text-center">{{ $user->id }}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Sub-Admin Name</td>
                <td class="px-4 py-2 border text-center">{{ $user->name }}</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Email</td>
                <td class="px-4 py-2 border text-center">{{$user->email}}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Contact</td>
                <td class="px-4 py-2 border text-center">{{$user->contact}}</td>          
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Address</td>
                <td class="px-4 py-2 border text-center">{{$user->address}}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">State</td>
                <td class="px-4 py-2 border text-center">{{$user->state}}</td>          
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Country</td>
                <td class="px-4 py-2 border text-center">{{$user->country}}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Zip Code</td>
                <td class="px-4 py-2 border text-center">{{$user->zip_code}}</td>          
            </tr>
     </table>


    {{-- Complaints to do that sub-admin --}}
     @if($user->assignedComplaints )
        <h1 class="font-bold text-teal-500 text-xl mt-20 mb-10 uppercase ">{{$user->name}}'s Complaints To Do</h1>

        <table class="min-w-full table-auto border border-gray-300 ">
            <thead class="bg-gray-100 ">
                <tr>
                    <th class="px-4 py-2 text-center border font-semibold">Complaint No</th>
                    <th class="px-4 py-2 text-center border font-semibold">Complaint Name</th>
                    <th class="px-4 py-2 text-center border font-semibold">Reg Date</th>
                    <th class="px-4 py-2 text-center border font-semibold">Status</th>
                    <th class="px-4 py-2 text-center border font-semibold">Action</th>

                </tr>
            </thead>
            @foreach($user->assignedComplaints as $complaint)
                @if($complaint->status == 'pending')
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border text-center">{{$complaint->id}}</td>
                        <td class="px-4 py-2 border text-center">{{$complaint->title}}</td>
                        <td class="px-4 py-2 border text-center">{{$complaint->created_at}}</td>
                        <td class="px-4 py-2 border text-center">
                            <span class="px-2 py-1 text-xs rounded bg-red-400 text-white">
                                {{ $complaint->status }}
                            </span>
                        </td>
                        <td class="px-1 py-2 border text-center">
                            <a href="{{route('pending.show', $complaint->id)}}"  class="px-6 py-1 text-md rounded bg-teal-500 text-white">
                                Action
                            </a>
                        </td>
        
                    </tr>
                @endif
            @endforeach
        
        </table>

    @else
        <h1 class="mt-10 text-md font-medium text-gray-600 ">Still No Complaints Forwarded To Do  <span class="text-red-400">X</span></h1>
    @endif

    
    {{-- Go Back --}}
    <x-previous :url="url()->previous()" label="Back"></x-previous>


      

</x-layout-admin>