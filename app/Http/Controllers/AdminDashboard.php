<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminDashboard extends Controller
{
    public function dashboard(){
         return view('admin_view/dashboard/home');
    }

}
