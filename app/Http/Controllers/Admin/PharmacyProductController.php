<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use App\Models\Pharmacy;
use App\Models\SubCategory;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use App\Models\PharmacyProduct;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PharmacyProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {   

        $user = Auth::guard('web')->user();
        if ($user) {
            $pharmacy = Pharmacy::find($id);
            $data = $pharmacy->products()
                ->whereHas('productDetails', function ($query) use ($user) {
                    $query->where('country_id', $user->country_id);
                })
                ->where('status', '0')
                ->with('subcategory.category', 'photos', 'productDetails.countries')
                ->orderBy('pivot_id', 'DESC')
                ->get();
        } else {
            $pharmacy = Pharmacy::find($id);
            $data = $pharmacy->products()
                ->where('status', '0')
                ->with('subcategory.category', 'photos', 'productDetails.countries')
                ->orderBy('pivot_id', 'DESC')
                ->get();
        }

        return view('admin.pharmacy.product.index', compact('data', 'pharmacy', 'user'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {

        $user = Auth::user();
        if ($user && auth()->guard('web')->check()) {
            $data['pharmacy_id'] = $id;
            $data['categories'] = Category::whereHas('subcategory.product.productDetails', function ($query) use ($user) {
                $query->where('country_id', $user->country_id);
            })->with(['subcategory.product.productDetails' => function ($query) use ($user) {
                $query->where('country_id', $user->country_id);
            }])->get();
        } else {
            $data['pharmacy_id'] = $id;
            $data['product'] = Product::all();
            $data['category'] = Category::all();
        }
        return view('admin.pharmacy.product.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required',
            'stock' => 'required|numeric|min:1', // Ensure stock is numeric and minimum 1
            'category_id' => 'required',
            'subcategory_id' => 'required',
        ], [
            'category_id.required' => 'The category field is required.',
            'subcategory_id.required' => 'The subcategory field is required.',
            'product_id.required' => 'The product field is required.',
            'stock.numeric' => 'The stock must be a number.',
            'stock.min' => 'The stock must be at least :min.',
        ]);

        $user = Auth::user();
        $pharmacy = Pharmacy::find($id);
        $product = Product::find($request->product_id);

        if (!$user || !auth()->guard('web')->check()) {
            // Handle unauthenticated user (Redirect to login or other appropriate action)
            return redirect()->route('login');
        }

        $productAvailable = false;
        $remainingStock = 0;

        foreach ($product->productDetails as $productDetail) {
            if ($productDetail->country_id == $user->country_id) {
                $productAvailable = true;
                $remainingStock = $productDetail->stock - PharmacyProduct::where('product_id', $product->id)->sum('stock');
                break;
            }
        }
        if (!$productAvailable) {
            return back()->withInput()->withErrors(['product_id' => 'The selected product is not available in your country.']);
        }
        // Check if requested stock addition exceeds remaining stock
        if ($request->stock > $remainingStock) {
            return back()->withInput()->withErrors(['stock' => 'Cannot add stock. Available remaining stock is ' . $remainingStock . '.']);
        }
        $pharmacyProduct = PharmacyProduct::where('pharmacy_id', $pharmacy->id)
            ->where('product_id', $product->id)
            ->first();
        if ($pharmacyProduct) {
            $pharmacyProduct->stock += $request->stock;
            $pharmacyProduct->save();
        } else {
            $data = PharmacyProduct::create([
                'stock' => $request->stock,
                'pharmacy_id' => $pharmacy->id,
                'product_id' => $product->id,
            ]);
        }
        // Update remaining stock in product detail
        $productDetail->remainingStock = $remainingStock - $request->stock;
        $productDetail->save();
        if( $productDetail){
            return redirect()->route('pharmacyProduct.index', $pharmacy->id)
            ->with(['status' => true, 'message' => 'Stock Added Successfully']);
        }else{
            return redirect()->back()
            ->with(['status' => false, 'message' => 'Stock Added UnSuccessfully']);
        }

    }



    // public function store(Request $request, $id)
    // {
    //     $request->validate(
    //         [
    //             'product_id' => 'required',
    //             'stock' => 'required',
    //             'category_id' => 'required',
    //             'subcategory_id' => 'required',

    //         ],
    //         [
    //             'category_id.required' => 'The category field is required.',
    //             'subcategory_id.required' => 'The sub category field is required.',
    //             'product_id.required' => 'The product field is required.',

    //         ]
    //     );

    //     $pharmacy = Pharmacy::find($id);
    //     $product = Product::find($request->product_id);
    //     $pharmacyProduct = PharmacyProduct::where('pharmacy_id', $pharmacy->id)->where('product_id', $product->id)->first();
    //     if ($pharmacyProduct) {
    //         // If the product already exists for the pharmacy, update the stock
    //         $pharmacyProduct->stock += $request->stock;
    //         $pharmacyProduct->save();
    //     } else {
    //         $data = PharmacyProduct::create([
    //             'stock' => $request->stock,
    //             'pharmacy_id' => $pharmacy->id,
    //             'product_id' => $product->id,
    //         ]);
    //     }
    //     return redirect()->route('pharmacyProduct.index', $pharmacy->id)
    //         ->with(['status' => true, 'message' => 'Created Successfully']);
    // }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = PharmacyProduct::with('product.subcategory.category')->find($id);
        // return $data;
        $product = Product::where('subcategory_id', $data->product->subcategory_id)->where('category_id', $data->product->category_id)->get();
        //  return $data;
        $subcategory = SubCategory::where('category_id', $data->product->subcategory->category_id)->get();
        $category = Category::all();
        return view('admin.pharmacy.product.edit', compact('data', 'category', 'product', 'subcategory'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required',
            'stock' => 'required|numeric|min:1', // Ensure stock is numeric and minimum 1
            // You may add more validation rules if needed
        ], [
            'category_id.required' => 'The category field is required.',
            'stock.numeric' => 'The stock must be a number.',
            'stock.min' => 'The stock must be at least :min.',
        ]);
        $user = Auth::user();
        if ($user && auth()->guard('web')->check()) {
            $pharmacyProduct = PharmacyProduct::find($id);
            if (!$pharmacyProduct) {
                return redirect()->back()->with(['status' => false, 'message' => 'Pharmacy Product not found']);
            }

            $product = $pharmacyProduct->product;
            foreach ($product->productDetails as $productDetail) {
                if ($productDetail->country_id == $user->country_id) {
                    $stocks = $productDetail->stock;
                }
            }
            $remainingStock = $stocks - PharmacyProduct::where('product_id', $product->id)->sum('stock');
            $requestedStock = (int)$request->stock;
            if ($requestedStock > $remainingStock + $pharmacyProduct->stock) {
                return back()->withInput()->withErrors(['stock' => 'Cannot update stock. Available remaining stock is ' . $remainingStock . '.']);
            }
            $pharmacyProduct->stock = $requestedStock;
            $pharmacyProduct->save();

            foreach ($product->productDetails as $productDetail) {
                if ($productDetail->country_id == $user->country_id) {
                    $productDetail->remainingStock = $stocks - $requestedStock;
                    $productDetail->save();
                    break;
                }
            }

            return redirect()->route('pharmacyProduct.index', $pharmacyProduct->pharmacy_id)
                ->with(['status' => true, 'message' => 'Stock Updated Successfully']);
        } else {
            return redirect()->back()
                ->with(['status' => false, 'message' => 'Stock Updated UnSuccessfully']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        PharmacyProduct::destroy($id);
        return redirect()->back()->with(['status' => true, 'message' => 'Deleted Successfully']);
    }

    public function getSubCategory(Request $request)
    {
        $data['SubCategory'] =  SubCategory::where('category_id', $request->category_id)
            ->whereHas('product.productDetails', function ($query) {
                $query->where('country_id', auth()->user()->country_id);
            })
            ->get();
        // dd($data['product']);
        return response()->json($data);
    }

    public function getProduct(Request $request)
    {
        $data['product'] = Product::where("subcategory_id", $request->subcategory_id)->where('status', '0')->get();
        // dd($data['product']);
        return response()->json($data);
    }

    public function productPhoto_index($id, $product_id)
    {
        $data = ProductPhoto::where('product_id', $product_id)->latest()->get();
        return view('admin.pharmacy.product.photo.index', compact('data'));
    }
}
