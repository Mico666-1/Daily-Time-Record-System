<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function signUp(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'min:3', 'max:30', Rule::unique('users', 'name')],
            'email' => ['required', 'min:8', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'min:8', 'max:16']
        ]);
        $data['password'] = bcrypt($data['password']);
        auth()->login(User::create($data));
        return redirect('/');
    }
    public function logIn(Request $request)
    {
        $data = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);
        if(auth()->attempt(['email' => $data['email'], 'password' => $data['password']]))
        {
            $request->session()->regenerate();
        }
        return redirect('/');
    }
    public function logOut()
    {
        auth()->logout();
        return redirect('/');
    }
}
