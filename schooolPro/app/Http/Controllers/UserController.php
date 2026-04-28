<?php

namespace App\Http\Controllers;

use App\Models\Organisation;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(){
         
//          if(request()->ajax()){
//             $users = User::with('organisation')->get();
//             return DataTables::of($users)
//             ->addColumn('organisation', function ($user) {
//     return $user->organisation->name ?? 'N/A';
// })
//             ->make(true);
//          }
         $org = Organisation::all()->pluck('name','id');
        return view('user.create',compact('org'));
    }
    public function create(){
        $org = Organisation::all()->pluck('name','id');
        return view('user.create',compact('org'));
    }
    public function store(Request $request){
        //
        //dd($request->all());
        //add user to the database
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'organisation_id' => 'required|exists:organisations,id'
        ]);
        //store the value
        try{
        $user = new User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->gender = "male";
        $user->organisation_id = $request->organisation_id;
        //autogenerate username with length 6 characters
        $user->username = substr(str_shuffle("abcdefghijklmnopqrstuvwxyz0123456789"), 0,6);
        $user->save();
        }catch(\Exception $e){
            dd($e->getMessage());
            return back()->withErrors(['error' => 'An error occurred while processing your request']);
        }
    }
}
