<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\DestinationImageGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class DestinationController extends Controller
{
    public function index()
    {
        if (!check_access("destination.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.destination.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Destination::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('branch.edit', $row->id);
                    $deleteUrl = route('branch.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("destination.edit")) {
                        $editBtn = '<a href="' . route('destination.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("destination.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("destination.delete")) {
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
                ->rawColumns(['action', 'status'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("destination.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'destination'       => 'required',
            'title'             => 'required',
            'feature_image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'required|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('feature_image')) {
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'destination', 'destination');
                $image = $file_name;
            }

            $destination =   Destination::create([
                'title'             => $request->title,
                'destination'       => $request->destination,
                'content'           => $request->content,
                'population'        => $request->population,
                'capital_city'      => $request->capital_city,
                'language'          => $request->language,
                'currency'          => $request->currency,
                'short_description' => $request->short_description,
                'feature_image'     => $image,
                'status'            => 1,
                'created_by'        => auth()->user()->id,
            ]);

            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'destination_gallery', 'destination_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    DestinationImageGallery::create([
                        'destination_id' => $destination->id,
                        'image'          => $imageName,
                    ]);
                }
            }


            DB::commit();
            Alert::success('Destination Created', 'Destination Created Successfully!');
            return redirect()->route('destination.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Destination Generate Failed', 'Some thing went wrong!');
            return redirect()->route('destination.index');
        }
    }
    public function create()
    {
        return view('backend.destination.create');
    }
    public function edit($id)
    {
        if (!check_access("destination.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Destination::findOrFail($id);
        $images = DestinationImageGallery::where('destination_id', $data->id)->get();


        return view('backend.destination.edit', compact('data', 'images'));
    }

    public function deleteImage(Request $request)
    {
        $image = DestinationImageGallery::find($request->id);

        if ($image) {
            // Delete image file
            $image_path = public_path('uploads/destination_gallery/' . $image->image);
            if (file_exists($image_path)) {
                unlink($image_path);
            }

            $image->delete();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false]);
    }


    public function update(Request $request, $id)
    {
        if (!check_access("destination.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }


        $request->validate([
            'destination'       => 'required',
            'title'             => 'required',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'nullable|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        try {
            DB::beginTransaction();



            $find = Destination::find($id);





            $data = [
                'title'             => $request->title,
                'destination'       => $request->destination,
                'content'           => $request->content,
                'population'        => $request->population,
                'capital_city'      => $request->capital_city,
                'language'          => $request->language,
                'currency'          => $request->currency,
                'short_description' => $request->short_description,

                'updated_by' =>   auth()->user()->id,
            ];

            if ($request->hasFile('feature_image')) {
                if ($find->feature_image) {
                    $oldPhotoPath = '/uploads/destination/' . $find->feature_image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'destination', 'destination');
                $data['feature_image'] = $file_name;
            }
            $find->update($data);
            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'destination_gallery', 'destination_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    DestinationImageGallery::create([
                        'destination_id' => $find->id,
                        'image'          => $imageName,
                    ]);
                }
            }

            DB::commit();
            Alert::success('Destination Created', 'Destination Created Successfully!');
            return redirect()->route('destination.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Destination Generate Failed', 'Some thing went wrong!');
            return redirect()->route('destination.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("destination.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Destination::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }




    // public function distroy($id)
    // {
    //     if (!check_access("branch.delete")) {
    //         Alert::error('Error', "You don't have permission!");
    //         return redirect()->route('admin.dashboard');
    //     }
    //     try {
    //         DB::beginTransaction();

    //         if (!check_access("branch.delete")) {
    //             Alert::error('Error', "You don't have permission!");
    //             return redirect()->route('admin.dashboard');
    //         }
    //         $branch = Branch::find($id);
    //         $branch->delete();

    //         DB::commit();
    //         Alert::success('Delete Success', 'Delete Successfully');
    //         return redirect()->back();
    //     } catch (\Exception $exception) {
    //         DB::rollBack();
    //         Alert::error('Delete Failed', 'Something went wrong! Please try again.');
    //         return redirect()->back();
    //     }
    // }
}
