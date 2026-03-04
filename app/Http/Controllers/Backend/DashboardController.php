<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

use App\Models\CustomerInformation;
use App\Models\Product;
use App\Models\SaleDetails;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class DashboardController extends Controller
{
    public function index()
    {
        if (!check_access("dashboard")) {
            Alert::error('Error', "You don't have permission!");
            auth()->logout();
            return redirect()->route('admin.dashboard');
        }

        return view('backend.dashboard');
    }



    public function update_branch(Request $request)
    {


        // If branch_id is central (for example ID = 0), set session to null
        if ($request->branch_id == 0) { // change 0 to whatever ID represents central
            session(['branch_id' => null]);
        } else {
            // Store selected branch_id in session
            session(['branch_id' => $request->branch_id]);
        }

        Alert::success('Login', 'Branch assigned successfully!');

        return redirect($request->redirect_to ?? route('admin.dashboard'));
    }



    public function login()
    {
        return view('backend.login');
    }

    public function doLogin(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                Alert::warning('Invalid', 'Invalid data given!');
                return redirect()->back()->withInput()->withErrors($validator);
            }
            $creds = $request->except('_token');
            if (auth()->attempt($creds)) {

                $user = auth()->user();

                return redirect()->route('admin.dashboard');
            }
            Alert::error('Login', 'Invalid Email or Password!');
            return redirect()->back();
        } catch (\Exception $exception) {
            Alert::error('Error', $exception->getMessage());
            return redirect()->back();
        }
    }


    public function assign_branch(Request $request)
    {
        $branches = \App\Models\Branch::where('status', 1)->get();
        // original URL ধরার জন্য
        $redirectTo = $request->query('redirect_to', url()->previous());

        return view('backend.assign_branch_modal', compact('branches', 'redirectTo'));
    }

    public function logout()
    {
        try {
            $user = User::find(auth()->user()->id);

            // Clear branch session
            session()->forget('branch_id');

            // Logout user
            auth()->logout();

            Alert::success('Logout', 'Logout Successful!');
            return redirect()->route('admin.login');
        } catch (\Exception $exception) {
            Alert::error('Error', $exception->getMessage());
            return redirect()->back();
        }
    }
}