<x-layout-admin>
   

    @auth
    {{-- Provera da li je admin ulogovan, i prikazuje sve koji su close comlaints --}}
    @if(auth()->user()->role === 'admin')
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
            @foreach($closedComplaints as $complaint)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border text-center">{{$complaint->id}}</td>
                        <td class="px-4 py-2 border text-center">{{$complaint->title}}</td>
                        <td class="px-4 py-2 border text-center">{{$complaint->created_at}}</td>
                        <td class="px-4 py-2 border text-center">
                            <span class="px-2 py-1 text-xs rounded bg-teal-500 text-white">
                                {{ $complaint->status }}
                            </span>
                        </td>
                            <td class="flex px-1 py-2 justify-center  border text-center space-x-3  ">
                            <a href="{{route('closed.show', $complaint->id)}}"  class="px-2 py-1 text-md rounded bg-teal-500 text-white">
                                Action
                            </a>
                            <form action="{{route('complaint.destroy', $complaint->id)}}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"  class="px-3 pt-1 pb-2  text-md rounded bg-red-400 text-white">
                                    x
                                    </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else
        {{-- ako je ulogovan Sub-admin, prikazuje close koje je samo on zatvorio --}}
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
                @foreach($assignedComplaints as $complaint)
                    @if($complaint->status === 'closed')
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border text-center">{{$complaint->id}}</td>
                            <td class="px-4 py-2 border text-center">{{$complaint->title}}</td>
                            <td class="px-4 py-2 border text-center">{{$complaint->created_at}}</td>
                            <td class="px-4 py-2 border text-center">
                                <span class="px-2 py-1 text-xs rounded bg-red-400 text-white">
                                    {{ $complaint->status }}
                                </span>
                            </td>
                            <td class="flex px-1 py-2 justify-center  border text-center space-x-3  ">
                                <a href="{{route('closed.show', $complaint->id)}}"  class="px-6 py-1 text-md rounded bg-teal-500 text-white">
                                    Action
                                </a>
                                 
                            </td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>


    @endif

   @endauth

</x-layout-admin>