<x-layout-admin>


   <table class="min-w-full table-auto border border-gray-300 ">
    <thead class="bg-gray-100 ">
        <tr>
            <th class="px-4 py-2 text-center border font-semibold">#</th>
            <th class="px-4 py-2 text-center border font-semibold">Name</th>
            <th class="px-4 py-2 text-center border font-semibold">Email</th>
            <th class="px-4 py-2 text-center border font-semibold">Reg. Date</th>
            <th class="px-4 py-2 text-center border font-semibold">Action</th>

        </tr>
    </thead>
    @foreach($subadmin as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border text-center">{{ $user->id }}</td>
                <td class="px-4 py-2 border text-center">{{ $user->name }}</td>
                <td class="px-4 py-2 border text-center">{{ $user->email }}</td>
                <td class="px-4 py-2 border text-center">{{ $user->created_at }}</td>
                <td class="flex px-1 py-2 justify-center  border text-center space-x-3  ">
                    <a href="{{route('subadmin.show', $user->id)}}"  class="px-6 py-1  text-md rounded bg-teal-500 text-white">
                        Action
                    </a>
                    <form action="{{route('subadmin.destroy', $user->id)}}" method="POST">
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


</x-layout-admin>