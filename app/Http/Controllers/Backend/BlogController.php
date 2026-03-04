<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\DataTables;

class BlogController extends Controller
{
    public function index()
    {
        if (!check_access("blog.list")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        return view('backend.blog.index');
    }


    public function getdata(Request $request)
    {
        if ($request->ajax()) {
            $data = Blog::with('category')->orderBy('created_at', 'desc')->get();
            return DataTables::of($data)
                ->editColumn('status', function ($row) {
                    return $row->status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('category', function ($row) {
                    return $row->category ? $row->category->name : '';
                })

                ->addColumn('action', function ($row) {
                    $deleteBtn = '';
                    $editBtn = '';
                    $action = '';
                    $toggleIcon = '';
                    $editUrl = route('blog.edit', $row->id);
                    $deleteUrl = route('blog.distroy', $row->id);
                    $csrfToken = csrf_field();
                    $method = method_field('DELETE');
                    if (check_access("blog.edit")) {
                        $editBtn = '<a href="' . route('blog.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>';
                    }

                    if (check_access("blog.status")) {
                        // Status Toggle Icon Button
                        $toggleIcon = $row->status
                            ? '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-danger ms-1"><i class="fa-solid fa-arrow-down"></i></button>'  // Active: Show red "disable" icon
                            : '<button data-id="' . $row->id . '" class="toggle-status btn btn-sm btn-success ms-1"><i class="fa-solid fa-arrow-up"></i></button>'; // Inactive: Show green "enable" icon
                    }
                    $toggleBtn =  $toggleIcon;
                    if (check_access("blog.delete")) {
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
                        . $editBtn  . $toggleBtn .  $deleteBtn  .
                        '</div>';
                })
                ->rawColumns(['action', 'status', 'category'])
                ->make(true);
        }
    }
    public function store(Request $request)
    {
        if (!check_access("blog.create")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'title'             => 'required',
            'category_id'       => 'required|exists:blog_categories,id',
            'date'              => 'required',
            'image'             => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $image = "";
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = uploadImage($file, 'blog', 'blog');
                $image = $file_name;
            }
            $title = $request->input('title');
            $slug = Str::slug($title); // Convert name to slug
            $originalSlug = $slug;
            $count = 1;
            while (Blog::where('slug', $slug)->exists()) {
                $slug = $originalSlug . $count;
                $count++;
            }
            Blog::create([
                'category_id'       => $request->category_id,
                'title'             => $request->title,
                'long_description'  => $request->long_description,
                'date'              => $request->date,
                'slug'              => $slug,
                'image'             => $image,
                'status'            => 1,
            ]);




            DB::commit();
            Alert::success('Blog Created', 'Blog Created Successfully!');
            return redirect()->route('blog.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Blog Generate Failed', 'Some thing went wrong!' . $e);
            return redirect()->route('blog.index');
        }
    }
    public function create()
    {
        $categories = BlogCategory::where('status', 1)->get();
        return view('backend.blog.create', compact('categories'));
    }
    public function edit($id)
    {
        if (!check_access("blog.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Blog::findOrFail($id);
        $categories = BlogCategory::where('status', 1)->get();

        return view('backend.blog.edit', compact('data', 'categories'));
    }




    public function update(Request $request, $id)
    {
        if (!check_access("blog.edit")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }

        $request->validate([
            'title'             => 'required',
            'category_id'       => 'required|exists:blog_categories,id',
            'date'              => 'required',
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        try {
            DB::beginTransaction();



            $find = Blog::find($id);





            $data = [
                'category_id'       => $request->category_id,
                'title'             => $request->title,
                'long_description'  => $request->long_description,
                'date'              => $request->date,
            ];
            if ($request->input('title') !== $find->title) {
                $title = $request->input('title');
                $slug = Str::slug($title); // Convert name to slug
                $originalSlug = $slug;
                $count = 1;
                while (Blog::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . $count;
                    $count++;
                }
                $data += [
                    'slug' => $slug,
                ];
            }
            if ($request->hasFile('image')) {
                if ($find->image) {
                    $oldPhotoPath = '/uploads/blog/' . $find->image; // Adjust path based on your setup
                    if (file_exists(public_path($oldPhotoPath))) {
                        unlink(public_path($oldPhotoPath));
                    }
                }
                // Upload new photo
                $file = $request->file('image');
                $file_name = uploadImage($file, 'blog', 'blog');
                $data['image'] = $file_name;
            }
            $find->update($data);

            DB::commit();
            Alert::success('Blog Created', 'Blog Created Successfully!');
            return redirect()->route('blog.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Blog Generate Failed', 'Some thing went wrong!');
            return redirect()->route('blog.index');
        }
    }

    public function distroy($id)
    {

        $find = Blog::find($id);

        if ($find->image != null) {
            $imagePath = public_path('uploads/blog/' . $find->image);
            if (file_exists($imagePath)) {
                unlink($imagePath); // Delete the image file
            }
        }

        $find->delete();
        Alert::success('Success', 'Data deleted Successful!');
        return  redirect()->route('blog.index');
    }


    public function toggleStatus(Request $request)
    {
        if (!check_access("blog.status")) {
            Alert::error('Error', "You don't have permission!");
            return redirect()->route('admin.dashboard');
        }
        $data = Blog::find($request->id);
        if ($data) {
            $data->status = !$data->status;
            $data->save();
            return response()->json(['success' => true, 'status' => $data->status]);
        }
        return response()->json(['success' => false], 404);
    }
}
