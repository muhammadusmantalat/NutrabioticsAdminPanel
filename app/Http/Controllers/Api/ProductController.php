<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Banner;
use App\Models\Country;
use App\Models\Product;
use App\Models\Category;
use App\Models\Pharmacy;
use App\Models\OrderItem;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\PharmacyProduct;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class ProductController extends Controller
{
    public function getCategory()
    {
        $data = Category::all();
        return $this->sendSuccess('Category data', compact('data'));
    }
    // get subcategory against category
    public function getSubCategory($category_id)
    {
        $data = SubCategory::where('category_id', $category_id)->get();
        return $this->sendSuccess('Sub Category data', compact('data'));
    }
    // get product against subcategory
    // public function getProduct(Request $request , $subcategory_id)
    // {   $products = Product::with('photos')->where([['subcategory_id', $subcategory_id], ['status', '0']])->get();

    //     $data = Product::with('photos')->where([['subcategory_id', $subcategory_id], ['status', '0']])->get();
    //     return $this->sendSuccess('Product data', compact('data'));
    // }


    // public function getProduct(Request $request)
    // {
    //     $products = Product::with('photos','productDetails')->where([['subcategory_id', $request->subcategory_id], ['status', '0']])->get();
    //     // return $products;

    //     if ($products->isEmpty()) {
    //         return response()->json([
    //             'message' => 'No products found for the specified subcategory.',
    //         ]);
    //     }
    //     $latitude = $request->input('latitude');
    //     $longitude = $request->input('longitude');
    //     $country = Country::where('name', $request->country)->first();
    //     if (!$country) {
    //         return response()->json([
    //             'message' => 'Product not found.',
    //         ]);
    //     }
    //     $countryId = $country->id;

    //     // Define the radius in kilometers
    //     $radius = 47;

    //     $nearestPharmacies = collect();

    //     // Loop through each product and find nearest pharmacies
    //     foreach ($products as $product) {
    //         $nearestPharmaciesForProduct = Pharmacy::selectRaw(
    //             'pharmacies.*, ( 6371 * acos( cos( radians(?) ) *
    //         cos( radians( latitude ) )
    //         * cos( radians( longitude ) - radians(?)
    //         ) + sin( radians(?) ) *
    //         sin( radians( latitude ) ) )
    //         ) AS distance',
    //             [$latitude, $longitude, $latitude]
    //         )
    //             ->having('distance', '<', $radius)
    //             ->whereHas('products', function ($query) use ($product) {
    //                 $query->where('product_id', $product->id);
    //             })

    //             ->where('country', $countryId)

    //             ->with(['pharmacyproduct' => function ($query) use ($product) {
    //                 $query->where('product_id', $product->id)->where('stock', '>', 0);
    //             }])
    //             ->get();

    //         $nearestPharmacies = $nearestPharmacies->merge($nearestPharmaciesForProduct);
    //     }

    //     // Check if any nearby pharmacies are found
    //     if ($nearestPharmacies->isNotEmpty()) {
    //         return response()->json([
    //             'nearestPharmacies' => $nearestPharmacies,
    //             'products' => $products,
    //         ]);
    //     } else {
    //         // If no nearby pharmacies are found for any product, return a response indicating that the products are not available within the specified radius
    //         return response()->json([
    //             'message' => 'Products are not available within the specified distance.',
    //         ]);
    //     }
    // }

    //     public function getProduct(Request $request)
    // {
    //     $products = Product::with('photos','productDetails')
    //                     ->where([['subcategory_id', $request->subcategory_id], ['status', '0']])
    //                     ->get();

    //     if ($products->isEmpty()) {
    //         return response()->json([
    //             'message' => 'No products found for the specified subcategory.',
    //         ]);
    //     }

    //     $latitude = $request->input('latitude');
    //     $longitude = $request->input('longitude');
    //     $country = Country::where('name', $request->country)->first();

    //     if (!$country) {
    //         return response()->json([
    //             'message' => 'Country not found.',
    //         ]);
    //     }

    //     $countryId = $country->id;
    //     $radius = 47;
    //     $nearestPharmacies = collect();

    //     // Loop through each product and find nearest pharmacies
    //     foreach ($products as $product) {
    //         $nearestPharmaciesForProduct = Pharmacy::selectRaw(
    //             'pharmacies.*, ( 6371 * acos( cos( radians(?) ) *
    //         cos( radians( latitude ) )
    //         * cos( radians( longitude ) - radians(?)
    //         ) + sin( radians(?) ) *
    //         sin( radians( latitude ) ) )
    //         ) AS distance',
    //             [$latitude, $longitude, $latitude]
    //         )
    //         ->having('distance', '<', $radius)
    //         ->whereHas('products', function ($query) use ($product) {
    //             $query->where('product_id', $product->id);
    //         })
    //         ->where('country', $countryId)
    //         ->with(['pharmacyproduct' => function ($query) use ($product) {
    //             $query->where('product_id', $product->id)->where('stock', '>', 0);
    //         }])
    //         // ->get();
    //         ->orderBy('distance')
    //             ->first();

    //         $nearestPharmacies = $nearestPharmacies->merge($nearestPharmaciesForProduct);
    //     }

    //     // Check if any nearby pharmacies are found
    //     if ($nearestPharmacies->isNotEmpty()) {
    //         $pharmaciesWithProducts = [];
    //         // Loop through each nearby pharmacy and gather their products
    //         foreach ($nearestPharmacies as $pharmacy) {
    //             $pharmacyProducts = [];
    //             foreach ($pharmacy->pharmacyproduct as $pharmacyProduct) {
    //                 $pharmacyProducts[] = Product::with('photos','productDetails')->find($pharmacyProduct->product_id);
    //             }

    //             $pharmaciesWithProducts[] = [
    //                 'pharmacy' => $pharmacy,
    //                 'products' => $pharmacyProducts,
    //             ];
    //         }

    //         return response()->json([
    //             'nearestPharmacies' => $nearestPharmacies,
    //             'pharmaciesWithProducts' => $pharmaciesWithProducts,
    //         ]);
    //     } else {
    //         return response()->json([
    //             'message' => 'Products are not available within the specified distance.',
    //         ]);
    //     }
    // }

    public function getProduct(Request $request)
    {
        $country = Country::where('name', $request->country)->first();

        if (!$country) {
            return response()->json([
                'message' => 'Country not found.',
            ]);
        }

        $countryId = $country->id;

        $products = Product::with(['photos', 'productDetails' => function ($query) use ($countryId) {
            $query->where('country_id', $countryId); // Use where if $countryId is a single value
        }])
        ->whereHas('productDetails', function ($query) use ($countryId) {
            $query->where('country_id', $countryId);
        })
        ->where('subcategory_id', $request->subcategory_id)
        ->where('status', '0')
        ->get();

        if ($products->isEmpty()) {
            return response()->json([
                'message' => 'No products found for the specified subcategory.',
            ]);
        }

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $radius = 47;
        $nearestPharmacies = collect();

        // Loop through each product and find nearest pharmacies
        foreach ($products as $product) {
            $nearestPharmacyForProduct = Pharmacy::selectRaw(
                'pharmacies.*, ( 6371 * acos( cos( radians(?) ) *
        cos( radians( latitude ) )
        * cos( radians( longitude ) - radians(?)
        ) + sin( radians(?) ) *
        sin( radians( latitude ) ) )
        ) AS distance',
                [$latitude, $longitude, $latitude]
            )
                ->having('distance', '<', $radius)
                ->whereHas('products', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->where('country', $countryId)
                ->with(['pharmacyproduct' => function ($query) use ($product) {
                    $query->where('product_id', $product->id)->where('stock', '>', 0);
                }])
                ->orderBy('distance')
                ->first();

            if ($nearestPharmacyForProduct) {
                $nearestPharmacies->push($nearestPharmacyForProduct);
            }
        }

        // Check if any nearby pharmacies are found
        if ($nearestPharmacies->isNotEmpty()) {
            $pharmaciesWithProducts = [];
            // Loop through each nearby pharmacy and gather their products
            foreach ($nearestPharmacies as $pharmacy) {
                $pharmacyProducts = [];
                foreach ($pharmacy->pharmacyproduct as $pharmacyProduct) {
                    $pharmacyProducts[] = Product::with(['photos', 'productDetails' => function ($query) use ($countryId) {
                        $query->where('country_id', $countryId);
                    }])
                        ->find($pharmacyProduct->product_id);
                }

                $pharmaciesWithProducts[] = [
                    'pharmacy' => $pharmacy,
                    'products' => $pharmacyProducts,
                ];
            }

            return response()->json([
                'nearestPharmacies' => $nearestPharmacies,
                'pharmaciesWithProducts' => $pharmaciesWithProducts,
            ]);
        } else {
            return response()->json([
                'message' => 'Products are not available within the specified distance.',
            ]);
        }
    }



    public function singleProduct($id)
    {
        $data = Product::with('photos')->where('id', $id)->first();
        return $this->sendSuccess('Single Product data', compact('data'));
    }

    public function getlocation(Request $request)
    {
        $id = $request->id;
        $product = Product::with('photos', 'productDetails')->find($id);
        if (isset($request->latitude) && isset($request->longitude)) {

            $nearestUsers = Pharmacy::whereHas('products', function ($query) use ($id) {
                $query->where('product_id', $id);
            })
                ->with(['pharmacyproduct' => function ($query) use ($id) {
                    $query->where('product_id', $id)->where('stock', '>', 0);
                }])
                ->nearestTo($request->latitude, $request->longitude)
                ->get();
        } else {
            if ($user = User::find($request->user_id)) {
                if (isset($user->latitude) && isset($user->longitude)) {
                    $lat = $user->latitude;
                    $lon = $user->longitude;
                    $nearestUsers = Pharmacy::whereHas('products', function ($query) use ($id) {
                        $query->where('product_id', $id);
                    })
                        ->with(['pharmacyproduct' => function ($query) use ($id) {
                            $query->where('product_id', $id)->where('stock', '>', 0);
                        }])
                        ->nearestTo($lat, $lon)
                        ->get();
                } else {
                    $nearestUsers = Pharmacy::whereHas('products', function ($query) use ($id) {
                        $query->where('product_id', $id);
                    })
                        ->with(['pharmacyproduct' => function ($query) use ($id) {
                            $query->where('product_id', $id)->where('stock', '>', 0);
                        }])
                        ->get();
                }
            } else {
                $nearestUsers = Pharmacy::whereHas('products', function ($query) use ($id) {
                    $query->where('product_id', $id);
                })
                    ->with(['pharmacyproduct' => function ($query) use ($id) {
                        $query->where('product_id', $id)->where('stock', '>', 0);
                    }])
                    ->get();
            }
        }

        return response()->json([
            'nearestPharmacy' => $nearestUsers,
            'product' => $product,
        ]);
    }

    public function getPharmacy($id)
    {
        $pharmacy = PharmacyProduct::with('pharmacy')->with('product')->where('id', $id)->get();
        return $this->sendSuccess('Pharmacy data', compact('pharmacy'));
    }



    public function getMostSellingProducts(Request $request)
    {
        // Retrieve latitude and longitude from the request
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $country = Country::where('name', $request->country)->first();

        if (!$country) {
            return response()->json([
                'message' => 'Country not found.',
            ]);
        }

        // Define the radius in kilometers
        $countryId = $country->id;
        $radius = 47; // Adjusted radius to 50 km

        // Get the most selling products
        $products = OrderItem::with(['product.photos', 'product.productDetails' => function ($query) use ($countryId) {
            $query->where('country_id', $countryId);
        }])
            ->groupBy('product_id')
            ->select('product_id', DB::raw('count(*) as count'))
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        // Initialize an empty array for products available within 50 km of nearest pharmacies
        $availableProducts = [];

        // Loop through each product and find nearest pharmacies
        foreach ($products as $product) {
            // Use the distance calculation directly in the select statement
            $nearestPharmaciesForProduct = Pharmacy::selectRaw(
                'pharmacies.*, ( 6371 * acos( cos( radians(?) ) *
        cos( radians( latitude ) ) *
        cos( radians( longitude ) - radians(?)
        ) + sin( radians(?) ) *
        sin( radians( latitude ) ) )
        ) AS distance',
                [$latitude, $longitude, $latitude]
            )
                ->having('distance', '<', $radius)
                ->whereHas('products', function ($query) use ($product) {
                    $query->where('product_id', $product->product_id);
                })
                ->where('country', $countryId)
                ->with(['pharmacyproduct' => function ($query) use ($product) {
                    $query->where('product_id', $product->product_id)->where('stock', '>', 0);
                }])
                ->get();

            // If there are nearby pharmacies for this product, add it to available products
            if ($nearestPharmaciesForProduct->isNotEmpty()) {
                $availableProducts[] = [
                    // 'nearestPharmacies' => $nearestPharmaciesForProduct,
                    'product' => $product,
                ];
            }
        }

        // Check if any products are available within 50 km of nearby pharmacies
        if (!empty($availableProducts)) {
            return response()->json([
                'availableProducts' => $availableProducts,
            ]);
        } else {
            // If no products are available within the specified radius of any nearby pharmacies, return a response indicating so
            return response()->json([
                'message' => 'No products available within 50 km of nearby pharmacies.',
            ]);
        }
    }



    //  Deals
    public function deal(Request $request)
    {
        // $product = Product::with('photos')->whereNotNull('expiry_date')->orderByDesc('d_per')->get();
        // return $this->sendSuccess('Deals data', $product);

        $products = Product::with(['photos', 'productDetails' => function ($query) {
            $query->where('d_per', '!=', 0);
                //   ->where('d_price', '!=', 0);
        }])->whereHas('productDetails', function ($query) {
            $query->where('d_per', '!=', 0);
                //   ->where('d_price', '!=', 0);
        })->get();
        // return $products;

        if ($products->isEmpty()) {
            return response()->json([
                'message' => 'No products found for the specified subcategory.',
            ]);
        }

        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');
        $country = Country::where('name', $request->country)->first();

        if (!$country) {
            return response()->json([
                'message' => 'Country not found.',
            ]);
        }

        $countryId = $country->id;
        $radius = 47;
        $nearestPharmacies = collect();

        // Loop through each product and find nearest pharmacies
        foreach ($products as $product) {
            $nearestPharmacyForProduct = Pharmacy::selectRaw(
                'pharmacies.*, ( 6371 * acos( cos( radians(?) ) *
        cos( radians( latitude ) )
        * cos( radians( longitude ) - radians(?)
        ) + sin( radians(?) ) *
        sin( radians( latitude ) ) )
        ) AS distance',
                [$latitude, $longitude, $latitude]
            )
                ->having('distance', '<', $radius)
                ->whereHas('products', function ($query) use ($product) {
                    $query->where('product_id', $product->id);
                })
                ->where('country', $countryId)
                ->with(['pharmacyproduct' => function ($query) use ($product) {
                    $query->where('product_id', $product->id)->where('stock', '>', 0);
                }])
                ->orderBy('distance')
                ->first();

            if ($nearestPharmacyForProduct) {
                $nearestPharmacies->push($nearestPharmacyForProduct);
            }
        }

        // Check if any nearby pharmacies are found
        if ($nearestPharmacies->isNotEmpty()) {
            $pharmaciesWithProducts = [];
            // Loop through each nearby pharmacy and gather their products
            foreach ($nearestPharmacies as $pharmacy) {
                // Get all product IDs for the current pharmacy
                $productIds = $pharmacy->pharmacyproduct->pluck('product_id');

                // Fetch the products with their photos and productDetails
                $pharmacyProducts = Product::with(['photos', 'productDetails' => function ($query) use ($countryId) {
                    $query->where('country_id', $countryId)
                          ->whereNotNull('expiry_date')
                          ->orderByDesc('d_per');
                }])->whereIn('id', $productIds)->get();

                $pharmaciesWithProducts[] = [
                    'pharmacy' => $pharmacy,
                    'products' => $pharmacyProducts,
                ];
            }

            return response()->json([
                'nearestPharmacies' => $nearestPharmacies,
                'pharmaciesWithProducts' => $pharmaciesWithProducts,
            ]);
        } else {
            return response()->json([
                'message' => 'Products are not available within the specified distance.',
            ]);
        }
    }

    //  Home Page
    public function home()
    {
        $banner = Banner::limit(10)->get();
        $data = SubCategory::limit(8)->get();
        $products = OrderItem::with('product.photos', 'product.productDetails')->groupBy('product_id')
            ->select('product_id', DB::raw('count(*) as count'))
            ->orderByDesc('count')
            ->limit(10)
            ->get();
        return $this->sendSuccess('Category data', compact('data', 'products', 'banner'));
    }
    // search product
    function search($name)
    {
        $result = Product::where('product_name', 'LIKE', '%' . $name . '%')->with('photos')->get();
        if ($result->count() > 0) {
            return response()->json($result);
        } else {
            return response()->json(['Result' => 'Product not found'], 200);
        }
    }
}
