<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('templete.fashion', [
            'categories'       => Category::all(),
            'selectedCategory' => null,
        ]);
    }

    public function show(Category $category)
    {
        return view('templete.fashion', [
            'categories'       => Category::all(),
            'selectedCategory' => $category,
        ]);
    }
    public function crud(){

        //------------- create data----------*
        Category::create(['name' => 'business']);

        //------------- update data----------*
         //return null
        // $category = Category::find(5);

        // error 404
        // $category = Category::findOrFail(4);
        // $category->name = 'sports';
        // $category->save();

        //------------- delete data----------*
        // $category = Category::findOrFail(4);
        // $category->delete();

        //read data
        // $category = Category::all();
        $category = Category::get();
        dd($category);



    }

}
