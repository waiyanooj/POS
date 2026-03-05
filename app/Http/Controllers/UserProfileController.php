<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function profile(){
        return view('user_view/Profile/profile');
    }

    public function edit(){
        return view('user_view/profile/edit');
    }

    public function update(Request $request, $id){
        $request['id'] = $id;
        $request->validate([
            'name' => 'required|min:2|max:30',
            'email' => 'required|email',
            'phone' => 'required|numeric',
            'address' => 'required'
        ]);

        $userData = $this->getUserData($request);

        $profileImg = User::find($id);
        $dbImg = $profileImg['profile'];

        if($request->hasFile('img')){

            // Delete Old Img
            if(Auth::user()->profile != null){
                $oldImgName = Auth::user()->profile;

                if(file_exists(public_path('user_profileImg' . $oldImgName)) && $dbImg != null){
                    unlink(public_path('user_profileImg'. $oldImgName));
                }
            }

            // Add New Image
            $profileImg = uniqid() . '__Watch_Premium__'. $request->file('img')->getClientOriginalName();
            $request->img->move(public_path('user_profileImg'), $profileImg);

            $userData['profile'] = $profileImg;
        }

        User::where('id', $id)->update($userData);
        return back()->with(['success' => 'Update Successfully.']);
    }

    public function changePassword(){
        return view('user_view/profile/changePass');
    }

    public function passwordUpdate(Request $request){
        $request->validate([
            'oldPass' => 'required',
            'newPass' => 'required|min:5|max:20',
            'confirmPass' => 'required|same:newPass'
        ]);

        $dbPass = auth()->user()->password;
        $oldPassCheck = Hash::check($request->oldPass, $dbPass);

        if($oldPassCheck){
            User::find(auth()->user()->id)->update(['password'=> Hash::make($request->newPass)]);

            return back()->with(['success' => 'Password Change Successfully']);
        }

        return back()->with(['fail' => 'Password Change Failed. Try Again!']);
    }

    


    private function getUserData($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address
        ];
    }
}
