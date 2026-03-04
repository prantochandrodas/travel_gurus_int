<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Customer;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class CustomerController extends Controller
{
    public function getCityByCountry($id)
    {
        $cities = City::where('country_id', $id)->get();

        return response()->json([
            'data' => $cities
        ]);
    }

    public function getCityByState($country_id, $state_id)
    {
        $cities = City::where('country_id', $country_id)
            ->where('state_id', $state_id)
            ->get();

        return response()->json([
            'data' => $cities
        ]);
    }
    public function index()
    {
        if (!check_access("customer.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.customer.index');
    }

    public function show($id)
    {
        $data = Customer::with(['country', 'state', 'city'])->findOrFail($id);

        return view('backend.customer.show', compact('data'));
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Customer::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('customer.edit', $row->id);
                    $deleteUrl = route('customer.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("city.edit")) {
                        $editBtn = '<a href="' . route('customer.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("city.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("city.delete")) {
                        $deleteBtn = '<form action="' . $deleteUrl . '" method="POST">
                            ' . $csrfToken . '
                            ' . $method . '
                            <button type="submit" class="delete btn btn-danger btn-sm" style="padding:8px;">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">
                                        <path d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    </button>
                        </form>';
                    }
                    $showBtn = '<button data-id="' . $row->id . '" class="show btn btn-sm btn-info me-2 rounded" style="padding:8px;">
                        <i class="fa fa-eye"></i>
                    </button>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn  . $toggleBtn .  $showBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("customer.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $year = date('Y');

        $lastCustomer = Customer::where('code', 'like', 'C' . $year . '%')
            ->orderBy('id', 'desc')
            ->first();

        $lastSerial = 0;

        if ($lastCustomer && preg_match('/C' . $year . '(\d+)/', $lastCustomer->code, $matches)) {
            $lastSerial = (int) $matches[1];
        }

        $newSerial = $lastSerial + 1;

        // optional: zero padding চাইলে
        $customer_code = 'C' . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);

        $request->validate([
            'first_name'        => 'required',
            'last_name'         => 'required',
            'email'             => 'required|email',
            'phone'             => 'required',
            'address'           => 'nullable',
            'country_id'        => 'required|exists:countries,id',
            'state_id'          => 'nullable|exists:states,id',
            'city_id'           => 'nullable|exists:cities,id',
            'image'             => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password'          => 'required|min:5|same:confirm_password',
            'confirm_password'  => 'required|min:5',
        ]);

        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = uploadImage($file, 'customer', 'customer');
                $image = $file_name;
            }

            Customer::create([
                'code'              => $customer_code,
                'first_name'        => $request->first_name,
                'last_name'         => $request->last_name,
                'email'             => $request->email,
                'phone'             => $request->phone,
                'address'           => $request->address,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'username'          => $request->username,
                'password'          => $request->password,
                'image'             => $image,
                'status'            => 1,
            ]);




            DB::commit();
            Alert::success('Customer Created', 'Customer Created Successfully!');
            return redirect()->route('customer.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Customer Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('customer.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        return view('backend.customer.create', compact('countries'));
    }
    public function edit($id)
    {
        if (!check_access("customer.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Customer::findOrFail($id);
        $countries = Country::where('status', 1)->get();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();
        $cities = City::where('country_id', $data->country_id)->where('status', 1)->get();

        return view('backend.customer.edit', compact('data', 'countries', 'states', 'cities'));
    }




    public function update(Request $request, $id)
    {
        if (!check_access("customer.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'first_name'        => 'required',
            'last_name'         => 'required',
            'email'             => 'required|email',
            'phone'             => 'required',
            'address'           => 'nullable',
            'country_id'        => 'required|exists:countries,id',
            'state_id'          => 'nullable|exists:states,id',
            'city_id'           => 'nullable|exists:cities,id',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password'          => 'nullable|min:5|same:confirm_password',
            'confirm_password'  => 'nullable|min:5',
        ]);


        try {
            DB::beginTransaction();



            $find = Customer::find($id);





            $data = [
                'first_name'        => $request->first_name,
                'last_name'         => $request->last_name,
                'email'             => $request->email,
                'phone'             => $request->phone,
                'address'           => $request->address,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'username'          => $request->username,
                'password'          => $request->password,
            ];

            if ($request->hasFile('image')) {
                if ($find->image) {
                    $oldPhotoPath = '/uploads/customer/' . $find->image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('image');
                $file_name = uploadImage($file, 'customer', 'customer');
                $data['image'] = $file_name;
            }
            $find->update($data);

            DB::commit();
            Alert::success('Customer Created', 'Customer Created Successfully!');
            return redirect()->route('customer.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Customer Generate Failed', 'Some thing went wrong!');
            return redirect()->route('customer.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("customer.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Customer::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}