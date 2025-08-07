<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


use AuthorizesRequests;

class ComplaintController extends Controller
{

    public function index(): View
    {
        return view('user.profile');
    }

   
    //desc see all complaints user has made
    //route GET /complaints/profile
    public function history(): View
    {
        $complaints = Complaint::where('user_id', auth()->id())->orderBy('created_at', 'desc')->get();

        return view('complaint.history')->with('complaints', $complaints);
    }


    //@desc form for creating complaiment
    //@route GET /complaints/create
    public function create(): View
    {

        return view('complaint.create');
    }

 
    //@desc store  complaiment
    //@route POST /complaints/create
    public function store(Request $request): RedirectResponse
    {

        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string',
            'attachment' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',

        ]);

        $validatedData['user_id'] = auth()->user()->id;   //mogli smo i auth()->id();



        if ($request->hasFile('attachment')) {
            //store the file and get path
            $path = $request->file('attachment')->store('attachment', 'public');
            //add path to validated data
            $validatedData['attachment'] = $path;
        }



        Complaint::create($validatedData);

        return redirect()->route('user.dashboard')->with('success', 'Complaint  created successfully');
    }


    //@desc see specific complaiment info
    //@route GET /complaints/{$id}
    public function show(Complaint $complaint): View
    {
        return view('complaint.show')->with('complaint', $complaint);
    }

    public function updateStatus(Request $request, Complaint $complaint): RedirectResponse
    {
        $validatedData = $request->validate([
            'status' => 'required|string',
            'response' => 'nullable|string',
        ]);


        $complaint->update($validatedData);

        return redirect()->route('admin.dashboard')->with('success', 'Complaint Closed successfully');
    }

     //@desc delete a complaint 
    //@route DELETE /complaint/{$id}
    public function destroy(Complaint $complaint): RedirectResponse
    {
        $complaint->delete();
        
        return redirect()->back();

    }


   




}
