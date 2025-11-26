<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Mail\ResetPasswordMail;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Commission;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\Pharmacy;
use App\Models\Product;
use App\Models\User;
use App\Models\WithDrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    //
    public function getdashboard()
    {
        $pharmacy = Pharmacy::select('id')->get();
        $user = User::select('id')->get();
        $category = Category::select('id')->get();
        $product = Product::select('id')->get();
        $orderitem = OrderItem::select('id')->get();
        $orderPending = Order::where('status', '0')->select('id')->get();
        $orderApproved = Order::where('status', '1')->select('id')->get();
        $orderInactive = Order::where('status', '2')->select('id')->get();
        $orderExpired = Order::where('status', '4')->select('id')->get();
        $withdrawal = WithDrawalRequest::where('status', '0')->get();
        $commission = Commission::select('percentage')->first();
        return view('admin.index', compact('pharmacy', 'user', 'category', 'product', 'orderitem', 'orderPending', 'orderApproved', 'orderInactive', 'withdrawal', 'commission','orderExpired'));
    }
    public function getProfile()
    {
        if (auth()->guard('web')->check()) {
            $user = User::find(auth()->guard('web')->id());
        } elseif (auth()->guard('admin')->check()) {
            $user = Admin::find(auth()->guard('admin')->id());
        } else {
            return redirect()->route('/admin');
        }
        return view('admin.auth.profile', compact('user'));
    }


    public function update_profile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required'
        ]);
        $data = $request->only(['name', 'email', 'phone']);
        if (auth()->guard('web')->check()) {
            $user = User::find(auth()->guard('web')->id());
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move(public_path('admin/assets/images/users/'), $filename);
                $data['image'] = 'public/admin/assets/images/users/' . $filename;
            }
            $user->update($data);
        } elseif (auth()->guard('admin')->check()) {
            $admin = Admin::find(auth()->guard('admin')->id());
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '.' . $extension;
                $file->move(public_path('admin/assets/images/users/'), $filename);
                $data['image'] = 'public/admin/assets/images/users/' . $filename;
            }
            $admin->update($data);
        } else {
            return redirect()->route('admin.login')->with(['status' => false, 'message' => 'Unauthorized']);
        }

        return back()->with(['status' => true, 'message' => 'Profile Updated Successfully']);
    }
    public function forgetPassword()
    {
        return view('admin.auth.forgetPassword');
    }
    public function adminResetPasswordLink(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:admins,email',
        ]);
        $exists = DB::table('password_resets')->where('email', $request->email)->first();
        if ($exists) {
            return back()->with('message', 'Reset Password link has been already sent');
        } else {
            $token = Str::random(30);
            DB::table('password_resets')->insert([
                'email' => $request->email,
                'token' => $token,
            ]);

            $data['url'] = url('change_password', $token);
            Mail::to($request->email)->send(new ResetPasswordMail($data));
            return back()->with('message', 'Reset Password Link Send Successfully');
        }
    }
    public function change_password($id)
    {

        $user = DB::table('password_resets')->where('token', $id)->first();

        if (isset($user)) {
            return view('admin.auth.chnagePassword', compact('user'));
        }
    }

    public function resetPassword(Request $request)
    {

        $request->validate([
            'password' => 'required|min:8',
            'confirmed' => 'required',

        ]);
        if ($request->password != $request->confirmed) {

            return back()->with(['error_message' => 'Password not matched']);
        }
        $password = bcrypt($request->password);
        $tags_data = [
            'password' => bcrypt($request->password),
        ];
        if (Admin::where('email', $request->email)->update($tags_data)) {
            DB::table('password_resets')->where('email', $request->email)->delete();
                        return redirect('/admin-login')->with('message', 'Password Updated Successfully');
        }
    }
    public function logout()
    {
        if (auth()->guard('web')->check()) {
            Auth::guard('web')->logout();
            return redirect('/admin-login')->with('success', "You've Logout Successfully");
        } elseif (auth()->guard('admin')->check()) {
            Auth::guard('admin')->logout();
            return redirect('/admin-login')->with('success', "You've Logout Successfully");
        } else {
            return redirect()->route('login');
        }
    }
    //Change Password
    public function profile_change_password(Request $request)
    {
        $this->validate($request, [
            'current_password' => 'required',
            'new_password' => 'required',
        ]);
        if (auth()->guard('web')->check()) {
            $user = Auth::guard('web')->user();
        } elseif (auth()->guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
        } else {
            return redirect()->route('login');
        }
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', "Current Password is Invalid");
        } else {
            $user->password = Hash::make($request->new_password);
            $user->save();
            return back()->with('success', 'Updated Successfully');
        }
    }
}
