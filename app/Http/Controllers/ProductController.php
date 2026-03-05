<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Product List Page UI
    public function list($stockList)
    {

        $product_data = Product::select('products.id', 'products.name', 'products.image', 'products.price', 'products.stock', 'categories.name as category_name')
                        ->leftJoin('categories', 'products.category_id', '=', 'categories.id');

        if(request('searchKey')){
            $key = request('searchKey');
            $product_data->where(function($query) use($key){
                $query->where('products.name','like', '%' . $key . '%')->orWhere('categories.name','like', '%'.$key.'%');
            });
        }
        
        // This is for view(admin_view/product/LowStockList)
        if($stockList == 'lowAmount'){
            $product_data = $product_data->where( 'stock','<=', 5);
        }
        
        $product_data = $product_data->orderBy('products.created_at','desc')->get();


        foreach($product_data as $item){
            if(!file_exists(public_path('productImg/' . $item->image))){
                Product::where('id', $item->id)->update(['image' => null]);
                $item->image = null;
            }
        }

        $product = count($product_data);
        // Logic to retrieve and return the product list
        return view($stockList == 'allProduct' ? 'admin_view/product/list' : 'admin_view/product/LowStockList',  compact( 'product_data', 'stockList', 'product')); // Example view
    }

    // Product Create Page UI
    public function add()
    {
        $category_data = Category::select('id', 'name')->orderby('name', 'desc')->get();
        // Logic to show the add product form
        return view('admin_view/product/create', compact('category_data')); // Example view
    }


    // Product Create Process
    public function create(Request $request)
    {
        $this->validateProduct($request, 'create');
        // Logic to create a new product in the database
        $data = $this->getProductData($request);

        // Image Upload process
        $imgName = uniqid(). '_WatchPremium_' . $request->file('img')->getClientOriginalName();
        $request->img->move(public_path('productImg/'), $imgName);       // image upload to folder in public_path (publicFolder)

        $data['image'] = $imgName;  // for image field in DB

        Product::create($data);
        return back()->with(['success' => 'Product successfully created']);

    }

    // Delete Product process
    public function delete($stockList, $id){
        // Delete product by image in db & folder
        $imageName = Product::find($id);
        $imageName = $imageName['image'];

        if(file_exists(public_path('productImg/' . $imageName))){
            unlink(public_path('productImg/' . $imageName));
        }

        // Delete product data in DB
        Product::destroy($id);
        return to_route('admin#productList', ['stockList' => $stockList]);
    }

    // Edit Product Page UI
    public function edit($id){
        $category_data = Category::select('id', 'name')->orderby('name', 'desc')->get();    
        $product = Product::find($id);
        return view('admin_view/product/update', compact('product', 'category_data'));
    }


    // Update Product Process
    public function update(Request $request , $id){
        $request['id'] = $id;
        $this->validateProduct($request , 'update');

        $updateData = $this->getProductData($request);      // Normal Data update

        // This is for Image Update. if haven't image in folder.
        $productImg = Product::find($id);
        $productDbImg = $productImg['image'];
        
        // Image Update
        if($request->hasFile('img')){
            // Old Image destroy -> New Image Upload -> New ImageName update in Db

            $oldImageName = $request['oldImage'];   // Old Image Name

            // Old Image Delete Process
            if(file_exists(public_path('productImg/'. $oldImageName)) && $productDbImg != null){     
                unlink(public_path('productImg/'. $oldImageName));
            }
            
            // New Image Upload Process
            $newImg = uniqid(). '_WatchPremium_' . $request->file('img')->getClientOriginalName();// New Image Upload in folder

            $request->img->move(public_path('productImg/'), $newImg);// New Image Move to folder

            // New Image Name for update in Db
            $updateData['image'] = $newImg;
        }

        Product::where('id', $id)->update($updateData); 
        return back()->with(['success' => 'Product successfully updated']);
        
    }

    // Product Detail Page UI
    public function detail( $id){
        $product_detail = Product::select('products.*', 'categories.name as category_name')
                        ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                        ->where('products.id', $id)
                        ->get();
        
        foreach($product_detail as $item){
            if(!file_exists(public_path('productImg/' . $item->image))){
                Product::where('id', $item->id)->update(['image' => null]);
                $item->image = null;
            }
        }

        return view('admin_view/product/detail', compact('product_detail'));
    }

   


    // Get product Data 
    private function getProductData($request)
    {
        return [
            'name' => $request->model_name,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->categories_id,
            'stock' => $request->stock,
        ];
    }

    // Validation for Product Creation
    private function validateProduct($request, $action)
    {
        $request->validate([
            'model_name' => 'required|min:3|max:30|',
            'categories_id' => 'required',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|numeric|min:0',
            'description' => 'required|min:10|max:500',
        ]);

        // if action is create 'required|image|mimes:jpeg,png,jpg,gif,svg'
        // if action is update 'image|mimes:jpeg,png,jpg,gif,svg'   ( Not required )
        $request['img'] = $action == 'create' ? 'required|image|mimes:jpeg,png,jpg,gif,svg,webp' : 'image|mimes:jpeg,png,jpg,gif,svg,webp';   
        
    }
}
