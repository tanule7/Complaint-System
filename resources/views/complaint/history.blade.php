<x-layout-user>


   <table class="min-w-full table-auto border border-gray-300 ">
    <thead class="bg-gray-100 ">
        <tr>
            <th class="px-4 py-2 text-center border font-semibold">Complaint Number</th>
            <th class="px-4 py-2 text-center border font-semibold">Reg Date</th>
            <th class="px-4 py-2 text-center border font-semibold">Status</th>
            <th class="px-4 py-2 text-center border font-semibold">Action</th>
        </tr>
    </thead>
    @foreach($complaints as $complaint)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center">{{ $complaint->title }}</td>
                <td class="px-4 py-2 border text-center">{{ $complaint->created_at }}</td>
                <td class="px-4 py-2 border text-center">
                    <span class="px-2 py-1 text-xs rounded   {{$complaint->status === 'pending' ? 'bg-red-400' : 'bg-teal-500'}}  text-white">
                        {{ $complaint->status }}
                    </span>
                </td>
                <td class="px-1 py-2 border text-center">
                    <a href="{{route('complaints.show', $complaint->id)}}"  class="px-6 py-1 text-md rounded bg-blue-400 text-white">
                        Action
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
   </table>


</x-layout-user>