<?php
namespace App\Http\Controllers;

use App\Models\ActionLog;
use App\Models\Cart;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Product;
use App\Models\Rating;
use function Laravel\Prompts\select;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{

    // Home UI
    public function home()
    {
        $user_acc = Product::select('products.id', 'products.name', 'products.price', 'products.image', 'products.stock', 'categories.name as category_name')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')->orderBy('products.created_at', 'desc')->limit(3)->get();

        $user_email = Session::get('contactBox');
        return view('user_view/dashboard/home', compact('user_acc', 'user_email'))->with(['successCart' => 'Add to Cart Successfully.']);
    }

    // Products List Page Ui & Search Process
    public function list()
    {
        $product_list_user = Product::select('products.id', 'products.name', 'products.price', 'products.image', 'products.stock', 'categories.name as category_name')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id');

        // Product Name Search Processes
        if (request('searchKey')) {
            $key = request('searchKey');
            $product_list_user->where(function ($query) use ($key) {
                $query->where('products.name', 'like', '%' . $key . '%')->orWhere('categories.name', 'like', '%' . $key . '%');
            });
        }

        // Minimum & Maximum Price Search Filter
        $product_list_user = $product_list_user->when(request('minPrice') || request('maxPrice'), function ($query) {
            $minPrice = request('minPrice');
            $maxPrice = request('maxPrice');

            if ($minPrice) {
                $query->where('products.price', '>=', $minPrice);
            }

            if ($maxPrice) {
                $query->where('products.price', '<=', $maxPrice);
            }

        });

        $product_list_user = $product_list_user->orderBy('products.created_at', 'desc')->get();
        return view('user_view/dashboard/list', compact('product_list_user'));
    }

    // Product Detail Page
    public function detail($id)
    {
        $product_detail = Product::select('products.id', 'products.name', 'products.price', 'products.image', 'products.stock', 'products.description', 'categories.name as category_name')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')->orderBy('products.created_at', 'desc');

        $product_detail = $product_detail->where('products.id', $id)->first();

        // comment
        $commentUser = Comment::select('comments.id', 'comments.user_id', 'comments.product_id', 'comments.comment', 'comments.created_at', 'users.id', 'users.name', 'users.profile', 'users.provider')->leftJoin('users', 'comments.user_id', '=', 'users.id')->where('product_id', $id)->orderBy('created_at', 'desc')->get();

        // Rating
        $rating = Rating::where('user_id', auth()->user()->id)->where('product_id', $id)->value('count');

        $avgRating = ceil(Rating::where('product_id', $id)->avg('count'));

        // Action Log
        $action = ActionLog::where('product_id', $id)->get();
        $viewer = count($action);

        return view('user_view/dashboard/detail', compact('product_detail', 'commentUser', 'rating', 'avgRating', 'viewer'));
    }

    // Comment Create
    public function comment(Request $request)
    {
        $request->validate([
            'comment' => 'required',
        ]);
        Comment::create([
            'user_id'    => $request->userId,
            'product_id' => $request->productId,
            'comment'    => $request->comment,
        ]);

        return back();
    }

    // Comment Delete
    public function delete($id)
    {

        Comment::destroy($id);
        return back();
    }

    // Rating
    public function rating(Request $request)
    {
        Rating::updateOrCreate([
            'user_id'    => $request->userId,
            'product_id' => $request->productId,
        ], [
            'count' => $request->rating,
        ]);

        return back()->with(['ratingSuccess' => 'Rating Success.']);
    }

    // Cart
    public function addCart(Request $request)
    {

        Cart::create([
            'user_id'    => $request->userId,
            'product_id' => $request->productId,
            'quantity'   => $request->qty,
        ]);

        return back()->with(['successCart' => 'Add to Cart Successfully.']);
    }

    // contact
    public function userContact(Request $request)
    {
        Contact::create([
            'user_id'    => $request->user_id,
            'user_name'  => $request->user_name,
            'user_email' => $request->user_email,
            'title'      => $request->title,
            'message'    => $request->message,
        ]);

        return back()->with(['contactSuccess' => 'Your message has been sent successfully.']);
    }
}
