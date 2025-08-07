<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Complaint;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



class AdminController extends Controller
{
    // @desc dashboard
    // GET /admin/dashboard
    public function index(): View
    {
        // za subadmina
        $user = Auth::user();
        $assignedComplaintsSub = $user->assignedComplaints()->where('status', 'pending')->count();
        $closedComplaintsSub = $user->assignedComplaints()->where('status', 'closed')->count();

        
       
        $numComplaints = Complaint::where('status', 'pending')->count();
        $closedComplaints = Complaint::where('status', 'closed')->count();
        $subAdmins = User::where('role', 'sub-admin')->count();


        return view('admin.dashboard',
        [
            'numComplaints' => $numComplaints,
            'closedComplaints' => $closedComplaints,
            'subAdmins' => $subAdmins,
            'assignedComplaintsSub' => $assignedComplaintsSub,
            'closedComplaintsSub' => $closedComplaintsSub,
        ]
    );
    }

    public function subAdmin(): View
    {
        return view('admin.add-subadmin');
    }


    public function storeSubadmin(Request $request): RedirectResponse
    {

        $data = $request->validate([
            'name' =>  'required|string|max:100',
            'email' => 'required|email|max:100|unique:users',
            'password' => 'required|min:4',
            'address' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'zip_code' => 'nullable|string',
            'contact' => 'nullable|string',
        ]);

        $data['role'] = 'sub-admin';

        $data['password'] = Hash::make($data['password']);

        $subadmin = User::create($data);

        return redirect()->route('admin.dashboard')->with('success', 'You have created Sub-admin');
    }



    public function manageSubadmin(): View
    {

        $subadmin = User::where('role', 'sub-admin')->get();
        return view('admin.manage-subadmin')->with('subadmin', $subadmin);
    }

    //@desc Show info about subadmin
    //@route GET   /admin/subadmin-show
    public function subadminShow(User $user): View
        {
            
            return view('admin.subadmin-show')->with('user', $user);

        }

    //@desc Show all pending complaints
    //@route GET /admin/pending
    public function pending(): View
    {
        // uzimanje complaintsa samo vezanih za tog subadmina koji se prijavio
        $user = Auth::user();
        $assignedComplaints = $user->assignedComplaints()->orderBy('created_at', 'desc')->get();

        $pendingComplaints = Complaint::where('status', 'pending')->orderBy('created_at', 'desc')->get();

        return view('admin.pending', [
            'pendingComplaints' => $pendingComplaints,
            'assignedComplaints' => $assignedComplaints,
        ]);
    }


    //@desc Show that  pending complaint
    //@route GET /admin/pending-show   
    public function pendingShow(Complaint $complaint): View
    {

        $user = $complaint->user;
        $subAdmins = User::where('role', 'sub-admin')->get();
        $forwarded = $complaint->subadmins;
        return view('admin.pending-show', [
            'complaint' => $complaint,
            'subAdmins' => $subAdmins,
            'forwarded' => $forwarded,
        ]);
    }

    //@desc Show closed complaints
    //@route GET /admin/closed
    public function closed(): View{

        $user = Auth::user();
        $assignedComplaints = $user->assignedComplaints()->orderBy('created_at', 'desc')->get();

        $closedComplaints = Complaint::where('status', 'closed')->orderBy('created_at', 'desc')->get();
        return view('admin.closed', [

            'closedComplaints'=> $closedComplaints,
            'assignedComplaints' => $assignedComplaints,
        ]);
    }





}

