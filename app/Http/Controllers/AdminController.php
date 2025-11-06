<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\product;

class AdminController extends Controller

{
  
  public function addCategory()
  {
    return view('admin.add-category');
  }

  // Post Add Category
  public function postAddCategory(Request $request)
  {
    $category = new Category();
    $category->category = $request->category;
    $category->save();
    return redirect()->back()->with('category_message', 'Category Added Successfully');
  }

  // Display Category
  public function displayCategory()
  {
    $categories = Category::all();
    return view('admin.add-category', compact('categories'));
  }

  // Delete Category
  public function deleteCategory($id)
  {
    $category = Category::findOrFail($id);
    $category->delete();
    return redirect()->back()->with('category_deleted', 'Category Deleted Successfully');
  }

  // Edit Category
  public function editCategory(Request $request, $id)
  {
    $category = Category::findOrFail($id);
    return view('admin.updatecategory', compact('category'));
  }

  public function postUpdateCategory(Request $request, $id)
  {
    $category = Category::findOrFail($id);
    $category->category = $request->category;
    $category->save();
    return redirect()->route('admin.add-category')->with('category_updated_message', 'Category Updated Successfully');
  }

  // Add Product
  public function index()
{
    $products = Product::with('category')->get();
    return view('admin.view-product', compact('products'));
}


  public function addProduct()
  {
    $categories = Category::all();
    return view('admin.addproduct', compact('categories'));
  }
  public function postAddProduct(Request $request)
  {
    $product = new product();
    $product->product_title = $request->product_title;
    $product->product_description = $request->product_description;
    $product->product_price = $request->product_price;
    $product->product_quantity = $request->product_quantity;
    $image = $request->product_image;
    if ($image) {
      $imagename = time() . '.' . $image->getClientOriginalExtension();
      $product->product_image = $imagename;
    }
    $product->product_category = $request->product_category;
    if ($image) {
      $imagename = time() . '.' . $image->getClientOriginalExtension();
      $image->move(public_path('/uploads/products'), $imagename);
      $product->product_image = $imagename;
    }
        $product->save();
    return redirect()->back()->with('product_message', "Product Added Successfully");
  }

  public function viewProduct()
  {
    // eager-load category relation so blade can show the category name
    $products = product::with('category')->get();
    return view('admin.viewproduct', compact('products'));
  }
}
