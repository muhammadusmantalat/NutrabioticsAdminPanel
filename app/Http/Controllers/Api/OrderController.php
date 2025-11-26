<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Mail\NewOrder;
use App\Models\Country;
use App\Models\Product;
use App\Models\Pharmacy;
use App\Models\OrderItem;
use App\Models\Commission;
use App\Models\Notification;
use Illuminate\Http\Request;
use App\Models\ProductDetails;
use App\Models\PharmacyProduct;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;


class OrderController extends Controller
{
    // public function postOrder(Request $request, $id)
    // {
    //     $AuthUser = auth()->user();
    //     $AuthId = auth()->id();
    //     $percentage = Commission::select('percentage')->first();
    //     $randomCode = random_int(10000000, 99999999);
    //     $order = new Order;
    //     $order->pharmacy_id = $request->id;
    //     $order->user_id = $AuthId;
    //     $order->percentage = $percentage->percentage;
    //     $order->code = $randomCode;

    //     $pharmacy = Pharmacy::find($request->id);
    //     $countryId = $pharmacy->country;
    //     $product = ProductDetails::where('product_id', $id)->where('country_id',$countryId)->first();
    //     $orderItem = new OrderItem;
    //     $orderItem->product_id = $id;
    //     $orderItem->quantity = $request->quantity;
    //     $orderItem->price = $product->price;
    //     $orderItem->d_per = $product->d_per;
    //     // if ($AuthUser->city == 'Dubai') {
    //     //     // apply 25% discount
    //     //     $orderItem->price = $product->price * 0.75; // 25% discount
    //     //     $orderItem->d_per = 25; // update discount percentage
    //     // }
    //     $orderItem->sub_total = $orderItem->price * $orderItem->quantity;
    //     $orderItem->total = ($orderItem->price - ($orderItem->d_per * $orderItem->price / 100)) * $orderItem->quantity;
    //     $orderItem->commission = $orderItem->total * $order->percentage / 100;

    //     $pharmacyProduct = PharmacyProduct::where('pharmacy_id', $order->pharmacy_id)
    //         ->where('product_id', $orderItem->product_id)
    //         ->first();

    //     if ($pharmacyProduct) {
    //         $stock = $pharmacyProduct->stock;
    //         if ($stock >= $orderItem->quantity) {
    //             $order->save();
    //             $orderItem->order_id = $order->id;
    //             $orderItem->save();
    //             $pharmacyProduct->decrement('stock', $orderItem->quantity);
    //             $stock = $pharmacyProduct->stock;

    //             $notification = new Notification;
    //             $notification->user_id = $AuthId;
    //             $notification->pharmacy_id = $order['pharmacy_id'];
    //             $notification->type = 'pharmacy';
    //             $notification->title = 'Order';
    //             $notification->body = $product['product_name'] . ' - ' . $orderItem['quantity'] . ' - ' . $product['price'];
    //             $notification->file = $AuthUser->image;
    //             $notification->url = 'pharmacy/order';
    //             $notification->save();

    //             $data = array('order' => $order, 'item' => $orderItem, 'stock' => $stock);

    //             //Mail
    //             $pharmacy =  Pharmacy::where('id', $order->pharmacy_id)->first();

    //             $message['code'] = $order->code;
    //             $message['user_name'] = $AuthUser->name;
    //             $message['pharmacy_name'] = $pharmacy->name;
    //             $message['product_name'] = $product->products->product_name;
    //             $message['quantity'] = $orderItem->quantity;
    //             $message['price'] = $orderItem->price;
    //             $message['sub_total'] = $orderItem->sub_total;
    //             $message['d_per'] = $orderItem->d_per;
    //             $message['total'] = $orderItem->total;

    //             Mail::to($pharmacy->email)->send(new NewOrder($message));
    //             return $this->sendSuccess('Order Confirmed', $data);
    //         } else {
    //             return $this->sendError('Insufficient stock');
    //         }
    //     } else {
    //         $data = array('order' => $order, 'item' => $orderItem, 'stock' => $stock);
    //         Mail::to($pharmacy->email)->send(new NewOrder($message));
    //         return $this->sendSuccess('Order Confirmed', $data);
    //     }
    // }

