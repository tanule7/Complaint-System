
{{-- Container-full --}}
    <div class="p-5 min-w-[320px] h-[800px]  bg-white rounded-md shadow-xl ">

         {{-- Prikaz avatara --}}
            <div class="w-20 h-20 mx-auto  rounded-full overflow-hidden ">
                @if(auth()->user()->avatar)
                    <img src="{{asset('storage/' . auth()->user()->avatar)}}" alt="" >
                @else
                    <img src="{{asset('storage/avatars/gost.avif') }}" alt="">
                @endif
            </div>
                <h1 class="mt-2 text-center text-gray-600 font-medium">{{auth()->user()->name}}</h1>

         
        <div class=" mt-20 flex flex-col mx-auto  space-y-2">

            <x-link url="/complaints/dashboard" label="Dashboard" ></x-link>

            <div class="hover:bg-purple-200 hover:rounded-md duration-150 hover:bg-opacity-20">
                  <div x-data="{ open: false }" class="p-3">            
                        <div @click="open = !open"  class=" p-3 text-gray-600 text-center text-xl font-medium hover:rounded-md hover:cursor-pointer duration-105">Account Settings</div>
                            <div x-show="open" x-transition.duration.300ms class=" mt-2 text-center text-gray-500 mx-auto font-semibold text-md">
                                <x-link url="profile" label="Profile" text="text-md" font="semibold" color="text-gray-500" ></x-link>
                            </div>
                            <div x-show="open" x-transition.duration.300ms class=" mt-2  text-center text-gray-500 mx-auto font-semibold text-md">
                                <x-link url="password" label="Change Password" text="text-md" font="semibold" color="text-gray-500" ></x-link>
                            </div>
                  </div>
            </div>
          

            <x-link url="/complaints/create" label="Lodge Complaint" ></x-link>
            <x-link url="/complaints/history" label="Complaint History" ></x-link>

            <div class="pt-8">
                <div class="w-full flex items-center justify-center p-3  hover:bg-red-300  hover:rounded-md duration-150 hover:bg-opacity-20">
                 <x-logout color="text-gray-600" text="text-xl" font="font-medium"></x-logout>
                </div>
            </div>
        </div>
    </div>
