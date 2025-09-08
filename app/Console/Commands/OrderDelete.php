<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;

class OrderDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'order:delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'If the user does not take the order before 24 hours, the order will be deleted';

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
    //     // $twentyFourHoursAgo = Carbon::now()->subHours(24);
    //     $fiveMinutesAgo = Carbon::now()->subMinutes(5);
    //     // Retrieve orders whose status is not 1 and created_at time is greater than 24 hours ago
    //     $orders = Order::where('status', 0)
    //         ->where('created_at', '<', $fiveMinutesAgo)
    //         ->get();
    //     $notification = [];
    //     // Delete retrieved orders
    //     foreach ($orders as $order) {
    //         $order->status = 4;
    //         $order->save();
    //         if (!in_array($order->code, $notification)) {
    //             // Add the order code to the processed codes array
    //             $notification[] = $order->code;
    //             $customMessage = "Order " . $order->code . " has expired. Please reorder.";
    //             $selectedData = [
    //                 'order_id' => $order->id,
    //                 'user_id' => $order->user_id,
    //                 'pharmacy_id' => $order->pharmacy_id,
    //                 'code' => $order->code,
    //                 'title' => 'Order Expired',
    //                 'message' => $customMessage
    //             ];
    //             $notification = new Notification();
    //             $notification->user_id = $order->user_id;
    //             $notification->pharmacy_id = $order->pharmacy_id;
    //             $notification->title = "Order Expired";
    //             $notification->body = json_encode($selectedData);
    //             $notification->save();

    //             $body = [
    //                 'notification_id' => $notification->id,
    //                 'order_id' => $order->id,
    //                 'user_id' => $order->user_id,
    //                 'pharmacy_id' => $order->pharmacy_id,
    //                 'code' => $order->code,
    //                 'pharmacy_name' => $order->pharmacy->name,
    //                 'title' => 'Order Expired',
    //                 'message' => $customMessage,
    //                 'created_at' => $notification->created_at
    //             ];
    //             //  return $body;

    //             $user = User::where('id', $order->user_id)->first();
    //             $data = [
    //                 'to' => $user->fcm_token,
    //                 'notification' => [
    //                     'title' => 'Order Expired',
    //                     'body' => $customMessage,
    //                 ],
    //                 'data' => [
    //                     'RequestData' => $body,
    //                 ],
    //             ];

    //             $SERVER_API_KEY = 'AAAANPu72Ro:APA91bFzYN-Qhz9k41f1qGiT3QSJu2mgV4_Nb-8NfO2ck9FEfgLBDtsLemUXrmpVr9nBj3EtNtGJnB2bvmSaD_cVrMZk-8EgMsknaihbc4oIUGpHdwNy9sDwUuC0HDa4UrW_yGpNYDX5';

    //             $dataString = json_encode($data);
    //             // dd($dataString);
    //             $headers = [
    //                 'Authorization: key=' . $SERVER_API_KEY,
    //                 'Content-Type: application/json',
    //             ];

    //             $ch = curl_init();
    //             curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
    //             curl_setopt($ch, CURLOPT_POST, true);
    //             curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //             curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
    //             $response = curl_exec($ch);
    //             curl_close($ch);
    //             // $this->info(count($orders) . ' orders deleted.');
    //             // return 0;
    //         }
    //     }
    // }
    public function handle()
    {
        // $fiveMinutesAgo = Carbon::now()->subMinutes(5);
        $twentyFourHoursAgo = Carbon::now()->subHours(24);
        // Retrieve orders whose status is 0 and created_at time is less than 5 minutes ago
        $orders = Order::where('status', 0)
            ->where('created_at', '<', $twentyFourHoursAgo)
            ->get();
        $notifiedOrders = [];

        // Update order status and send notifications
        foreach ($orders as $order) {
            // Update the order status to 4
            $order->status = 4;
            $order->save();

            if (!in_array($order->code, $notifiedOrders)) {
                // Add the order code to the notified orders array
                $notifiedOrders[] = $order->code;
                $productId = $order->orderItems->pluck('product_id');
                $customMessage = "Order " . $order->code . " has expired. Please reorder.";
                $selectedData = [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'pharmacy_id' => $order->pharmacy_id,
                    'code' => $order->code,
                    'title' => 'Order Expired',
                    'productId' => $productId,
                    'message' => $customMessage,
                ];

                $notification = new Notification();
                $notification->user_id = $order->user_id;
                $notification->pharmacy_id = $order->pharmacy_id;
                $notification->title = "Order Expired";
                $notification->body = json_encode($selectedData);
                $notification->save();

                $body = [
                    'notification_id' => $notification->id,
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'pharmacy_id' => $order->pharmacy_id,
                    'code' => $order->code,
                    'pharmacy_name' => $order->pharmacy->name,
                    'title' => 'Order Expired',
                    'productId' => $productId,
                    'message' => $customMessage,
                    'created_at' => $notification->created_at
                ];

                $user = User::where('id', $order->user_id)->first();
                $data = [
                    'to' => $user->fcm_token,
                    'notification' => [
                        'title' => 'Order Expired',
                        'body' => $customMessage,
                    ],
                    'data' => [
                        'RequestData' => $body,
                    ],
                ];

                $SERVER_API_KEY = 'AAAANPu72Ro:APA91bFzYN-Qhz9k41f1qGiT3QSJu2mgV4_Nb-8NfO2ck9FEfgLBDtsLemUXrmpVr9nBj3EtNtGJnB2bvmSaD_cVrMZk-8EgMsknaihbc4oIUGpHdwNy9sDwUuC0HDa4UrW_yGpNYDX5';

                $dataString = json_encode($data);

                $headers = [
                    'Authorization: key=' . $SERVER_API_KEY,
                    'Content-Type: application/json',
                ];

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
                $response = curl_exec($ch);
                curl_close($ch);
            }
        }
    }
}
