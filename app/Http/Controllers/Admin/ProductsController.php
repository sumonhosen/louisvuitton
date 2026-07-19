<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use App\Models\Product;
use App\Models\ProductPrice;

class ProductsController extends Controller
{
    public function index(){
        $products = Product::orderBy('id','desc')->paginate(20);
        return view('admin.products.index',compact('products'));
    }
    public function create(){
        return view('admin.products.create');
    }
    public function edit($id){
        $product = Product::find($id);
        return view('admin.products.edit',compact('product'));
    }
    
    public function productPriceSearch(Request $request){
        
        $product = Product::whereBetween('price', [$request->minPrice, $request->maxPrice])->get();
        
        if ($product->isEmpty()) {
            return response()->json(['status'=>'error','message'=> 'Searching Product is not found!']);
        }
        return response()->json(['status'=>'success','data'=> $product]);

    }
    
     public function productPriceAdd(Request $request){
         
        $request->validate([
            'giftType' => 'required',
            'noOfTargetOrder' => 'required',
            'product_id'=>'required'

        ]);


        $productPrice = new ProductPrice;
        $productPrice->product_id = $request->product_id;
        $productPrice->member_id = $request->member_id;
        $productPrice->giftType = $request->giftType;
        $productPrice->noOfTargetOrder = $request->noOfTargetOrder;
        $productPrice->save();

        return response()->json(['status'=>'success','message'=>'Product Price added success']);
      
    }
    
    public function searchProduct(Request $request)
    {
        $product_id = $request->product_id;
        $name = $request->title;
    
        $product = Product::where('product_id', 'LIKE', '%' . $product_id . '%')
                          ->where('name', 'LIKE', '%' . $name . '%')
                          ->first();
                          
        if(!$product){
            return response()->json(['status'=>'error','message'=> 'Searching Product is not found!']);
        }
    
        return response()->json(['status'=>'sucess','data'=> $product,'image_url'=>asset($product->image)]);
    }
    
    public function deleteProduct($id){

        $product = Product::find($id);

        if ($product->image && file_exists(public_path($product->image))) {
            try {
                unlink(public_path($product->image));
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to delete old image: ' . $e->getMessage());
            }
        }
        if($product) {
            $product->delete();
            return redirect()->route('admin.product-show')->with('success', 'Product has been deleted');
        } else{
            return back();
        } 
    }

    
    public function  updateProduct(Request $request,$id){

        $product = Product::find($id);
        $product->category = $request->category;
        $product->price = $request->price;
        $product->name = $request->title;
        $product->comission = $request->comission;
        $product->departure = $request->departure;
        $product->arrival = $request->arrival;
        $product->noPerson = $request->noPerson;
        $product->description = $request->description;
        
        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path($product->image))) {
                try {
                    unlink(public_path($product->image));
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Failed to delete old image: ' . $e->getMessage());
                }
            }
            try {
                $image = $request->file('image');
                $name = Str::random(5) . '.' . $image->getClientOriginalExtension(); 
                $filePath = 'assets/product/' . $name;
                $this->uploadImage($image, $filePath);
                $product->image = '/' . $filePath; 
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Error uploading the image: ' . $e->getMessage());
            }
        }
        $product->save();
        return redirect()->route('admin.product-show')->with('success', 'Product Updated successfully');
    }

    public function  addProduct(Request $request){
       
        $request->validate([
         
            'title' => 'required',
            'price' => 'required|numeric|unique:products,price',
            'image' => 'required|image',
             'description' => 'required',
 
        ]);
        
        $product = new Product;
        $product->product_id = mt_rand(100000000, 999999999);
        $product->category = $request->category;
        $product->name = $request->title;
        $product->price = $request->price;
        $product->comission = $request->comission;
        $product->departure = $request->departure;
        $product->arrival = $request->arrival;
        $product->noPerson = $request->noPerson;
        $product->description = $request->description;

        if ($request->hasFile('image')) {
            // try {
                $image = $request->file('image');
                $name = Str::random(5) . '.' . $image->getClientOriginalExtension(); 
                $filePath = 'assets/product/' . $name;
                $this->uploadImage($image, $filePath);
                $product->image = '/' . $filePath; 
            // } catch (\Exception $e) {
            //     return redirect()->back()->with('error', 'Error uploading the image: ' . $e->getMessage());
            // }
        }
        $product->save();
        return redirect()->route('admin.product-show')->with('success', 'Product added successfully');
    }
    public function uploadImage(UploadedFile $file, $filePath)
    {
        $destinationPath = public_path($filePath);
        $file->move(dirname($destinationPath), basename($destinationPath));
        return $filePath;
    }
}
