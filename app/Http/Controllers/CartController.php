<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function list()
    {
       $cartItem = Cart::select('carts.id','carts.user_id', 'carts.product_id', 'carts.quantity', 'products.name', 'products.price', 'products.image')
                    ->leftJoin('products', 'carts.product_id', '=', 'products.id')->where('carts.user_id', auth()->user()->id)->orderBy('carts.created_at', 'desc')->get();

        
        return view('user_view/cart/list', compact('cartItem'));
    }


    public function deleteCart(Request $request){
        Cart::where('id', $request->cartId)->delete();
        return response()->json([
            'status' => 200,
            'message' => 'Cart Item Deleted Successfully.'
            ]);
    }

    public function orderList()
    {
        $orderItem = Order::select('orders.id','orders.user_id', 'orders.product_id', 'orders.count', 'orders.order_code', 'orders.status', 'orders.created_at' , 'products.name', 'products.price', 'products.image')
                    ->leftJoin('products', 'orders.product_id', '=', 'products.id')->where('orders.user_id', auth()->user()->id)->orderBy('orders.created_at', 'desc')->get();
        return view('user_view/cart/orderList', compact('orderItem'));
    }

    public function deleteOrder($id){
        Order::destroy($id);
        return back();
    }
}
