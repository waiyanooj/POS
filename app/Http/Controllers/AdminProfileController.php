<?php

namespace App\Http\Controllers;

use App\Models\User;
use finfo;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminProfileController extends Controller
{

    // Profile Page UI
    public function detail(){
        return view('admin_view/profile/profile');
    }

    // Profile Edit UI
    public function edit(){
        return view('admin_view/profile/edit');
    }


    // Profile Edit Process
    public function update(Request $request, $id){
        $request['id'] = $id;
        $request->validate([
            'name' => 'required|min:2|max:30',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'address' => 'required'
        ]);

        $admin_data = $this->getAdmindata($request);

        $profile_img = User::find($id);
        $profile_db_img = $profile_img['profile'];

        if($request->hasFile('img')){

            // if you is old admin 
            if(auth()->user()->profile != null){
                $oldImgName = auth()->user()->profile;

                if(file_exists(public_path('profile_img/' . $oldImgName)) && $profile_db_img != null){
                    unlink(public_path('profile_img/'.$oldImgName));
                }

            }

            // Img Upload Process
            $profile_img = uniqid() . '__Watch_Premium__' . $request->file('img')->getClientOriginalName();
            $request->img->move(public_path('profile_img/'), $profile_img);

            $admin_data['profile'] = $profile_img;
        }


        // Data Add Process
        User::where('id', $id)->update($admin_data);

        return back()->with(['success' => 'Update Successfully.']);
    }


    // Password Chang Page UI
    public function changePasswordPage(){
        return view('admin_view/profile/changePass');
    }


    // Change Password Process
    public function changePassword(Request $request){
        $request->validate([
            'oldPass' => 'required',
            'newPass' => 'required|min:5|max:20',
            'confirmPass' => 'required|same:newPass'
        ]);


        $dbAccPass = auth()->user()->password;      // How to get password from database.
        $oldPassCheck = Hash::check($request->oldPass, $dbAccPass);     // Hash::check(PlainText , HashPass)  password check from user request to password column in database

        if($oldPassCheck){      // User old password in request == password in database
            User::find(auth()->user()->id)->update(['password' => Hash::make($request->newPass)]);


            // If user change password is success. || Logout Process
            Auth::logout();
            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return to_route('login');
        }

        return back()->with(['fail' => 'Password Change Failed. Try Again!']);
    }


    // Add New Admin
    public function add(){
        return view('admin_view/profile/addAdmin');
    }

    // Admin Create Process
    public function createAdmin(Request $request){
        $request->validate([
            'name' => 'required|min:2|max:30',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3|max:20',
            'confirmPassword' => 'required|same:password'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'provider' => 'simple'
        ]);

        return back()->with(['success' => 'Admin Create Success']);
    }

    public function accountList($accountType){
        $accounts = User::select('id','name','email','phone','address','role','created_at','provider');
        
        // Account Type 
        if($accountType == 'admin'){
            $accounts= $accounts->whereIn('role',['SuperAdmin', 'admin']);
        }elseif($accountType == 'user'){
            $accounts= $accounts->whereIn( 'role',['user']);
        }

        // Search Query
        if(request('searchKey')){
            $key = request('searchKey');
            $accounts->where(function($query) use($key){
                $query->where('name','like', '%'.$key.'%');
            });
        }

        $accounts = $accounts->get();

        $account_count = count($accounts);

        return view($accountType == 'admin' ? 'admin_view/profile/adminList' : 'admin_view/profile/userList',compact('accounts', 'accountType', 'account_count'));
    }

    public function delete($accountType, $id){
        User::destroy($id);
        return to_route('admin#accountList',['accountType'=>$accountType]);
    }

    private function getAdmindata($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address
        ];
    }
}

