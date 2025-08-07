<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class RegController extends Controller
{
    //@desc Register user
    //@rute GET /register
    public function register():View
    {
        return view('auth.register');
    }


    //@desc store user in database
    //@rute POST /register
    public function store(Request $request):RedirectResponse{

        //1. sacuvaj u nesto te inpute/validuj ih
        //2. hashuj sifru
        //3. posalji konacno u bazu

        $data = $request->validate([
            'name' =>  'required|string|max:100',
            'email' => 'required|email|max:100|unique:users',
            'password' => 'required|min:4|confirmed'
        ]);

        $data['password']=Hash::make($data['password']);
        $user = User::create($data);
        
        return redirect(route('login'));

        
        
    }
}
