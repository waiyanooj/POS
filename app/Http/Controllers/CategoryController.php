<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Category List
    public function list(Request $request){         // Only UI

        $categories = Category::when(request('search'), function($query){   // request('search') search == input name || $query for Builder connects other functions to work

            $query->where('name', 'like', '%' .request('search'). '%');     // % .request('search'). %      first % for first letter, last % for last letter && request('search') for every word containing search word 

        })->orderBy('created_at', 'desc')->get();   // Get all data from categories table

        $categories_count = $categories->count();
        return view('admin_view/category/list', compact('categories', 'categories_count'));
    }


    // Category Create
    public function create(Request $request){       // Create data in DB
      $this->validationcheck($request);

      Category::create([            // Category Model use to create data
          'name' => $request->category_name
      ]);

      return back()->with(['success'=>'Category successfully created']);
    }

    // Category Delete
    public function delete($id){       // Delete data in DB
       Category::destroy($id);     // Delete data by id
       return back();
    }

    // Category Edit
    public function edit($id){      // Edit data in DB
            $category = Category::find($id);    // Get specific data by id
            return view('admin_view/category/update', compact('category'));
    }

    public function update(Request $request, $id){
        $this->validationcheck($request);

        $request['id'] = $id;

        Category::find($id)->update([            // Update data by id
            'name' => $request->category_name
        ]);

        return to_route('admin#categoryList')->with(['success'=>'Category successfully updated']);
        
    }

    // Validation Check for Category
    private function validationcheck($request){
        $request->validate([
            'category_name' => 'required|min:1|max:30|unique:categories,name,' . $request->id    // unique in categories table, name column
        ]);
    }
}
