<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function index(){
        return view("auth.register");
    }

    public function store(RegisterRequest $request){
         $userData = $request->validated();
         $userData["password"] = bcrypt($userData["password"]);
         $user = User::create($userData);

         Auth::login($user);
         return redirect("login");
    }
}   
