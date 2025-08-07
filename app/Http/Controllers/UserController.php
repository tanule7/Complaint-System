<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller


{


    //@desc status of complaints
    //@route GET /complaints/dashboard
    public function dashboard(): View
    {
        $user = Auth::user();

        $complaints = $user->complaintsListings()->count();
        $complaintsPending = $user->complaintsListings()->where('status', 'pending')->count();
        $complaintsClosed = $user->complaintsListings()->where('status', 'closed')->count();

        return view('user.dashboard', [
            'complaints' => $complaints,
            'complaintsPending' => $complaintsPending,
            'complaintsClosed' => $complaintsClosed,
        ]);
    }


    //@desc accessing the profile view
    //@route GET /complaints/profile
    public function profile(): View
    {

        $user = Auth::user();

        return view('user.profile')->with('user', $user);
    }

    //@desc updating info about profile
    //@route POST /complaints/profile
    public function update(Request $request): RedirectResponse
    {

        $user = Auth::user();

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->contact = $request->input('contact');
        $user->state = $request->input('state');
        $user->zip_code = $request->input('zip_code');
        $user->address = $request->input('address');
        $user->country = $request->input('country');


        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::delete('public/' . $user->avatar);
            }
            //store the file and get path
            $path = $request->file('avatar')->store('avatars', 'public');
            //add path to validated data
            $user->avatar = $path;
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'You Have Successfully Updated The Profile');
    }


    //@desc show form for the password
    //@rute GET /password
    public function password(): View
    {
        $user = Auth::user();
        return view('user.password')->with('user', $user);
    }


    // @desc Update password
    // @rute POST /password 

    public function changePassword(Request $request): RedirectResponse
    {

        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'], // confirms with new_password_confirmation
        ]);

        $user = Auth::user();

        // Provera da li odgovara tren sifra
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'password is incorrect']);
        }


        // Update šifre
        $user->password = Hash::make($request->new_password);
        $user->save();



        return redirect()->route('profile')->with('success', 'Password updated successfully.');
    }
}
