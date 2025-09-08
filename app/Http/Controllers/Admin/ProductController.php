<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Admin;
use App\Models\Country;
use App\Models\Product;
use App\Models\Category;
use App\Models\StockOrder;
use App\Models\SubCategory;
use App\Mail\StockOrderMail;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Rules\AtLeastOneDate;
use App\Models\ProductDetails;
use Illuminate\Support\Carbon;
use App\Models\PharmacyProduct;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProductLowStockNotification;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        if ($user && auth()->guard('web')->check()) {
            $data = Product::with('subcategory', 'category', 'productDetails.countries')
                ->whereHas('productDetails', function ($query) use ($user) {
                    $query->where('country_id', $user->country_id);
                })
                ->latest()
                ->get();
        } else {
            $data = Product::with('subcategory', 'category', 'productDetails.countries')
                ->latest()
                ->get();
        }
        // foreach ($data as $product) {
        //     $sumStock = PharmacyProduct::where('product_id', $product->id)->sum('stock');
        //     $product->sumStock = $sumStock;
        //     $product->remainingStock = $product->stock - $sumStock;

        //     // Update the remainingStock in the database
        //     PharmacyProduct::where('id', $product->id)->update(['remainingStock' => $product->remainingStock]);

        //     if ($product->remainingStock <= 50 && $user) {
        //         Mail::to($user->email)->send(new ProductLowStockNotification($product));
        //     }
        // }


        return view('admin.product.index', compact('data', 'user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = Category::all();
        $countries = Country::all();
        return view('admin.product.create', compact('data', 'countries'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'product_name' => 'required',
    //         'category_id' => 'required|integer',
    //         'country_id' => 'required|integer',
    //         'subcategory_id' => 'required|integer',
    //         'price' => 'required',
    //         'stock' => 'required',
    //         'currency' => 'required'
    //     ]);
    //     $data = Product::create([
    //         'product_name' => $request->product_name,
    //         'country_id' => $request->country_id,
    //         'category_id' => $request->category_id,
    //         'subcategory_id' => $request->subcategory_id,
    //         'price' => $request->price,
    //         'currency' => $request->currency,
    //         'stock' => $request->stock,
    //         'description' => $request->description,
    //     ]);
    //     return redirect()->route('product.index')->with(['status' => true, 'message' => 'Product Created Successfully']);
    // }
    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'product_name' => 'required',
            'category_id' => 'required|integer',
            'country_id.*' => 'required|integer', // Validate each country_id
            'price.*' => 'required', // Validate each price
            'currency.*' => 'required', // Validate each currency

            'description' => 'required', // Description is optional
        ]);
        $product = new Product();
        $product->product_name = $request->product_name;
        $product->category_id = $request->category_id;
        $product->subcategory_id = $request->subcategory_id;
        $product->description = $request->description;
        $product->save();
        foreach ($request->country_id as $key => $country_id) {
            $productDetail = new ProductDetails();
            $productDetail->product_id = $product->id;
            $productDetail->country_id = $country_id;
            $productDetail->price = $request->price[$key];
            $productDetail->currency = $request->currency[$key];
            $productDetail->save();
        }

        return redirect()->route('product.index')->with(['status' => true, 'message' => 'Product Created Successfully']);
    }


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
        $data = Product::with('subcategory', 'category', 'productDetails.countries')->find($id);
        $subcategory = SubCategory::where('category_id', $data->category->id)->get();
        $category = Category::all();
        $countries = Country::all();

        return view('admin.product.edit', compact('data', 'category', 'subcategory', 'countries'));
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
            'product_name' => 'required',
            'category_id' => 'required|integer',
            'country_id.*' => 'required|integer', // Validate each country_id
            'price.*' => 'required', // Validate each price
            'currency.*' => 'required', // Validate each currency
            'description' => 'required', // Description is optional
        ]);

        $product = Product::find($id);
        if (!$product) {
            return redirect()->back()->with(['status' => false, 'message' => 'Product not found']);
        }
        $product->update([
            'product_name' => $request->product_name,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'description' => $request->description,

        ]);
        foreach ($request->country_id as $key => $country_id) {
            $existingDetail = ProductDetails::where('product_id', $product->id)
                ->where('country_id', $country_id)
                ->first();
            if ($existingDetail) {
                $existingDetail->update([
                    'price' => $request->price[$key],
                    'currency' => $request->currency[$key],
                ]);
            } else {
                ProductDetails::create([
                    'product_id' => $product->id,
                    'country_id' => $country_id,
                    'price' => $request->price[$key],
                    'currency' => $request->currency[$key],
                ]);
            }
        }

        // Delete product details for countries not included in the request
        ProductDetails::where('product_id', $product->id)
            ->whereNotIn('country_id', $request->country_id)
            ->delete();

        return redirect()->route('product.index')->with(['status' => true, 'message' => 'Product Updated Successfully']);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Product::destroy($id);
        return redirect()->back()->with(['status' => true, 'message' => 'Deleted Successfully']);
    }
    public function getSubCategory(Request $request)
    {
        $data['SubCategory'] = SubCategory::where("category_id", $request->category_id)->get();
        // dd($data['product']);
        return response()->json($data);
    }
    public function status($id)
    {
        $data = Product::find($id);
        $data->update(['status' => $data->status == 0 ? '1' : '0']);
        return redirect()->back()->with(['status' => true, 'message' => 'Updated Successfully']);
    }

    public function discount(Request $request, $id)
    {
        $data = Product::with(['subcategory', 'category', 'productDetails.countries'])->find($id);
        $discounts = [];
        foreach ($data->productDetails as $productDetail) {
            $countryName = $productDetail->countries->name;
            $discounts[$countryName][] = [
                'id' => $productDetail->id,
                'country_id' => $productDetail->country_id,
                'price' => $productDetail->price,
                'product_id' => $productDetail->product_id,
                'd_per' => $productDetail->d_per,
                'd_price' => $productDetail->d_price,
                'start_date' => $productDetail->start_date,
                'expiry_date' => $productDetail->expiry_date,
            ];
        }
        // return $discounts;
        return view('admin.product.discount', compact('discounts', 'data'));
    }


    public function keyup(Request $request)
    {

        $data = Product::find($request->id);
        return response()->json([
            'success' => 'Status  successfully',
            'data' => $data,
        ]);
    }

    public function updateDiscount(Request $request, $id)
    {
        $request->validate(
            [
                'start_date' => ['required', 'array', new AtLeastOneDate],
                'expiry_date' => ['required', 'array', new AtLeastOneDate],
                'start_date.*' => 'nullable|date',
                'expiry_date.*' => 'nullable|date|after_or_equal:start_date.*',
            ],
        );

        $product = Product::with('subcategory', 'category', 'productDetails.countries')->find($id);
        if (!$product) {
            return redirect()->back()->with(['status' => false, 'message' => 'Product not found']);
        }
        foreach ($request->country_id as $key => $country_id) {
            $existingDetail = ProductDetails::where('product_id', $id)
                ->where('country_id', $country_id)
                ->first();
            if ($existingDetail) {
                $existingDetail->update([
                    'd_per' => $request->d_per[$key],
                    'd_price' => $request->d_price[$key],
                    'start_date' => $request->start_date[$key],
                    'expiry_date' => $request->expiry_date[$key],
                ]);
            } else {
                return redirect()->back()->with(['status' => false, 'message' => 'Product not Updated']);
            }
        }
        // $users = User::whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

        // $tokens = [];

        // foreach ($users as $user) {
        //     $tokens[] = (string) $user;
        // }
        // $notification = new Notification();
        // $notification->title = "Deal";
        // $notification->body = json_encode($existingDetail);
        // $notification->save();

        // $body = array(
        //     'notification_id' => $notification->id,
        //     'title' => 'Deal',
        //     'product_id' =>  $id,
        //     'product_name' =>  $product->product_name,
        //     'price' => $request->price,
        //     'currency' => $request->currency,
        //     'd_per' => $request->d_per,
        //     'd_price' => $request->d_price,
        //     'created_at' => $notification->created_at,
        //     // 'photo' => $data->photos
        //     // 'type'     => 'accept',
        // );
        // // dd($body);

        // $users = User::whereNotNull('fcm_token')->pluck('fcm_token')->toArray();

        // $tokens = [];

        // foreach ($users as $user) {
        //     $tokens[] = (string) $user;
        // }

        // $product = [
        //     'registration_ids' => $tokens,
        //     'notification' => [
        //         'title' => "Deal",
        //         $body = $request->d_per[0] . "% OFF on " . $product->product_name,
        //     ],
        //     'data' => [
        //         'RequestData' => $body,
        //     ],
        // ];

        // $SERVER_API_KEY = 'AAAANPu72Ro:APA91bFzYN-Qhz9k41f1qGiT3QSJu2mgV4_Nb-8NfO2ck9FEfgLBDtsLemUXrmpVr9nBj3EtNtGJnB2bvmSaD_cVrMZk-8EgMsknaihbc4oIUGpHdwNy9sDwUuC0HDa4UrW_yGpNYDX5';

        // $dataString = json_encode($product);
        // $headers = [
        //     'Authorization: key=' . $SERVER_API_KEY,
        //     'Content-Type: application/json',
        // ];

        // $ch = curl_init();
        // curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        // curl_setopt($ch, CURLOPT_POST, true);
        // curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        // $response = curl_exec($ch);
        // dd($response);
        // Store notification in the database
        // $notification = new Notification();
        // $notification->title = "Deal";
        // $notification->body = json_encode($body);
        // // $notification->body = $body['product_id'] . '*3#(' . $body['product_name'] . '*3#(' . $body['price'] . '*3#(' . $body['d_per'] . '*3#(' . $body['d_price'];
        // // $notification->file = $body['photo'];
        // $notification->save();
        // $body['notification_id'] = $notification->id;
        // dd($body);
        return redirect()->route('product.index')->with(['status' => true, 'message' => 'Discount Added Successfully!']);
    }

    public function convertToDate($value = 0, $unit = 'days')
    {
        $date = Carbon::today();

        if ($unit === 'days') {
            $date = $date->addDays($value);
        } elseif ($unit === 'weeks') {
            $date = $date->addWeeks($value);
        }

        return $date->format('Y-m-d');
    }
    public function getStock($id)
    {
        $user = Auth::user();
        if ($user && auth()->guard('web')->check()) {
            $data =  $productDetail = ProductDetails::where('product_id', $id)
                ->where('country_id', $user->country_id)
                ->first();

            return view('admin.product.stock', compact('data'));
        } else {
            return redirect()->back()->with(['status' => false, 'message' => 'Stock Cannot Get By User!']);
        }
    }
    public function updateStock(Request $request, $id)
    {
        $user = Auth::user();
        if ($user && auth()->guard('web')->check()) {

            $productDetail = ProductDetails::where('product_id', $id)
                ->where('country_id', $user->country_id)
                ->first();
            if (!$productDetail) {
                return redirect()->back()->with(['status' => false, 'message' => 'Product detail not found for the specified country']);
            }
            $stockDifference = $request->stock - $productDetail->stock;

            $productDetail->update([
                'stock' => $request->stock,
            ]);
            $productDetail->remainingStock += $stockDifference;
            $productDetail->save();

            return redirect()->route('product.index')->with(['status' => true, 'message' => 'Stock Added Successfully']);
        } else {
            return redirect()->back()->with(['status' => false, 'message' => 'Stock Added UnSuccessfully']);
        }
    }

    public function orderStock(Request $request, $productId)
    {

        $user = Auth::user();
        if ($user && auth()->guard('web')->check()) {
            $product = Product::with('subcategory', 'category', 'productDetails.countries')
                ->whereHas('productDetails', function ($query) use ($user) {
                    $query->where('country_id', $user->country_id);
                })
                ->findOrFail($productId);
            $validator = Validator::make($request->all(), [
                'orderQuantity' => 'required|numeric|min:50',
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }

            $admin = Admin::first();
            $adminEmail = $admin->email;
            $stock = new StockOrder();
            $stock->orderQuantity = $request->orderQuantity;
            $stock->user_id = $user->id;
            $stock->admin_id = $admin->id;
            $stock->product_id = $productId;
            $stock->save();
            if ($stock) {
                Mail::to($adminEmail)->send(new StockOrderMail($user, $product, $stock));
                return response()->json(['message' => 'Stock Re-Order Request Sent Successfully']);
            } else {
                return response()->json(['message' => 'Stock Re-Order Request Sent UnSuccessfully']);
            }
        }
    }
}
