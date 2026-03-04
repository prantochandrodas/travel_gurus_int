<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Activitie;
use App\Models\ActivitiesExclude;
use App\Models\ActivitiesFacilities;
use App\Models\ActivitiesFacilitiesStore;
use App\Models\ActivitiesFaq;
use App\Models\ActivitiesFeatureStore;
use App\Models\ActivitiesHighlights;
use App\Models\ActivitiesImageGallery;
use App\Models\ActivitiesInclude;
use App\Models\ActivitiesTransport;
use App\Models\ActivitiesTransportStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class ActivitiesController extends Controller
{
    public function index()
    {
        if (!check_access("activities.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.activities.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Activitie::orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('activities.edit', $row->id);
                    $deleteUrl = route('activities.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("activities.edit")) {
                        $editBtn = '<a href="' . route('activities.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("activities.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("activities.delete")) {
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
        if (!check_access("activities.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'title'             => 'required',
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
                $file_name = uploadImage($file, 'activities', 'activities');
                $image = $file_name;
            }
            $youtube_thumbnail = "";
            if ($request->hasFile('youtube_thumbnail')) {
                $file = $request->file('youtube_thumbnail');
                $file_name = uploadImage($file, 'activities', 'activities_youtube_thumbnail');
                $youtube_thumbnail = $file_name;
            }

            $data = Activitie::create([
                'title'             => $request->title,
                'price'             => $request->price,
                'no_of_days'        => $request->no_of_days,
                'no_of_nights'      => $request->no_of_nights,
                'max_peoples'       => $request->max_peoples,
                'label'             => $request->label,
                'content'           => $request->content,
                'youtube_thumbnail' => $youtube_thumbnail,
                'youtube_url'       => $request->youtube_url,
                'faq_title'         => $request->faq_title,
                'include_title'     => $request->include_title,
                'excludes_title'    => $request->exclude_title,
                'highlights_title'  => $request->highlights_title,
                'feature_image'     => $image,
                'status'            => 1,
            ]);

            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'activitie_gallery', 'activitie_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    ActivitiesImageGallery::create([
                        'activities_id'  => $data->id,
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

                    ActivitiesFaq::create([
                        'activities_id' => $data->id,
                        'quesation'      => $question,
                        'answer'        => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }


            if (
                $request->filled('include_item') &&
                is_array($request->get('include_item'))
            ) {
                foreach ($request->get('include_item') as $key => $include) {


                    ActivitiesInclude::create([
                        'activities_id' => $data->id,
                        'includes_item'      => $include
                    ]);
                }
            }

            if (
                $request->filled('exclude_item') &&
                is_array($request->get('exclude_item'))
            ) {
                foreach ($request->get('exclude_item') as $key => $exclude) {



                    ActivitiesExclude::create([
                        'activities_id' => $data->id,
                        'excludes_item' => $exclude
                    ]);
                }
            }

            if (
                $request->filled('highlights_item') &&
                is_array($request->get('highlights_item'))
            ) {
                foreach ($request->get('highlights_item') as $key => $heighlight) {


                    ActivitiesHighlights::create([
                        'activities_id' => $data->id,
                        'highlights_item' => $heighlight
                    ]);
                }
            }


            if (
                $request->filled('facilities') &&
                is_array($request->get('facilities'))
            ) {
                foreach ($request->get('facilities') as $key => $facilities) {

                    ActivitiesFacilitiesStore::create([
                        'activities_id' => $data->id,
                        'facility_id' => $facilities
                    ]);
                }
            }


            if (
                $request->filled('transports') &&
                is_array($request->get('transports'))
            ) {
                foreach ($request->get('transports') as $key => $transports) {

                    ActivitiesTransportStore::create([
                        'activities_id' => $data->id,
                        'transport_id' => $transports
                    ]);
                }
            }



            DB::commit();
            Alert::success('Activities Created', 'Activities Created Successfully!');
            return redirect()->route('activities.create');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Activities Generate Failed', 'Some thing went wrong!');
            return redirect()->route('activities.create');
        }
    }
    public function create()
    {
        $facilities = ActivitiesFacilities::where('status', 1)->get();
        $transports = ActivitiesTransport::where('status', 1)->get();
        return view('backend.activities.create', compact('facilities', 'transports'));
    }
    public function edit($id)
    {
        if (!check_access("activities.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data       = Activitie::findOrFail($id);
        $images     = ActivitiesImageGallery::where('activities_id', $data->id)->get();
        $faqs       = ActivitiesFaq::where('activities_id', $data->id)->get();
        $includs    = ActivitiesInclude::where('activities_id', $data->id)->get();
        $excludes   = ActivitiesExclude::where('activities_id', $data->id)->get();
        $facilities = ActivitiesFacilities::where('status', 1)->get();
        $transports = ActivitiesTransport::where('status', 1)->get();
        $storedFacilityIds  = ActivitiesFacilitiesStore::where('activities_id', $data->id)
            ->pluck('facility_id')
            ->toArray();


        $storedTransportIds = ActivitiesTransportStore::where('activities_id', $data->id)
            ->pluck('transport_id')
            ->toArray();
        $highlights = ActivitiesHighlights::where('activities_id', $data->id)->get();


        return view('backend.activities.edit', compact('data', 'images', 'faqs', 'includs', 'excludes', 'facilities', 'transports', 'highlights', 'storedFacilityIds', 'storedTransportIds'));
    }

    public function deleteImage(Request $request)
    {
        $image = ActivitiesImageGallery::find($request->id);

        if ($image) {
            // Delete image file
            $image_path = public_path('uploads/activitie_gallery/' . $image->image);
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
        if (!check_access("activities.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'title'             => 'required',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'youtube_thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'nullable|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        try {
            DB::beginTransaction();



            $find = Activitie::find($id);


            $data = [
                'title'             => $request->title,
                'label'             => $request->label,
                'content'           => $request->content,
                'youtube_url'       => $request->youtube_url,
                'faq_title'         => $request->faq_title,
                'include_title'     => $request->include_title,
                'excludes_title'    => $request->exclude_title,
                'highlights_title'  => $request->highlights_title,

            ];





            if ($request->hasFile('youtube_thumbnail')) {
                if ($find->youtube_thumbnail) {
                    $oldPhotoPath = '/uploads/activities/' . $find->youtube_thumbnail; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('youtube_thumbnail');
                $file_name = uploadImage($file, 'activities', 'activities_youtube_thumbnail');
                $data['youtube_thumbnail'] = $file_name;
            }
            if ($request->hasFile('feature_image')) {
                if ($find->feature_image) {
                    $oldPhotoPath = '/uploads/activities/' . $find->feature_image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'activities', 'activities');
                $data['feature_image'] = $file_name;
            }


            $find->update($data);



            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'activitie_gallery', 'activitie_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    ActivitiesImageGallery::create([
                        'activities_id'  => $find->id,
                        'image'          => $imageName,
                    ]);
                }
            }
            ActivitiesFaq::where('activities_id', $find->id)->delete();
            ActivitiesInclude::where('activities_id', $find->id)->delete();
            ActivitiesExclude::where('activities_id', $find->id)->delete();
            ActivitiesHighlights::where('activities_id', $find->id)->delete();
            ActivitiesTransportStore::where('activities_id', $find->id)->delete();
            ActivitiesFacilitiesStore::where('activities_id', $find->id)->delete();

            if (
                $request->filled('faq_qusation') &&
                is_array($request->get('faq_qusation'))
            ) {
                foreach ($request->get('faq_qusation') as $key => $question) {

                    // question null বা empty হলে skip
                    if (empty($question)) {
                        continue;
                    }

                    ActivitiesFaq::create([
                        'activities_id' => $find->id,
                        'quesation'      => $question,
                        'answer'        => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }
            if (
                $request->filled('include_item') &&
                is_array($request->get('include_item'))
            ) {
                foreach ($request->get('include_item') as $key => $include) {


                    ActivitiesInclude::create([
                        'activities_id' => $find->id,
                        'includes_item'      => $include
                    ]);
                }
            }

            if (
                $request->filled('exclude_item') &&
                is_array($request->get('exclude_item'))
            ) {
                foreach ($request->get('exclude_item') as $key => $exclude) {



                    ActivitiesExclude::create([
                        'activities_id' => $find->id,
                        'excludes_item' => $exclude
                    ]);
                }
            }

            if (
                $request->filled('highlights_item') &&
                is_array($request->get('highlights_item'))
            ) {
                foreach ($request->get('highlights_item') as $key => $heighlight) {


                    ActivitiesHighlights::create([
                        'activities_id' => $find->id,
                        'highlights_item' => $heighlight
                    ]);
                }
            }


            if (
                $request->filled('facilities') &&
                is_array($request->get('facilities'))
            ) {
                foreach ($request->get('facilities') as $key => $facilities) {

                    ActivitiesFacilitiesStore::create([
                        'activities_id' => $find->id,
                        'facility_id' => $facilities
                    ]);
                }
            }


            if (
                $request->filled('transports') &&
                is_array($request->get('transports'))
            ) {
                foreach ($request->get('transports') as $key => $transports) {

                    ActivitiesTransportStore::create([
                        'activities_id' => $find->id,
                        'transport_id' => $transports
                    ]);
                }
            }


            DB::commit();
            Alert::success('Activities Updated', 'ctivities Update Updated Successfully!');
            return redirect()->route('activities.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Activities Updated Failed', 'Some thing went wrong!');
            return redirect()->route('activities.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("activities.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Activitie::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}