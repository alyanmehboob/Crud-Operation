<?php

namespace App\Http\Controllers;

use App\Models\signup;
use App\Models\userform;
use Illuminate\Container\Attributes\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Symfony\Contracts\Service\Attribute\Required;

class authentication extends Controller
{
     public function signup(Request $request)
     {
          $request->validate([
               'name' => 'Required',
               'email' => 'Required',
               'password' => 'Required'
          ]);

          $signup = new signup();
          if ($signup) {
               $signup->name = $request->name;
               $signup->email = $request->email;
               $signup->password = Hash::make($request->password);
               $signup->remember_me = 0;
               $signup->save();
               return view('userForm');
               // echo "you signup success";
          } else {
               return view('signup');
          }
     }

     public function showSignupForm()
     {
          return view('signup');
     }

     public function login(Request $request)
     {
          $request->validate([
               'email' => 'Required',
               'password' => 'Required'
          ]);
          $user = signup::where('email', $request->email)->first();

          if ($user && Hash::check($request->password, $user->password)) {
               // Session set kar sakte ho
               session(['user_id' => $user->id, 'user_name' => $user->name]);
               return redirect('/userForm');
          } else {
               // echo "incorrect email or password ! Please signup";
               return Redirect()->back()->withErrors(['login' => 'Email or password Incorrect']);
          }
     }

     public function showLoginForm()
     {
          return view('login');
     }
     public function viewFormData(Request $request)
     {
          $search = $request->name;

          $userform = userform::latest('id')
               ->select('id', 'name', 'subject', 'address', 'profile')
               ->when($search, function ($query, $search) {
                    return $query->where('name', 'like', "%$search%");
               })
               ->paginate(5);

          return view('viewFormData', compact('userform', 'userform'));
     }


     public function viewUserForm()
     {
          return view('userForm');
     }


     public function userForm(Request $request)
     {
          $request->validate([
               'name' => 'required',
               'subject' => 'required',
               'address' => 'required',
               'profile' => 'required|image|mimes:jpg,png,jpeg|max:2048'
          ]);

          // 🔹 File upload
          if ($request->hasFile('profile')) {
               $file = $request->file('profile');
               // unique name banane ke liye
               $filename = time() . '.' . $file->getClientOriginalExtension();
               // folder me move karo (public/uploads)
               $file->move(public_path('uploads'), $filename);
          }

          // 🔹 Data save
          $userform = new Userform();
          $userform->name = $request->name;
          $userform->subject = $request->subject;
          $userform->address = $request->address;
          $userform->profile = $filename; // sirf filename save karo
          $userform->save();

          return redirect()->back()->with('success', 'Form data submit successfully');
     }


     public function logout()
     {
          session()->flush();
          return view('login');
     }



     public function edit($id)
     {

          $userform = userform::find($id);
          // print_r($userform);
          return view('/userForm', compact('userform'));
     }

     public function delete($id)
     {
          // userform::find($id)->delete();
          // return redirect()->back();


          $data = userform::find($id);

          if ($data) {
               $data->delete();
               return redirect()->back();
          } else {
               return "Record not found";
          }
     }

     // public function update( )
     // {




     //      return view('viewFormData');
     // }
}
