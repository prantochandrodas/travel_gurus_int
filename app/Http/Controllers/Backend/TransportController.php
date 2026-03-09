<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\Transport;
use App\Models\TransportFaq;
use App\Models\TransportGallery;
use App\Models\TransportsAttributes;
use App\Models\TransportTermStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\Mailer\Transport\Transports;
use Yajra\DataTables\DataTables;

class TransportController extends Controller
{
    public function index()
    {
        if (!check_access("transport.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.transport.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Transport::with('country')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('location', function ($row) {
                    return $row->country ? $row->country->name : '';
                })
                ->editColumn('destination', function ($row) {
                    return $row->destination . ' (km)';
                })

                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('transport.edit', $row->id);
                    $deleteUrl = route('transport.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("transport.edit")) {
                        $editBtn = '<a href="' . route('transport.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("transport.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("transport.delete")) {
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
                ->rawColumns(['action', 'status', 'location', 'destination'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("transport.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'title'              => 'required',
            'country_id'        => 'required|exists:countries,id',
            'feature_image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'nullable|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('feature_image')) {
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'transport', 'transport');
                $image = $file_name;
            }


            $transport =   Transport::create([
                'title'              => $request->title,
                'price'              => $request->price,
                'content'           => $request->content,
                'youtube_url'          => $request->youtube_url,
                'advance_reservations'         => $request->advance_reservations,
                'stay_requirments'         => $request->stay_requirments,
                'destination'         => $request->destination,
                'faq_title'         => $request->faq_title,
                'address'           => $request->address,
                'country_id'        => $request->country_id,
                'state_id'          => $request->state_id,
                'city_id'           => $request->city_id,
                'zip_postal_code'   => $request->zip_postal_code,
                'latitude'          => $request->latitude,
                'longitude'         => $request->longitude,
                'feature_image'     => $image,
                'status'            => 1,
            ]);

            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'transport_gallery', 'transport_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    TransportGallery::create([
                        'transport_id'       => $transport->id,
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

                    TransportFaq::create([
                        'transport_id' => $transport->id,
                        'quesation'      => $question,
                        'answer'        => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }

            $attributes = $request->input('attributes');
            foreach ($attributes as $attribute_id => $terms) {
                foreach ($terms as $term_id) {
                    \DB::table('transport_term_stores')->insert([
                        'transport_id' =>  $transport->id,
                        'transport_attribute_id' => $attribute_id,
                        'transport_attribute_terms_id' => $term_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            DB::commit();
            Alert::success('Transport Created', 'Transport Created Successfully!');
            return redirect()->route('transport.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Transport Generate Failed', 'Some thing went wrong!' . $e->getMessage());
            return redirect()->route('transport.index');
        }
    }
    public function create()
    {
        $countries = Country::where('status', 1)->get();

        $attributes = TransportsAttributes::with('terms')->get();
        return view('backend.transport.create', compact('countries', 'attributes'));
    }
    public function edit($id)
    {
        if (!check_access("transport.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Transport::findOrFail($id);

        $countries = Country::where('status', 1)->get();

        $attributes = TransportsAttributes::with('terms')->get();

        // already selected term ids
        $selectedTerms = \DB::table('transport_term_stores')
            ->where('transport_id', $id)
            ->pluck('transport_attribute_terms_id')
            ->toArray();
        $states = State::where('country_id', $data->country_id)->where('status', 1)->get();
        $cities = City::where('country_id', $data->country_id)->where('status', 1)->get();
        $faqs = TransportFaq::where('transport_id', $data->id)->get();
        $images = TransportGallery::where('transport_id', $data->id)->get();
        return view('backend.transport.edit', compact(
            'data',
            'countries',
            'attributes',
            'selectedTerms',
            'faqs',
            'states',
            'images',
            'cities',
        ));
    }

    public function deleteImage(Request $request)
    {
        $image = TransportGallery::find($request->id);

        if ($image) {
            // Delete image file
            $image_path = public_path('uploads/transport/' . $image->image);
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
        if (!check_access("transport.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'title'              => 'required',
            'country_id'        => 'required|exists:countries,id',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'image'             => 'nullable|array', // 'image' must be an array
            'image.*'           => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $find = Transport::find($id);
            $data = [
                'title'              => $request->title,
                'price'              => $request->price,
                'content'           => $request->content,
                'youtube_url'          => $request->youtube_url,
                'advance_reservations'         => $request->advance_reservations,
                'stay_requirments'         => $request->stay_requirments,
                'destination'         => $request->destination,
                'faq_title'         => $request->faq_title,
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
                    $oldPhotoPath = '/uploads/transport/' . $find->feature_image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'transport', 'transport');
                $data['feature_image'] = $file_name;
            }


            $find->update($data);

            TransportFaq::where('transport_id', $find->id)->delete();
            TransportTermStore::where('transport_id', $find->id)->delete();

            if ($request->hasFile('image')) {
                foreach ($request->file('image') as $file) {
                    $imageName = uploadImage($file, 'transport_gallery', 'transport_gallery');

                    // Assuming you have a DestinationImage model with destination_id
                    TransportGallery::create([
                        'transport_id'       => $find->id,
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

                    TransportFaq::create([
                        'transport_id'       => $find->id,
                        'quesation'     => $question,
                        'answer'        => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }



            $attributes = $request->input('attributes');
            foreach ($attributes as $attribute_id => $terms) {
                foreach ($terms as $term_id) {
                    \DB::table('transport_term_stores')->insert([
                        'transport_id' =>  $find->id,
                        'transport_attribute_id' => $attribute_id,
                        'transport_attribute_terms_id' => $term_id,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }


            DB::commit();
            Alert::success('Transport Updated', 'Transport Updated Successfully!');
            return redirect()->route('transport.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Transport Updated Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('transport.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("transport.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Transport::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
