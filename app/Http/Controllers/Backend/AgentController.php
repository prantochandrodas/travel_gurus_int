<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AgencyInfo;
use App\Models\City;
use App\Models\Country;
use App\Models\Merchant;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class AgentController extends Controller
{
    public function index()
    {
        if (!check_access("agent.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.agent.index');
    }

    public function show($id)
    {
        $data = Merchant::with(['country', 'state', 'city'])->findOrFail($id);

        return view('backend.agent.show', compact('data'));
    }
    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Merchant::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })

                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('agent.edit', $row->id);
                    $deleteUrl = route('agent.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("agent.edit")) {
                        $editBtn = '<a href="' . route('agent.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("agent.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("agent.delete")) {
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
        if (!check_access("agent.create")) {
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
            'password'          => 'required|min:5',
        ]);

        try {
            DB::beginTransaction();

            $year = date('Y');

            $lastMerchant = Merchant::where('code', 'like', 'C' . $year . '%')
                ->orderBy('id', 'desc')
                ->first();

            $lastSerial = 0;

            if ($lastMerchant && preg_match('/C' . $year . '(\d+)/', $lastMerchant->code, $matches)) {
                $lastSerial = (int) $matches[1];
            }

            $newSerial = $lastSerial + 1;

            $merchant_code = 'MC' . $year . str_pad($newSerial, 4, '0', STR_PAD_LEFT);

            $image = "";
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = uploadImage($file, 'marchant', 'marchant');
                $image = $file_name;
            }

            $data =  Merchant::create([
                'code'              => $merchant_code,
                'first_name'        => $request->first_name,
                'last_name'         => $request->last_name,
                'email'             => $request->email,
                'mobile'            => $request->phone,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'admin_commission'   => $request->admin_commission,
                'user_name'         => $request->username,
                'password'          => Hash::make($request->password),
                'stored_password'   => $request->password,
                'image'             => $image,
                'status'            => 1,
            ]);

            $logo = "";
            if ($request->hasFile('agency_logo')) {
                $file = $request->file('agency_logo');
                $file_name = uploadImage($file, 'agency', 'agency');
                $image = $file_name;
            }
            $coverPhoto = "";
            if ($request->hasFile('cover_photo')) {
                $file = $request->file('cover_photo');
                $file_name = uploadImage($file, 'agency', 'agency');
                $image = $file_name;
            }

            AgencyInfo::create([
                'merchant_id'       => $data->id,
                'name'              => $request->agency_name,
                'email'             => $request->agency_email,
                'phone'             => $request->agency_phone,
                'address'           => $request->agency_address,
                'facebook_link'     => $request->facebook_link,
                'twitter_link'      => $request->twitter_link,
                'linkedin_link'     => $request->linkedin_link,
                'instagram_link'    => $request->instagram_link,
                'youtube_link'      => $request->youtube_link,
                'logo'              => $logo,
                'cover_photo'       => $coverPhoto,
            ]);




            DB::commit();
            Alert::success('Agent Created', 'Agent Created Successfully!');
            return redirect()->route('agent.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Agent Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('agent.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        return view('backend.agent.create', compact('countries'));
    }
    public function edit($id)
    {
        if (!check_access("agent.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Merchant::findOrFail($id);
        $agency = AgencyInfo::where('merchant_id', $data->id)->first();
        $countries = Country::where('status', 1)->get();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();
        $cities = City::where('country_id', $data->country_id)->where('status', 1)->get();

        return view('backend.agent.edit', compact('data', 'countries', 'states', 'cities', 'agency'));
    }




    public function update(Request $request, $id)
    {
        if (!check_access("agent.edit")) {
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



            $find = Merchant::find($id);

            $data = [
                'first_name'        => $request->first_name,
                'last_name'         => $request->last_name,
                'email'             => $request->email,
                'mobile'            => $request->phone,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'admin_commission'   => $request->admin_commission,
                'user_name'         => $request->username,

            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
                $data['stored_password'] = $request->password;
            }
            if ($request->hasFile('image')) {
                if ($find->image) {
                    $oldPhotoPath = '/uploads/marchant/' . $find->image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('image');
                $file_name = uploadImage($file, 'marchant', 'marchant');
                $data['image'] = $file_name;
            }
            $find->update($data);

            $agancy = AgencyInfo::where('merchant_id', $find->id)->first();
            $newData = [
                'name'              => $request->agency_name,
                'email'             => $request->agency_email,
                'phone'             => $request->agency_phone,
                'address'           => $request->agency_address,
                'facebook_link'     => $request->facebook_link,
                'twitter_link'      => $request->twitter_link,
                'linkedin_link'     => $request->linkedin_link,
                'instagram_link'    => $request->instagram_link,
                'youtube_link'      => $request->youtube_link,
            ];
            if ($request->hasFile('agency_logo')) {
                if ($agancy->logo) {
                    $oldPhotoPath = '/uploads/agency/' . $agancy->logo; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('agency_logo');
                $file_name = uploadImage($file, 'agency', 'agency');
                $newData['logo'] = $file_name;
            }


            if ($request->hasFile('cover_photo')) {
                if ($agancy->cover_photo) {
                    $oldPhotoPath = '/uploads/agency/' . $agancy->cover_photo; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('cover_photo');
                $file_name = uploadImage($file, 'agency', 'agency');
                $newData['cover_photo'] = $file_name;
            }
            $agancy->update($newData);
            DB::commit();
            Alert::success('Agent Created', 'Agent Created Successfully!');
            return redirect()->route('agent.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Agent Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('agent.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("agent.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Merchant::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}