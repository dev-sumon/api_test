<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Psy\TabCompletion\Matcher\FunctionsMatcher;

class UserController extends Controller
{
    public function index(){
        $users = User::latest()->get();

        return response()->json($users);
    }

    public function auth(){
        $user = auth()->user();

        return response()->json([
            'name' => $user->name,
            'email' => $user->email
            ]);
    }
}
