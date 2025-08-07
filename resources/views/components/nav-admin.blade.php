
{{-- Container-full --}}
    <div class="p-5 min-w-[320px] h-[800px]  bg-white rounded-md shadow-xl ">

        <h1 class=" mt-10 text-center font-semibold text-2xl tracking-widest text-teal-700 ">Hello <br> {{auth()->user()->name}}</h1>
            @if(auth()->user()->role === 'sub-admin')
                        <h3 class=" mt-1 text-center font-medium text-sm tracking-widest text-teal-700 ">-subadmin-
                        </h3>
            @endif
       


        <div class=" mt-32 flex flex-col mx-auto  space-y-2">
            <x-link :url="route('admin.dashboard')" label="Dashboard" ></x-link>


            @auth 
                @if(auth()->user()->role === 'admin')
                    <div class="hover:bg-purple-200 hover:rounded-md duration-150 hover:bg-opacity-20">
                        <div x-data="{ open: false }" class="p-3">            
                                <div @click="open = !open"  class=" p-3 text-gray-600 text-center text-xl font-medium hover:rounded-md hover:cursor-pointer duration-105">Sub-admin</div>
                                    <div x-show="open" x-transition.duration.300ms class=" mt-2 text-center text-gray-500 mx-auto font-semibold text-md">
                                        <x-link :url="route('addSubadmin')" label="Add Subadmin" text="text-md" font="semibold" color="text-gray-500" ></x-link>
                                    </div>
                                    <div x-show="open" x-transition.duration.300ms class=" mt-2  text-center text-gray-500 mx-auto font-semibold text-md">
                                        <x-link :url="route('addSubadmin.manage')" label="Manage Subadmin" text="text-md" font="semibold" color="text-gray-500" ></x-link>
                                    </div>
                        </div>
                    </div>
                @endif
                
            @endauth
      
            
          

            <div class="hover:bg-purple-200 hover:rounded-md duration-150 hover:bg-opacity-20">
                  <div x-data="{ open: false }" class="p-3">            
                        <div @click="open = !open"  class=" p-3 text-gray-600 text-center text-xl font-medium hover:rounded-md hover:cursor-pointer duration-105">Manage Complaint</div>
                            
                             <div x-show="open" x-transition.duration.300ms class=" mt-2  text-center text-gray-500 mx-auto font-semibold text-md">
                                <x-link :url="route('pending')" label="Pending " text="text-md" font="semibold" color="text-gray-500" ></x-link>
                            </div>
                             <div x-show="open" x-transition.duration.300ms class=" mt-2  text-center text-gray-500 mx-auto font-semibold text-md">
                                <x-link :url="route('closed')" label="Closed Complaints " text="text-md" font="semibold" color="text-gray-500" ></x-link>
                            </div>
                  </div>
            </div>



            <div class="pt-8">
                <div class="w-full flex items-center justify-center p-3  hover:bg-red-300  hover:rounded-md duration-150 hover:bg-opacity-20">
                 <x-logout color="text-gray-600" text="text-xl" font="font-medium"></x-logout>
                </div>
            </div>
        </div>
    </div>
