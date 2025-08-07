<x-layout-admin>

        {{-- Table --}}

        

       <table class="min-w-full table-auto border border-gray-300 ">
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Complaint Number</td>
                <td class="px-4 py-2 border text-center">{{ $complaint->id }}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Complaint Name</td>
                <td class="px-4 py-2 border text-center">{{ $complaint->title }}</td>
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Category</td>
                <td class="px-4 py-2 border text-center">{{ $complaint->category }}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Complaint Status</td>
                <td class="px-4 py-2 border text-center">
                    <span class="px-2 py-1 text-xs rounded bg-red-400 text-white">
                        {{ $complaint->status }}
                    </span>
                </td>           
             </tr>
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Created at</td>
                <td class="px-4 py-2 border text-center">{{ $complaint->created_at }}</td>
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Attachment</td>
                <td class="px-4 py-2 border text-center">
                    @if ($complaint->attachment && file_exists(storage_path('app/public/' . $complaint->attachment)))
                        <a href="{{ asset('storage/' . $complaint->attachment) }}" target="_blank" class="text-gray-600 font-semibold">
                                View
                        </a>
                    @else
                        <a href="">/</a>
                    @endif
                </td>     
            </tr>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Description</td>
                <td class="px-4 py-2 border text-left" colspan="3">
                    {{ $complaint->description }}
                </td>
            </tr>
            <tr class="hover:bg-gray-50">
            @if(Route::currentRouteName() === 'pending.show')
                @if(auth()->user()->role === 'admin')
                    <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Forward to Sub-admin</td>
                    <td class="px-4 py-2 border text-left" >
                        <button id="showPermissionBtn"  class=" px-4 py-1 bg-teal-500 rounded-md text-white font-semibold">Forward</button>
                    </td>
                @endif
            @endif
                <td class="px-4 py-2 border text-center bg-gray-100 font-medium">Forwarded To</td>
                <td class="px-4 py-2 border text-left" >
                    @foreach($complaint->subadmins as $subadmin)
                            <button  class=" px-4 py-1 bg-orange-400 rounded-md text-white font-semibold">{{$subadmin->name}}</button>

                    @endforeach
               
                </td>

            </tr>
           
                  
           
       </table>


    {{-- Permision Box --}}
    <form action="{{ route('complaint.assign', $complaint->id) }}" method="POST">
        @csrf
        <div id="permissionBox" class="invisible flex p-5 my-5 bg-teal-500 rounded-md text-white space-x-5">
            <div class="flex space-x-5 items-center">
                <h1 class="font-semibold text-md tracking-wide">Permission to: </h1>
                <select
                    name="subadmin"
                    id="subadmin"
                    class="block text-black font-medium px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500"
                    style="min-width: 250px;"
                >
                    <option value=""> Select subadmin </option>
                    @foreach($subAdmins as $subAdmin)
                        <option value="{{ $subAdmin->id }}">
                            {{ $subAdmin->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class=" px-4 py-2 bg-white text-teal-600 font-semibold rounded-md hover:bg-teal-100">
                Assign Selected
            </button>
        </div>
    </form>



    {{-- Take Action section --}}


    <div class="relative w-full ">
        {{-- Action left side --}}
        <div>
         @if(Route::currentRouteName() === 'pending.show')
            <form action="{{route('pending.closed', $complaint->id)}}" method="POST">
                @csrf
                <div id='actionBox' class="relative p-20 pt-10  h-max w-1/2  bg-gray-100 rounded-xl  ">
                
                    <h1 class="font-semibold text-teal-500 text-opacity-100 text-xl">Complaint No: {{$complaint->id}}</h1>

                    {{-- Status --}}
                    <div class=" p-5 h-20 w-64 mt-10 flex space-x-5 bg-gray-300 rounded-xl ">
                        <label for="status" class="my-auto font-medium">Status</label>
                        <select name="status" id="status" class="block  px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-teal-500 focus:border-teal-500">
                            <option value="pending">Pending</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>

                    {{-- Remark  --}}
                    <div class=" p-5 h-20 w-64 mt-10 flex space-x-5 bg-gray-300 rounded-xl ">
                        <label for="status" class="my-auto font-medium">Remark</label>
                        <x-inputs.textarea name="response" id="response" bg="bg-white"></x-inputs.textarea>
                    </div>

                    <button  class="absolute right-5 bottom-5  px-4 py-2 bg-teal-500 rounded-md text-white font-semibold">Submit</button>

                </div>
            </form>
         @else

            <div id='actionBox' class="relative p-20 pt-10  h-max w-1/2  bg-gray-100 rounded-xl  ">
                <h2 class="text-center mb-10 text-xl text-teal-500  font-medium tracking-wide">Response To Complaint:</h2>
                <h3 class="text-center text-gray-600 font-medium text-md ">{{$complaint->response}}</h3>
            </div>


         @endif

        </div>

        
        {{-- User details right side --}}
        <div class="absolute pl-20 -top-20 -right-48  bottom-0 w-[740px]">
            <div id='actionBox' class="relative p-5 pt-10 mt-20 h-[390px] w-1/2  bg-gray-100 rounded-xl  ">

                    <h1 class="font-semibold text-teal-500 text-opacity-100 text-xl">User's Details</h1>
                    <p class="font-medium text-gray-600 mt-10">Name: {{$complaint->user->name}}</p>
                    <p class="font-medium text-gray-600 mt-3">Email: {{$complaint->user->email}}</p>
                    <p class="font-medium text-gray-600 mt-3">Contact: {{$complaint->user->contact}}</p>
                    <p class="font-medium text-gray-600 mt-3">Address: {{$complaint->user->address}}</p>

                    
            </div>                       
        </div>

        

    </div> 

</x-layout-admin>