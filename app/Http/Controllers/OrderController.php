<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentHistory;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class OrderController extends Controller
{

    ////////////////////////// User Order & Payment
    // Payment Page UI
    public function paymentPage()
    {

        $sessionTemp = Session::get('cartTemp');

        $paymentMethod = Payment::select('id', 'acc_name', 'acc_number', 'acc_type')->get();

        $total_amount = 20;

        foreach ($sessionTemp as $item) {

            $product = Product::find($item['product_id']);

            if ($item['count'] > $product->stock) {
                return back()->with(['error' => 'There is not enough stock for this product - ' . $product->name]);
            }

            $total_amount += $item['total_amt'];
        }

        $order_Code = $sessionTemp[0]['order_code'];

        return view('user_view/cart/payment', compact('paymentMethod', 'sessionTemp', 'total_amount', 'order_Code'));

    }

    // Cart Temp to add to session
    public function cartTemp(Request $request)
    {
        Session::put('cartTemp', $request->all());
        return response()->json([
            'status' => 200,
        ]);
    }

    // Payment Process
    public function payment(Request $request)
    {
        $this->paymentValidationCheck($request); // check validation

        // get order from session and add to order table
        $order = Session::get('cartTemp');
        $total = 20;                // 20 is for delivery fee
        foreach ($order as $item) { // Create more data in order table if more than 1 product in cart
            Order::create($item);
            $total += $item['total_amt'];
        }

        $paymentHistory = [
            'user_id'        => auth()->user()->id,
            'phone'          => $request->phone_number,
            'address'        => $request->address,
            'payment_method' => $request->payment_Type,
            'order_code'     => $order[0]['order_code'],
            'total_amount'   => $total,

        ];

        if ($request->hasFile('payslipImage')) {
            $file_name = uniqid() . '_W_P_' . $request->file('payslipImage')->getClientOriginalName();
            $request->file('payslipImage')->move(public_path('payslip/'), $file_name);
            $paymentHistory['payslip_img'] = $file_name;
        }

        PaymentHistory::create($paymentHistory);
        Cart::where('user_id', auth()->user()->id)->delete(); // delete cart after order
        return back()->with(['success' => 'Order Success!']);
    }

    private function paymentValidationCheck($request)
    {
        $request->validate([
            'phone_number' => 'required',
            'address'      => 'required',
            'payment_Type' => 'required',
            'payslipImage' => 'required',
        ]);
    }

    /////////////////////////////////// Admin Order Processes
    // Order List
    public function orderList($orderStatus)
    {
        $admin_OrderList = Order::select('orders.*', 'users.name')->leftJoin('users', 'orders.user_id', '=', 'users.id')->groupBy('orders.order_code');


        if(request('searchKey')){
            $key = request('searchKey');
            $admin_OrderList->where(function($query) use($key){
                $query->where('orders.order_code','like', '%' . $key . '%')->orWhere('users.name','like', '%'.$key.'%');
            });
        }

        if($orderStatus == 'pending'){
            $admin_OrderList = $admin_OrderList->whereIn('status' , ['pending']);
           $view = 'admin_view/order/pending';
        }elseif($orderStatus == 'accept'){
            $admin_OrderList = $admin_OrderList->whereIn('status' , ['accept']);
           $view = 'admin_view/order/accept';
            
        }elseif($orderStatus == 'reject'){
            $admin_OrderList = $admin_OrderList->whereIn('status' , ['reject']);
            $view = 'admin_view/order/reject';
        }else{
            $view = 'admin_view/order/orderList';
        }
        
        $order_count = Order::where('status','accept')->get();
        $total = 0;
        foreach($order_count as $item){
            $total += $item->total_amt;
        }


        // $total_sale_deli = Order::select('orders.*','payment_histories.total_amount','payment_histories.order_code')->leftJoin('payment_histories','orders.order_code', '=','payment_histories.order_code')->where('orders.status','accept')->sum('payment_histories.total_amount') ?? 0;
       

        

        $admin_OrderList = $admin_OrderList->orderBy('orders.created_at', 'desc')->get();
        $admin_Order = count($admin_OrderList);

        return view( $view , compact('admin_OrderList', 'admin_Order', 'orderStatus','total'));
    }

    // Delete OrderList 
    public function deleteOrderList($id)
    {
        Order::destroy($id);
        return back();
    }

    // Order Detail
    public function orderDetail($order_code)
    {
        $user_data = Order::select('orders.*', 'users.name', 'users.phone', 'users.address')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->where('orders.order_code', $order_code)
            ->get();

        

        $payment_Order = PaymentHistory::select('payment_histories.*', 'payments.acc_type')
            ->leftJoin('payments', 'payment_histories.payment_method', '=', 'payments.id')
            ->where('payment_histories.order_code', $order_code)
            ->get();

            $total_amt = 0;

        foreach ($payment_Order as $item) {
            $total_amt += $item['total_amount'];
        }

        $order_List = Order::select('orders.user_id', 'orders.product_id', 'orders.count', 'orders.total_amt', 'orders.order_code', 'products.name', 'products.image', 'products.price', 'products.stock')
            ->leftJoin('products', 'orders.product_id', '=', 'products.id')
            ->where('orders.order_code', $order_code)
            ->get();

        return view('admin_view/order/orderDetail', compact('user_data', 'total_amt', 'payment_Order', 'order_List'));
    }


    // Order Reject
    public function orderReject(Request $request)
    {
        Order::where('order_code', $request['order_code'])->update([
            'status' => 'reject'
        ]);

        return response()->json([
            'status' => 'reject',
            'message' => 'Order reject'
        ]);

    }

    // Order Confirm State
    public function orderConfirm(Request $request){
        Order::where('order_code', $request['order_code'])->update([
            'status' => 'accept'
        ]);

        //reduce stock
        foreach($request['data'] as $item){
            Product::where('id' , $item['product_id'])->decrement('stock', $item['count']);
        }

        return response()->json([
            'status' => 'accept',
            'message' => 'Order Confirm'
        ]);

    }

    
}
