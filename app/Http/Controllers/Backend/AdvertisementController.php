<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class AdvertisementController extends Controller
{
    public function index()
    {
        if (!check_access("advertisement.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        return view('backend.advertisement.index');
    }




    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Advertisement::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('advertisement.edit', $row->id);
                    $deleteUrl = route('advertisement.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("advertisement.edit")) {
                        $editBtn = '<button data-id="' . $row->id . '" class="edit btn btn-sm btn-success me-2 rounded" style="padding:8px;"><span>' .
                            '<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">' .
                            '<g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M21.1213 2.70705C19.9497 1.53548 18.0503 1.53547 16.8787 2.70705L15.1989 4.38685L7.29289 12.2928C7.16473 12.421 7.07382 12.5816 7.02986 12.7574L6.02986 16.7574C5.94466 17.0982 6.04451 17.4587 6.29289 17.707C6.54127 17.9554 6.90176 18.0553 7.24254 17.9701L11.2425 16.9701C11.4184 16.9261 11.5789 16.8352 11.7071 16.707L19.5556 8.85857L21.2929 7.12126C22.4645 5.94969 22.4645 4.05019 21.2929 2.87862L21.1213 2.70705ZM18.2929 4.12126C18.6834 3.73074 19.3166 3.73074 19.7071 4.12126L19.8787 4.29283C20.2692 4.68336 20.2692 5.31653 19.8787 5.70705L18.8622 6.72357L17.3068 5.10738L18.2929 4.12126ZM15.8923 6.52185L17.4477 8.13804L10.4888 15.097L8.37437 15.6256L8.90296 13.5112L15.8923 6.52185ZM4 7.99994C4 7.44766 4.44772 6.99994 5 6.99994H10C10.5523 6.99994 11 6.55223 11 5.99994C11 5.44766 10.5523 4.99994 10 4.99994H5C3.34315 4.99994 2 6.34309 2 7.99994V18.9999C2 20.6568 3.34315 21.9999 5 21.9999H16C17.6569 21.9999 19 20.6568 19 18.9999V13.9999C19 13.4477 18.5523 12.9999 18 12.9999C17.4477 12.9999 17 13.4477 17 13.9999V18.9999C17 19.5522 16.5523 19.9999 16 19.9999H5C4.44772 19.9999 4 19.5522 4 18.9999V7.99994Z" fill="#ffffff"></path> </g></svg>' .
                            '</span></button>';
                    }

                    if (check_access("advertisement.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;

                    $deleteBtn = '<form action="' . $deleteUrl . '" method="POST">
                    ' . $csrfToken . '
                    ' . $method . '
                    <button type="submit" class="delete btn btn-danger btn-sm" style="padding:8px;">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;">
                                <path d="M6 7V18C6 19.1046 6.89543 20 8 20H16C17.1046 20 18 19.1046 18 18V7M6 7H5M6 7H8M18 7H19M18 7H16M10 11V16M14 11V16M8 7V5C8 3.89543 8.89543 3 10 3H14C15.1046 3 16 3.89543 16 5V7M8 7H16" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            </button>
                </form>';
                    return '<div class="d-flex align-items-center  mb-2">'
                        . $editBtn .  $deleteBtn .
                        '</div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("advertisement.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'text' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'advertise_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            DB::beginTransaction();
            $image = "";
            if ($request->hasFile('advertise_image')) {
                $file = $request->file('advertise_image');
                $file_name = uploadImage($file, 'advertisement', 'advertisement');
                $image = $file_name;
            }


            Advertisement::create([
                'text'      => $request->text,
                'phone'     => $request->phone,
                'page_name' => $request->select_page,
                'image'     =>  $image,
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data added Successfully!',]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }


    public function edit($id)
    {
        if (!check_access("advertisement.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Advertisement::findOrFail($id);

        return view('backend.advertisement.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        if (!check_access("advertisement.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'text' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
            'advertise_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        try {
            DB::beginTransaction();



            $find = Advertisement::find($id);



            $data = [
                'text'      => $request->text,
                'phone'     => $request->phone,
                'page_name' => $request->select_page,
            ];

            if ($request->hasFile('advertise_image')) {
                if ($find->image) {
                    $oldPhotoPath = '/uploads/advertisement/' . $find->image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('advertise_image');
                $file_name = uploadImage($file, 'advertisement', 'advertisement');
                $data['image'] = $file_name;
            }
            $find->update($data);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Data Updated Successfully!',]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong! Please try again.',
                'error' => $e->getMessage() // optional, for debugging
            ], 500);
        }
    }
    public function distroy($id)
    {

        $find = Advertisement::find($id);

        if ($find->image != null) {
            $imagePath = public_path('uploads/advertisement/' . $find->image);
            if (file_exists($imagePath)) {
                unlink($imagePath); // Delete the image file
            }
        }

        $find->delete();
        Alert::success('Success', 'Data deleted Successful!');
        return  redirect()->route('advertisement.index');
    }

    public function toggleStatus(Request $request)
    {
        if (!check_access("advertisement.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Advertisement::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
