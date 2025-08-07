<x-layout-admin>


        {{-- Name of profile --}}
        <h1 class="text-xl font-medium text-gray-600 tracking-wide">Add Sub-Admin</h1>

        <x-alert type="success" message="{{session('success')}}" ></x-alert>

        {{-- Form --}}
        <form action="{{route('addSubadmin.store')}}" method="POST">
            @csrf
            <div class="flex justify-between p-10  w-full h-full space-x-6">
            {{-- Left side --}}
            <div class="flex flex-col w-1/2 space-y-10">

                    <x-inputs.textprofile name="name" id="name" label="Sub-admin name"   ></x-inputs.textprofile>


                    <x-inputs.textprofile name="password" type="password" id="password" label="Password"  ></x-inputs.textprofile>


                    <x-inputs.textprofile name="state" id="state" label="State" ></x-inputs.textprofile>

                    <x-inputs.textprofile name="zip_code" id="zip_code" label="Zip Code" ></x-inputs.textprofile>
            </div>

            {{-- Right Side --}}
            <div class="flex flex-col w-1/2 space-y-10 ">

                    <x-inputs.textprofile name="email" id="email" label="Email"  ></x-inputs.textprofile>

                    <x-inputs.textprofile name="address" id="address" label="Address"   ></x-inputs.textprofile>

                    <x-inputs.textprofile name="country" id="country" label="Country"  ></x-inputs.textprofile>

                    <x-inputs.textprofile name="contact" id="contact" label="Phone Number"  ></x-inputs.textprofile>


 
            </div>     
        </div>
        
        {{-- Button --}}
        <div class=" flex w-full justify-end pr-10"> 
                <x-button type="submit" color="bg-teal-500" hovercolor="hover:bg-teal-600" label="Create Sub-admin" mx="mx-0" ></x-button>
            </div>
        </div>
        
        </form>


</x-layout-admin>