    public function postOrder(Request $request, $id)
    {
        // return $request;
        $AuthUser = auth()->user();
        $AuthId = auth()->id();
        $percentage = Commission::select('percentage')->first();
        $randomCode = random_int(10000000, 99999999);
        $pharmacy_ids = json_decode($request->near_pharmacy);

        foreach ($pharmacy_ids as $pharmacy_id) {
            $order = new Order;
            $order->pharmacy_id = $pharmacy_id;
            $order->user_id = $AuthId;
            $order->percentage = $percentage->percentage;
            $order->code = $randomCode;

            // Retrieve pharmacy details
            $pharmacy = Pharmacy::find($pharmacy_id);

            // Retrieve product details
            $product = ProductDetails::where('product_id', $id)
                ->where('country_id', $pharmacy->country)
                ->first();

            if ($product) {
                $orderItem = new OrderItem;
                $orderItem->product_id = $id;
                $orderItem->quantity = $request->quantity;
                $orderItem->price = $product->price;
                $orderItem->d_per = $product->d_per;

                $orderItem->sub_total = $orderItem->price * $orderItem->quantity;
                $orderItem->total = ($orderItem->price - ($orderItem->d_per * $orderItem->price / 100)) * $orderItem->quantity;
                $orderItem->commission = $orderItem->total * $order->percentage / 100;

                // Check if pharmacy product exists
                $pharmacyProduct = PharmacyProduct::where('pharmacy_id', $order->pharmacy_id)
                    ->where('product_id', $orderItem->product_id)
                    ->first();

                if ($pharmacyProduct) {
                    $stock = $pharmacyProduct->stock;
                    if ($stock >= $orderItem->quantity) {
                        $order->save();
                        $orderItem->order_id = $order->id;
                        $orderItem->save();
                        $pharmacyProduct->decrement('stock', $orderItem->quantity);
                        $stock = $pharmacyProduct->stock;

                        // Create notification
                        $notification = new Notification;
                        $notification->user_id = $AuthId;
                        $notification->pharmacy_id = $order->pharmacy_id;
                        $notification->type = 'pharmacy';
                        $notification->title = 'Order';
                        $notification->body = $product->product_name . ' - ' . $orderItem->quantity . ' - ' . $product->price;
                        $notification->file = $AuthUser->image;
                        $notification->url = 'pharmacy/order';
                        $notification->save();
                        $data = array('order' => $order, 'item' => $orderItem, 'stock' => $stock);
                        // Send email for each order created
                        $message['code'] = $order->code;
                        $message['user_name'] = $AuthUser->name;
                        $message['pharmacy_name'] = $pharmacy->name;
                        $message['product_name'] = $product->products->product_name;
                        $message['quantity'] = $orderItem->quantity;
                        $message['price'] = $orderItem->price;
                        $message['sub_total'] = $orderItem->sub_total;
                        $message['d_per'] = $orderItem->d_per;
                        $message['total'] = $orderItem->total;

                        Mail::to($pharmacy->email)->send(new NewOrder($message));
                    } else {
                        return $this->sendError('Insufficient stock');
                    }
                } else {
                    return $this->sendError('Pharmacy product not found');
                }
            } else {
                return $this->sendError('Product not found for pharmacy');
            }
        }
        $selectedPharmacy = Order::where('pharmacy_id', $request->id)
            ->where('code', $randomCode)
            ->first();
            if ($selectedPharmacy) {
                $selectedPharmacy->selected_pharmacy = 1;
                $selectedPharmacy->save();
            }
        return $this->sendSuccess('Orders Confirmed', $data);
    }


    public function getCoupon($country)
    {
        $authUser = Auth::user();
        $country = Country::where('name' , $country)->first();
        $countryId = $country->id;
        $authId = $authUser->id;
        $data = Order::where('user_id', $authId)->where('selected_pharmacy' , 1)->get();
        // $coupon = OrderItem::with('product.productDetails')->with('order.pharmacy')->whereIn('order_id', $data->pluck('id'))->orderBy('id', 'DESC')->get();
        $coupon = OrderItem::with(['product.productDetails' => function($query) use ($countryId) {
            $query->where('country_id', $countryId);
        }])
        ->with('order.pharmacy')
        ->whereIn('order_id', $data->pluck('id'))
        ->orderBy('id', 'DESC')
        ->get();
        return $this->sendSuccess('Coupon data', $coupon);
    }

    public function getCouponPharmacy(Request $request , $coupon)
    {
        $pharmacies = Order::with('pharmacy')->where('code' , $coupon)->where('selected_pharmacy' , 0)->get();
        return $this->sendSuccess('Pharmacy data', $pharmacies);

    }

    public function OrderAccept(Request $request)
    {
        $authId = Auth::id();
        $order = Order::where('user_id', $authId)->where('id', $request->order_id)->first();
        $order->update(['status' => $order->status == 3 ? '1' : '0']);
        if ($order->status == 1) {
            $totalCommission = $order->orderItems->sum('commission');
            $pharmacy = $order->pharmacy;
            $pharmacy->balance += $totalCommission;
            $pharmacy->save();  
        }

        $coupon = $order->code;
        $data = Order::where('user_id', $authId)
            ->where('status', '!=', 1)
            ->where('code', $coupon)
            ->delete();

        return response()->json(['message' => 'Order Accepted Successfully']);
    }
}
