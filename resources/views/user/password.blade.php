<x-layout-user>

    <h1 class="text-xl font-medium text-gray-600 tracking-wide">User Change Password</h1>


    <form action="{{route('password.update')}}" method="POST">
    @csrf
        <div class="flex flex-col w-1/2 pt-10 space-y-8">
                
                <x-inputs.textprofile name="current_password" id="current_password"  label="Current Password" type="password"></x-inputs.textprofile>

                <x-inputs.textprofile name="new_password" id="new_password"  label="New Password" type="password"></x-inputs.textprofile>

                <x-inputs.textprofile name="new_password_confirmation" id="new_password_confirmation" label="Confirm New Password" type="password"></x-inputs.textprofile>

                <div class=" flex w-full"> 
                    <x-button type="submit" label="Update" mx="mx-0" ></x-button>
                </div>
            
            
        </div>
    </form>
    

</x-layout-user>