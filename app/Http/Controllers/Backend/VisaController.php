<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Visa;
use App\Models\VisaCategory;
use App\Models\VisaFaq;
use App\Models\VisaRequiredDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class VisaController extends Controller
{
    public function index()
    {
        if (!check_access("visa.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.visa.index');
    }

    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Visa::with('visaCategory', 'country')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('visa_type', function ($row) {
                    return $row->visaCategory ? $row->visaCategory->name : 'N/A';
                })
                ->addColumn('country', function ($row) {
                    return $row->country ? $row->country->name : 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('visa.edit', $row->id);
                    $deleteUrl = route('visa.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("visa.edit")) {
                        $editBtn = '<a href="' . route('visa.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("visa.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("visa.delete")) {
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
                ->rawColumns(['action', 'status', 'visa_type', 'country'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("visa.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $request->validate([
            'title'             => 'required',
            'visa_category'     => 'required|exists:visa_categories,id',
            'feature_image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('feature_image')) {
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'visa', 'visa');
                $image = $file_name;
            }

            $data =   Visa::create([
                'title'             => $request->title,
                'visa_category_id'  => $request->visa_category,
                'country_id'        => $request->country_id,
                'processing_time'   => $request->processing_time,
                'maximum_stays'     => $request->maximum_stays,
                'validity'          => $request->validity,
                'visa_mode'         => $request->visa_mode,
                'cost_summary'      => $request->cost_summary,
                'feature_image'     => $image,
                'status'            => 1
            ]);

            if (
                $request->filled('faq_qusation') &&
                is_array($request->get('faq_qusation'))
            ) {
                foreach ($request->get('faq_qusation') as $key => $question) {
                    if (empty($question)) {
                        continue;
                    }

                    VisaFaq::create([
                        'visa_id'     => $data->id,
                        'quesation'   => $question,
                        'answer'      => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }

            if (
                $request->filled('required_doc') &&
                is_array($request->get('required_doc'))
            ) {
                foreach ($request->get('required_doc') as $key => $doc) {


                    VisaRequiredDocument::create([
                        'visa_id'           => $data->id,
                        'document_name'     => $doc
                    ]);
                }
            }

            DB::commit();
            Alert::success('Visa Created', 'Visa Created Successfully!');
            return redirect()->route('visa.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Visa Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('visa.index');
        }
    }
    public function create()
    {
        $visaCategories = VisaCategory::where('status', 1)->get();
        $countries = Country::where('status', 1)->get();
        return view('backend.visa.create', compact('visaCategories', 'countries'));
    }
    public function edit($id)
    {
        if (!check_access("visa.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Visa::findOrFail($id);
        $visaCategories = VisaCategory::where('status', 1)->get();
        $countries = Country::where('status', 1)->get();
        $faqs = VisaFaq::where('visa_id', $id)->get();
        $requiredDocs = VisaRequiredDocument::where('visa_id', $id)->get();


        return view('backend.visa.edit', compact('data', 'visaCategories', 'countries', 'faqs', 'requiredDocs'));
    }

    // public function deleteImage(Request $request)
    // {
    //     $image = DestinationImageGallery::find($request->id);

    //     if ($image) {
    //         // Delete image file
    //         $image_path = public_path('uploads/destination_gallery/' . $image->image);
    //         if (file_exists($image_path)) {
    //             unlink($image_path);
    //         }

    //         $image->delete();

    //         return response()->json(['success' => true]);
    //     }

    //     return response()->json(['success' => false]);
    // }


    public function update(Request $request, $id)
    {
        if (!check_access("visa.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'title'             => 'required',
            'visa_category'     => 'required|exists:visa_categories,id',
            'feature_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        try {
            DB::beginTransaction();



            $find = Visa::find($id);





            $data = [
                'title'             => $request->title,
                'visa_category_id'  => $request->visa_category,
                'country_id'        => $request->country_id,
                'processing_time'   => $request->processing_time,
                'maximum_stays'     => $request->maximum_stays,
                'validity'          => $request->validity,
                'visa_mode'         => $request->visa_mode,
                'cost_summary'      => $request->cost_summary,
            ];

            if ($request->hasFile('feature_image')) {
                if ($find->feature_image) {
                    $oldPhotoPath = '/uploads/visa/' . $find->feature_image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('feature_image');
                $file_name = uploadImage($file, 'visa', 'visa');
                $data['feature_image'] = $file_name;
            }




            $find->update($data);
            VisaFaq::where('visa_id', $find->id)->delete();
            VisaRequiredDocument::where('visa_id', $find->id)->delete();

            if (
                $request->filled('faq_qusation') &&
                is_array($request->get('faq_qusation'))
            ) {
                foreach ($request->get('faq_qusation') as $key => $question) {
                    if (empty($question)) {
                        continue;
                    }

                    VisaFaq::create([
                        'visa_id'     => $find->id,
                        'quesation'   => $question,
                        'answer'      => $request->faq_answer[$key] ?? null,
                    ]);
                }
            }

            if (
                $request->filled('required_doc') &&
                is_array($request->get('required_doc'))
            ) {
                foreach ($request->get('required_doc') as $key => $doc) {


                    VisaRequiredDocument::create([
                        'visa_id'           => $find->id,
                        'document_name'     => $doc
                    ]);
                }
            }

            DB::commit();
            Alert::success('Visa  Updated', 'Visa Updated Successfully!');
            return redirect()->route('visa.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Visa Update Failed', 'Some thing went wrong!');
            return redirect()->route('visa.index');
        }
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("visa.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Visa::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
