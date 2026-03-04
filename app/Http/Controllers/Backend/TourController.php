<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\Destination;
use App\Models\HotelAttributes;
use App\Models\State;
use App\Models\Tour;
use App\Models\TourAttributes;
use App\Models\TourCategory;
use App\Models\TourDestinationStore;
use App\Models\TourFaq;
use App\Models\TourGallery;
use App\Models\TourSubDestination;
use App\Models\TourTermsStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class TourController extends Controller
{
    public function index()
    {
        if (!check_access("tour.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.tour.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Tour::with(['category', 'destinations.destination'])->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '';
                })
                ->addColumn('destination', function ($row) {

                    return $row->destinations->first()?->destination->title ?? '';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('tour.edit', $row->id);
                    $deleteUrl = route('tour.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("tour.edit")) {
                        $editBtn = '<a href="' . route('tour.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("tour.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("tour.delete")) {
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
                ->rawColumns(['action', 'status', 'category', 'destination'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("tour.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'title'              => 'required',
            'category_id'        => 'required|exists:tour_categories,id',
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
                $file_name = uploadImage($file, 'tour', 'tour');
                $image = $file_name;
            }
            $youtubeThumbnail = "";
            if ($request->hasFile('youtube_thumbnail')) {
                $file = $request->file('youtube_thumbnail');
                $file_name = uploadImage($file, 'tour', 'tour');
                $youtubeThumbnail = $file_name;
            }

            $tour =   Tour::create([
                'category_id'              => $request->category_id,
                'title'              => $request->title,
                'price'       => $request->price,
                'label'              => $request->label,
                'content'           => $request->content,
                'youtube_url'       => $request->youtube_url,
                'min_people'        => $request->min_people,
                'max_people'          => $request->max_people,
                'advance_reservations'         => $request->advance_reservations,
                'cancellation'      => $request->cancellation,
                'duration'      => $request->tour_duration,
                'faq_title'      => $request->faq_title,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'latitude'          => $request->latitude,
                'longitude'         => $request->longitude,
                'feature_image'     => $image,
                'youtube_thumbnail' => $youtubeThumbnail,
                'status'            => 1,
            ]);

            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'tour_gallery', 'tour_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    TourGallery::create([
                        'tour_id'       => $tour->id,
                        'image'          => $imageName,
                    ]);
                }
            }

            if (
                $request->filled('faq_qusation') &&
                is_array($request->get('faq_qusation'))
            ) {
                foreach ($request->get('faq_qusation') as $key => $question) {

                    // question null বা empty হলে skip
                    if (empty($question)) {
                        continue;
                    }

                    TourFaq::create([
                        'tour_id' => $tour->id,
                        'quesation'      => $question,
                        'answer'        => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }
            if (
                $request->filled('destination_id') &&
                is_array($request->get('destination_id'))
            ) {
                foreach ($request->get('destination_id') as $key => $destinationId) {



                    TourDestinationStore::create([
                        'tour_id'        => $tour->id,
                        'destination_id'      => $destinationId ?? null,
                    ]);
                }
            }

            $subDestinations = json_decode($request->sub_destination, true);

            // Insert into TourSubDestination table
            if ($subDestinations) {
                foreach ($subDestinations as $sub) {
                    TourSubDestination::create([
                        'tour_id' => $tour->id,
                        'name' => $sub['value']
                    ]);
                }
            }

            $attributes = $request->input('attributes');
            foreach ($attributes as $attribute_id => $terms) {
                foreach ($terms as $term_id) {
                    \DB::table('tour_terms_stores')->insert([
                        'tour_id' =>  $tour->id,
                        'tour_attribute_id' => $attribute_id,
                        'tour_attribute_terms_id' => $term_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            DB::commit();
            Alert::success('Tour Created', 'Tour Created Successfully!');
            return redirect()->route('tour.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Tour Generate Failed', 'Some thing went wrong!' . $e->getMessage());
            return redirect()->route('tour.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();
        $categories = TourCategory::where('status', 1)->get();
        $destinations = Destination::where('status', 1)->get();
        $attributes = TourAttributes::with('terms')->get();
        return view('backend.tour.create', compact('countries', 'attributes', 'categories', 'destinations'));
    }
    public function edit($id)
    {
        if (!check_access("tour.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Tour::with(['subDestinations', 'destinations'])->findOrFail($id);

        $countries = Country::where('status', 1)->get();

        $attributes = TourAttributes::with('terms')->get();

        // already selected term ids
        $selectedTerms = \DB::table('tour_terms_stores')
            ->where('tour_id', $id)
            ->pluck('tour_attribute_terms_id')
            ->toArray();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();
        $cities = City::where('country_id', $data->country_id)->where('status', 1)->get();
        $faqs = TourFaq::where('tour_id', $data->id)->get();
        $images = TourGallery::where('tour_id', $data->id)->get();
        $categories = TourCategory::where('status', 1)->get();
        $destinations = Destination::where('status', 1)->get();
        return view('backend.tour.edit', compact(
            'data',
            'countries',
            'attributes',
            'selectedTerms',
            'faqs',
            'states',
            'images',
            'cities',
            'categories',
            'destinations'
        ));
    }

    public function deleteImage(Request $request)
    {
        $image = TourGallery::find($request->id);

        if ($image) {
            // Delete image file
            $image_path = public_path('uploads/tour/' . $image->image);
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
        if (!check_access("tour.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'title'              => 'required',
            'category_id'        => 'required|exists:tour_categories,id',
            'country_id'        => 'required|exists:countries,id',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'youtube_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'nullable|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $find = Tour::find($id);
            $data = [
                'category_id'              => $request->category_id,
                // 'destination_id'              => $request->destination_id,
                'title'              => $request->title,
                'price'       => $request->price,
                'label'              => $request->label,
                'content'           => $request->content,
                'youtube_url'       => $request->youtube_url,
                'min_people'        => $request->min_people,
                'max_people'          => $request->max_people,
                'advance_reservations'         => $request->advance_reservations,
                'cancellation'      => $request->cancellation,
                'duration'      => $request->tour_duration,
                'faq_title'      => $request->faq_title,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'latitude'          => $request->latitude,
                'longitude'         => $request->longitude,
            ];

            if ($request->hasFile('feature_image')) {
                if ($find->feature_image) {
                    $oldPhotoPath = '/uploads/tour/' . $find->feature_image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'tour', 'tour');
                $data['feature_image'] = $file_name;
            }

            if ($request->hasFile('youtube_thumbnail')) {
                if ($find->youtube_thumbnail) {
                    $oldPhotoPath = '/uploads/tour/' . $find->youtube_thumbnail; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('youtube_thumbnail');
                $file_name = uploadImage($file, 'tour', 'tour');
                $data['youtube_thumbnail'] = $file_name;
            }
            $find->update($data);

            TourFaq::where('tour_id', $find->id)->delete();
            TourSubDestination::where('tour_id', $find->id)->delete();
            TourTermsStore::where('tour_id', $find->id)->delete();
            TourDestinationStore::where('tour_id', $find->id)->delete();

            if (
                $request->filled('destination_id') &&
                is_array($request->get('destination_id'))
            ) {
                foreach ($request->get('destination_id') as $key => $destinationId) {



                    TourDestinationStore::create([
                        'tour_id'        => $find->id,
                        'destination_id'      => $destinationId ?? null,
                    ]);
                }
            }
            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'tour_gallery', 'tour_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    TourGallery::create([
                        'tour_id'       => $find->id,
                        'image'          => $imageName,
                    ]);
                }
            }

            if (
                $request->filled('faq_qusation') &&
                is_array($request->get('faq_qusation'))
            ) {
                foreach ($request->get('faq_qusation') as $key => $question) {

                    // question null বা empty হলে skip
                    if (empty($question)) {
                        continue;
                    }

                    TourFaq::create([
                        'tour_id'       => $find->id,
                        'quesation'     => $question,
                        'answer'        => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }



            $attributes = $request->input('attributes');
            foreach ($attributes as $attribute_id => $terms) {
                foreach ($terms as $term_id) {
                    \DB::table('tour_terms_stores')->insert([
                        'tour_id' =>  $find->id,
                        'tour_attribute_id' => $attribute_id,
                        'tour_attribute_terms_id' => $term_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }


            DB::commit();
            Alert::success('Hotel Updated', 'Hotel Updated Successfully!');
            return redirect()->route('tour.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Hotel Updated Failed', 'Some thing went wrong!');
            return redirect()->route('tour.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("tour.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Tour::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}