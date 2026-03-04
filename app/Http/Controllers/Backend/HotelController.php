<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Hotel;
use App\Models\HotelAttributes;
use App\Models\HotelImageGallery;
use App\Models\HotelPolicy;
use App\Models\HotelTermsStore;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class HotelController extends Controller
{
    public function index()
    {
        if (!check_access("hotels.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.hotel.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Hotel::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('hotel.edit', $row->id);
                    $deleteUrl = route('hotel.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("hotels.edit")) {
                        $editBtn = '<a href="' . route('hotel.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("hotels.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("hotels.delete")) {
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
        if (!check_access("hotels.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'name'              => 'required',
            'country_id'        => 'required|exists:countries,id',
            'feature_image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'youtube_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'required|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('feature_image')) {
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'hotel', 'hotel');
                $image = $file_name;
            }
            $youtubeThumbnail = "";
            if ($request->hasFile('youtube_thumbnail')) {
                $file = $request->file('youtube_thumbnail');
                $file_name = uploadImage($file, 'hotel', 'hotel');
                $youtubeThumbnail = $file_name;
            }

            $hotel =   Hotel::create([
                'name'              => $request->name,
                'content'           => $request->content,
                'youtube_url'       => $request->youtube_url,
                'policy_title'      => $request->policy_heading,
                'check_in'          => $request->check_in,
                'check_out'         => $request->check_out,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'latitude'          => $request->latitude,
                'longitude'         => $request->longitude,
                'room_type'         => $request->room_type,
                'guest_capability'  => $request->guest_capability,
                'bed_type'          => $request->bed_type,
                'cancellation'      => $request->cancellation,
                'advance_reservations'      => $request->advance_reservations,
                'stay_requirements'      => $request->stay_requirements,
                'hotel_price'       => $request->price,
                'feature_image'     => $image,
                'youtube_thumbnail' => $youtubeThumbnail,
                'status'            => 1,
            ]);

            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'hotel_gallery', 'hotel_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    HotelImageGallery::create([
                        'hotel_id'       => $hotel->id,
                        'image'          => $imageName,
                    ]);
                }
            }

            if (
                $request->filled('policy_title') &&
                is_array($request->get('policy_title'))
            ) {
                foreach ($request->get('policy_title') as $key => $title) {

                    // question null বা empty হলে skip
                    if (empty($title)) {
                        continue;
                    }

                    HotelPolicy::create([
                        'hotel_id'     => $hotel->id,
                        'title'        => $title,
                        'content'      => $request->policy_content[$key] ?? null,
                    ]);
                }
            }
            $attributes = $request->input('attributes');
            foreach ($attributes as $attribute_id => $terms) {
                foreach ($terms as $term_id) {
                    \DB::table('hotel_terms_stores')->insert([
                        'hotel_id' =>  $hotel->id,
                        'hotel_attribute_id' => $attribute_id,
                        'hotel_attribute_terms_id' => $term_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            DB::commit();
            Alert::success('Hotel Created', 'Hotel Created Successfully!');
            return redirect()->route('hotel.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Hotel Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('hotel.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        $attributes = HotelAttributes::with('terms')->get();
        return view('backend.hotel.create', compact('countries', 'attributes'));
    }
    public function edit($id)
    {
        if (!check_access("hotels.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Hotel::findOrFail($id);

        $countries = Country::where('status', 1)->get();

        $attributes = HotelAttributes::with('terms')->get();

        // already selected term ids
        $selectedTerms = \DB::table('hotel_terms_stores')
            ->where('hotel_id', $id)
            ->pluck('hotel_attribute_terms_id')
            ->toArray();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();
        $cities = City::where('country_id', $data->country_id)->where('status', 1)->get();
        $hotelPolicies = HotelPolicy::where('hotel_id', $data->id)->get();
        $images = HotelImageGallery::where('hotel_id', $data->id)->get();
        return view('backend.hotel.edit', compact(
            'data',
            'countries',
            'attributes',
            'selectedTerms',
            'hotelPolicies',
            'states',
            'images',
            'cities'
        ));
    }

    public function deleteImage(Request $request)
    {
        $image = HotelImageGallery::find($request->id);

        if ($image) {
            // Delete image file
            $image_path = public_path('uploads/hotel/' . $image->image);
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
        if (!check_access("hotels.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'name'              => 'required',
            'country_id'        => 'required|exists:countries,id',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'youtube_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'nullable|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        try {
            DB::beginTransaction();

            $find = Hotel::find($id);
            $data = [
                'name'              => $request->name,
                'content'           => $request->content,
                'youtube_url'       => $request->youtube_url,
                'policy_title'      => $request->policy_heading,
                'check_in'          => $request->check_in,
                'check_out'         => $request->check_out,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'latitude'          => $request->latitude,
                'longitude'         => $request->longitude,
                'room_type'         => $request->room_type,
                'guest_capability'  => $request->guest_capability,
                'bed_type'          => $request->bed_type,
                'cancellation'      => $request->cancellation,
                'advance_reservations'      => $request->advance_reservations,
                'stay_requirements'      => $request->stay_requirements,
                'hotel_price'       => $request->price,
            ];

            if ($request->hasFile('feature_image')) {
                if ($find->feature_image) {
                    $oldPhotoPath = '/uploads/hotel/' . $find->feature_image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'hotel', 'hotel');
                $data['feature_image'] = $file_name;
            }

            if ($request->hasFile('youtube_thumbnail')) {
                if ($find->youtube_thumbnail) {
                    $oldPhotoPath = '/uploads/hotel/' . $find->youtube_thumbnail; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('youtube_thumbnail');
                $file_name = uploadImage($file, 'hotel', 'hotel');
                $data['youtube_thumbnail'] = $file_name;
            }
            $find->update($data);

            HotelPolicy::where('hotel_id', $find->id)->delete();
            HotelTermsStore::where('hotel_id', $find->id)->delete();
            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'hotel_gallery', 'hotel_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    HotelImageGallery::create([
                        'hotel_id'       => $find->id,
                        'image'          => $imageName,
                    ]);
                }
            }


            if (
                $request->filled('policy_title') &&
                is_array($request->get('policy_title'))
            ) {
                foreach ($request->get('policy_title') as $key => $title) {

                    // question null বা empty হলে skip
                    if (empty($title)) {
                        continue;
                    }

                    HotelPolicy::create([
                        'hotel_id'     => $find->id,
                        'title'        => $title,
                        'content'      => $request->policy_content[$key] ?? null,
                    ]);
                }
            }
            $attributes = $request->input('attributes');
            foreach ($attributes as $attribute_id => $terms) {
                foreach ($terms as $term_id) {
                    \DB::table('hotel_terms_stores')->insert([
                        'hotel_id' =>  $find->id,
                        'hotel_attribute_id' => $attribute_id,
                        'hotel_attribute_terms_id' => $term_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }


            DB::commit();
            Alert::success('Hotel Updated', 'Hotel Updated Successfully!');
            return redirect()->route('hotel.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Hotel Updated Failed', 'Some thing went wrong!');
            return redirect()->route('hotel.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("hotels.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Hotel::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
