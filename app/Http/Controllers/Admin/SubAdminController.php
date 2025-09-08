<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Country;
use App\Mail\subAdminMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;

class SubAdminController extends Controller
{
    public function subadminData()
    {
        $subAdmins = User::where('user_type', 'subadmin')->with('country')->latest()->get();
        $json_data["data"] = $subAdmins;
        return json_encode($json_data);
    }
    public function subadminIndex()
    {
        $subAdmins = User::where('user_type', 'subadmin')->latest()->get();
        $permissions = Permission::all();
        $country = Country::all();
        return view('admin.subadmin.index', compact('subAdmins', 'permissions', 'country'));
    }
    public function subadminCreate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users|max:255',
                'password' => 'required|string|min:8|max:255',
                'confirmpassword' => 'required|same:password',
                'country_id' => 'required',
                'image' => 'nullable|image|mimes:jpeg,jpg,png|max:1048'
            ]);

            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            $subadmin = new User($request->only(['name', 'email', 'phone', 'country_id']));
            $subadmin->password = bcrypt($request->input('password'));
            $subadmin->user_type = 'subadmin';
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('admin/assets/images/users'), $filename);
                $subadmin->image = 'public/admin/assets/images/users/' . $filename;
            }
            $subadmin->save();
            if ($subadmin) {
                $data['subadminname'] = $subadmin->name;
                $data['subadminemail'] = $subadmin->email;
                $data['subadmincountry'] = $subadmin->country->name;
                $data['password'] = $request->password;
                Mail::to($subadmin->email)->send(new subAdminMail($data));
                return response()->json(['status' => true, 'message' => 'SubAdmin Created Successfully']);
            } else {
                return response()->json(['status' => false, 'message' => 'SubAdmin Not Created!']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'An error occurred while Creating SubAdmin!' . $e->getMessage()], 500);
        }
    }

    public function showSubAdmin($id)
    {
        $subadmin = User::with('country')->findOrFail($id);
        if (!$subadmin) {
            return response()->json(['status' => false, 'message' => 'Sub Admin Not Found'], 500);
        }
        return response()->json($subadmin);
    }
    public function updateAdmin(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        try {
            $subadmin = User::findOrFail($id);
            $subadmin->fill($request->only(['name', 'country_id', 'email', 'phone']));
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('admin/assets/images/users'), $filename);
                $subadmin->image = 'public/admin/assets/images/users/' . $filename;
            }
            $subadmin->save();
            return response()->json(['status' => true, 'message' => 'SubAdmin Updated Successfully!']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'An error occurred while updating Sub Admin' . $e->getMessage()], 500);
        }
    }

    public function deleteSubadmin($id)
    {
        $subadmin = User::findOrFail($id);
        $subadmin->delete();
        return response()->json(['status' => true, 'message' => 'SubAdmin Deleted SuccessFully!']);
    }
    // ######### Permissions Code ###########
    public function fetchUserPermissions(User $user)
    {
        $permissions = $user->permissions()->get();
        return response()->json(['permissions' => $permissions]);
    }
    public function updatePermissions(Request $request, User $user)
    {
        try {
            $permissions = $request->input('permissions', []);
            $permissions = array_map('intval', $permissions);
            $user->syncPermissions($permissions);

            return response()->json(['status' => true, 'message' => 'Permissions Updated Successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'An error occurred while updating permissions: ' . $e->getMessage()], 500);
        }
    }
}
