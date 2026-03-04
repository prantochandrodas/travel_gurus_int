<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class CityController extends Controller
{
    public function index()
    {
        if (!check_access("city.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.city.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = City::with(['state', 'country'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('state', function ($row) {
                    return $row->state ? $row->state->name : 'N/A';
                })
                ->addColumn('country', function ($row) {
                    return $row->country ? $row->country->name : 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('city.edit', $row->id);
                    $deleteUrl = route('city.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("city.edit")) {
                        $editBtn = '<a href="' . route('city.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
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
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn  . $toggleBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'country', 'state'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("city.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'country_id'        => 'required|exists:countries,id',
            'state_id'          => 'nullable|exists:states,id',
            'name'              => 'required',
        ]);

        try {
            DB::beginTransaction();


            City::create([
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'name'              => $request->name,
                'status'            => 1,
            ]);




            DB::commit();
            Alert::success('City Created', 'City Created Successfully!');
            return redirect()->route('city.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('City Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('city.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        return view('backend.city.create', compact('countries'));
    }
    public function edit($id)
    {
        if (!check_access("city.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = City::findOrFail($id);
        $countries = Country::where('status', 1)->get();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();

        return view('backend.city.edit', compact('data', 'countries', 'states'));
    }




    public function update(Request $request, $id)
    {
        if (!check_access("city.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }


        $request->validate([
            'country_id'        => 'required|exists:countries,id',
            'state_id'          => 'nullable|exists:states,id',
            'name'              => 'required',
        ]);


        try {
            DB::beginTransaction();



            $find = City::find($id);





            $data = [
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'name'              => $request->name,
            ];


            $find->update($data);

            DB::commit();
            Alert::success('City Created', 'City Created Successfully!');
            return redirect()->route('city.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('City Generate Failed', 'Some thing went wrong!');
            return redirect()->route('city.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("city.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = City::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}