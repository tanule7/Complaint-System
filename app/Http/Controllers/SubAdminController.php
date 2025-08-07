<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class SubAdminController extends Controller
{
    

    // Dodeljivaje complainta to subadminu
    public function assignComplaint(Request $request, Complaint $complaint)
    {
        $request->validate([
            'subadmin' => 'required|exists:users,id',
        ]);

        // Dodeli subadmina complaintu bez brisanja postojećih
        $complaint->subadmins()->syncWithoutDetaching([$request->subadmin]);

        return redirect()->route('admin.dashboard')->with('success', 'You have  forwarded Complaint to  Subadmin.');
    }


    public function destroy(User $user):RedirectResponse{
        
        
        $user->delete();
        

        return redirect()->back();

    }
}
