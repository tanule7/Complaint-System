<x-layout-user>


        {{-- Name of profile --}}
        <h1 class="text-xl font-medium text-gray-600 tracking-wide">{{$user->name}}'s Profile (Informations)</h1>

        <x-alert type="success" message="{{session('success')}}" ></x-alert>

        {{-- Form --}}
        <form action="{{route('profile.update')}}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex justify-between p-10  w-full h-full space-x-6">
            {{-- Left side --}}
            <div class="flex flex-col w-1/2 space-y-10">

                    <x-inputs.textprofile name="name" id="name" label="Full name" :value="$user->name"  ></x-inputs.textprofile>

                    <x-inputs.textprofile name="contact" id="contact" label="Phone Number" :value="$user->contact" ></x-inputs.textprofile>

                    <x-inputs.textprofile name="state" id="state" label="State" :value="$user->state" ></x-inputs.textprofile>

                    <x-inputs.textprofile name="zip_code" id="zip_code" label="Zip Code" :value="$user->zip_code"></x-inputs.textprofile>

                    <x-inputs.textprofile name="avatar" id="avatar" label="Avatar" type="file" :value="$user->avatar" ></x-inputs.textprofile>

            </div>

            {{-- Right Side --}}
            <div class="flex flex-col w-1/2 space-y-10 ">

                    <x-inputs.textprofile name="email" id="email" label="Email" :value="$user->email" ></x-inputs.textprofile>

                    <x-inputs.textprofile name="address" id="address" label="Address" :value="$user->address"  ></x-inputs.textprofile>

                    <x-inputs.textprofile name="country" id="country" label="Country" :value="$user->country" ></x-inputs.textprofile>

                    <x-inputs.textprofile name="created_at" id="created_at" label="Registered date"  :value="$user->created_at" :disabled="true" ></x-inputs.textprofile>
 
            </div>     
        </div>
        
        {{-- Button --}}
        <div class=" flex w-full justify-end pr-10"> 
                <x-button type="submit" label="Update" mx="mx-0" ></x-button>
            </div>
        </div>
        
        </form>


</x-layout-user>