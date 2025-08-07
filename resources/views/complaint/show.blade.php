<x-layout-user>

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
                <td class="px-4 py-2 border text-center">{{ $complaint->status }}</td>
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
           
       </table>

       @if($complaint->response)
    
       <div class="p-5 mt-10 bg-cyan-500 bg-opacity-80 rounded-xl">
            <h2 class="text-xl font-semibold text-white ">Response from Admin:</h2>
            <p class="pl-5 py-2 font-medium text-white"> {{$complaint->response}}</p>
       </div>

       @endif

       {{-- Go Back --}}
       <x-previous :url="url()->previous()" label="Back"></x-previous>
</x-layout-user>