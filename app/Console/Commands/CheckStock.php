<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\PharmacyProduct;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProductLowStockNotification;

class CheckStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check product stock and send notifications';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */

    // public function handle()
    // {
    //     $users = User::where('user_type', 'subadmin')->get();
    //     // $this->info($user);
    //     foreach ($users as $user) {
    //         if ($user) {
    //             $data = Product::with('subcategory', 'category', 'productDetails.countries')
    //                 ->whereHas('productDetails', function ($query) use ($user) {
    //                     $query->where('country_id', $user->country_id);
    //                 })
    //                 ->get();
    //             foreach ($data as $product) {
    //                 foreach ($product->productDetails as $products) {
    //                     if ($products->country_id == $user->country_id && $products->remainingStock <= 50) {
    //                         Mail::to($user->email)->send(new ProductLowStockNotification($data,$user));
    //                     }
    //                 }
    //             }
    //         }
    //         // $this->info('Status updated for popular pharmacies.');
    //     }
    // }
    public function handle()
    {
        $users = User::where('user_type', 'subadmin')->get();

        foreach ($users as $user) {
            $emailSent = false; // Flag to track whether an email has been sent to the user

            $data = Product::with('subcategory', 'category', 'productDetails.countries')
                ->whereHas('productDetails', function ($query) use ($user) {
                    $query->where('country_id', $user->country_id);
                })
                ->get();

            foreach ($data as $product) {
                foreach ($product->productDetails as $productDetail) {
                    if ($productDetail->country_id == $user->country_id && $productDetail->remainingStock <= 50) {
                        if (!$emailSent) {
                            Mail::to($user->email)->send(new ProductLowStockNotification($data, $user));
                            $emailSent = true; // Set the flag to true once the email is sent
                        }
                        break; // Break out of the inner loop once an email is sent to the user
                    }
                }
                if ($emailSent) {
                    break; // Break out of the outer loop once an email is sent to the user
                }
            }
        }
    }
}
