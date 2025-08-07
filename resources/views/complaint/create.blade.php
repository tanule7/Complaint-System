<x-layout-user>


        {{-- Name of profile --}}
        <h1 class="text-xl font-medium text-gray-600 tracking-wide">Register Your Complaint</h1>

        <x-alert type="success" message="{{session('success')}}" ></x-alert>

        {{-- Form --}}
        <form action="/complaints" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex justify-between p-10  w-full h-full space-x-6">
            {{-- Left side --}}
            <div class="flex flex-col w-1/2 space-y-10">

                    <x-inputs.textprofile name="title" id="title" label="Title"  ></x-inputs.textprofile>

                    <x-inputs.textprofile name="category" id="category" label="Category"  ></x-inputs.textprofile>

                    <x-inputs.textprofile type="file" name="attachment" id="attachment" label="Attachment" ></x-inputs.textprofile>

                    <x-inputs.textarea name="description" id="description" label="Description" height="h-36" ></x-inputs.textarea>

            </div>

             
        </div>
        
        {{-- Button --}}
        <div class="pl-10 flex w-full justify-start pr-10"> 
                <x-button type="submit" label="Complaint" mx="mx-0" ></x-button>
            </div>
        </div>
        
        </form>


</x-layout-user>