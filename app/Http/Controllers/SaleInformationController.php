<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class SaleInformationController extends Controller
{
    public function saleInfo(){

        $order = Order::where('orders.status', 'accept')->get();

        $order_total = 0;
        foreach($order as $item){
            $order_total += $item->total_amt;
        }

        $user = User::where('users.role', 'user')->get();
        $admin = User::whereIn('users.role', ['admin', 'SuperAdmin'])->get();
        $user_count = count($user);
        $admin_count = count($admin);

        $pending = Order::where('status', 'pending')->count();
        $accept = Order::where('status', 'accept')->count();
        $reject = Order::where('status', 'reject')->count();
        $all_Orders = Order::count('status');
        $contact = Contact::count();
        return view('admin_view/sale/information', compact('order_total', 'user_count','admin_count', 'pending','accept','reject','all_Orders', 'contact'));
    }
}
