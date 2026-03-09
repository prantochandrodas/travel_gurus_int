<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Staff;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        if (!check_access("staff.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.staff.index');
    }

    public function show($id)
    {
        $data = Staff::with(['country', 'state', 'city'])->findOrFail($id);
        return view('backend.staff.show', compact('data'));
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Staff::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('staff.edit', $row->id);
                    $deleteUrl = route('staff.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("city.edit")) {
                        $editBtn = '<a href="' . route('staff.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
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
        if (!check_access("staff.create")) {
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
            'image'             => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password'          => 'required|min:5',
        ]);

        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = uploadImage($file, 'staff', 'staff');
                $image = $file_name;
            }

            Staff::create([
                'first_name'        => $request->first_name,
                'last_name'         => $request->last_name,
                'user_name'         => $request->username,
                'mobile'             => $request->phone,
                'email'             => $request->email,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'password'          => Hash::make($request->password),
                'stored_password'   => $request->password,
                'image'             => $image,
                'status'            => 1,
            ]);




            DB::commit();
            Alert::success('Staff Created', 'Staff Created Successfully!');
            return redirect()->route('staff.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Staff Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('staff.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        return view('backend.staff.create', compact('countries'));
    }
    public function edit($id)
    {
        if (!check_access("staff.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Staff::findOrFail($id);
        $countries = Country::where('status', 1)->get();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();
        $cities = City::where('country_id', $data->country_id)->where('status', 1)->get();
        return view('backend.staff.edit', compact('data', 'countries', 'states', 'cities'));
    }




    public function update(Request $request, $id)
    {
        if (!check_access("staff.edit")) {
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
            'password'          => 'nullable|min:5',
        ]);


        try {
            DB::beginTransaction();



            $find = Staff::find($id);

            $data = [
                'first_name'        => $request->first_name,
                'last_name'         => $request->last_name,
                'email'             => $request->email,
                'mobile'             => $request->phone,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'user_name'         => $request->username,

            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
                $data['stored_password'] = $request->password;
            }
            if ($request->hasFile('image')) {
                if ($find->image) {
                    $oldPhotoPath = '/uploads/staff/' . $find->image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('image');
                $file_name = uploadImage($file, 'staff', 'staff');
                $data['image'] = $file_name;
            }
            $find->update($data);

            DB::commit();
            Alert::success('Staff Created', 'Staff Created Successfully!');
            return redirect()->route('staff.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Staff Generate Failed', 'Some thing went wrong!');
            return redirect()->route('staff.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("staff.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Staff::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}