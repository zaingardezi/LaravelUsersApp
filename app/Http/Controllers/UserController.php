<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
    public function home()
    {
        $users=User::all();
        return view('users.home', compact('users'));
    }


     public function createvalidate(Request $request)
    {
       $request->validate([
      'name' => 'required|string',
      'email' => 'required|email|unique:users,email',
      'phone' => 'required|numeric|digits:10',
      'gender' => 'required|alpha'
     ]);
    }



   public function updatevalidate(Request $request, User $user)
    {
       $request->validate([
      'name' => 'required|string',
      'email' => 'required|email|unique:users,email,' . $user->id,
      'phone' => 'required|numeric|digits:10',
      'gender' => 'required|alpha'
     ]);
         
    }

    public function create()
    {
        return view('users.create');
    }

    public function add(Request $request)
    {
     $this->createvalidate($request);  
     User::create($request->all());
     return redirect()->route('users.home');
    }



    public function edit(User $user)
    {
     return view('users.edit',compact('user'));
    }
    

    public function update(Request $request, User $user)
    {
     $this->updatevalidate($request,$user);   
     $user->update($request->all());
     return redirect()->route('users.home');
    }



    public function delete(User $user)
    {
        $user->delete();
        return redirect()->route('users.home');
        
    }

    
    }

