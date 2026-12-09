<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(){
        $users=User::all();
        return view("users",["users"=>$users]);
    }

    public function setRole(Request $request,$id){
        if (! Gate::allows ('set-role')){
            abort(403);
        }
        $user = User::find($id);
        $user->role=$request->role;
        $user->update();
        return redirect("/users");
    }
}
