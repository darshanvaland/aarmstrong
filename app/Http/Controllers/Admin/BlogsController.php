<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Blogs;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Str;
use DataTables; 
class BlogsController extends Controller
{
    public function index(){
        return view('admin.blogs.index');
    }

    public function createBlogs(){
        return view('admin.blogs.create');
    }

public function BlogsStore(Request $request)
{
    // Step 1: Validation
    $validator = Validator::make($request->all(), [
        'title'               => 'required|string',
        'short_description'   => 'required|string',
        'detail_description'  => 'required|string',
        'conclusion'          => 'nullable|string',
        'date'                => 'required|date',
        'url'                 => 'required|string',
        'front_image'         => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
        'detail_image'        => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
        'cta_image'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        'status'              => 'required|in:Active,In-Active',
    ]);

    if ($validator->fails()) {
        return redirect()->back()
            ->withErrors($validator)
            ->withInput()
            ->with('error', 'Please fix the validation errors.');
    }
    try {
        $frontImagePath = null;
        $detailImagePath = null;

        $uploadPath = public_path('admin/blogs/');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Step 2: Handle front_image upload
        if ($request->hasFile('front_image')) {
            $frontImage = $request->file('front_image');
            $frontName = \Str::slug(pathinfo($frontImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $frontImage->getClientOriginalExtension();
            $frontSavePath = $uploadPath . $frontName;

            if ($request->has('compress')) {
                $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                $image = $manager->read($frontImage->getRealPath());
                $image->toJpeg(75)->save($frontSavePath);
            } else {
                $frontImage->move($uploadPath, $frontName);
            }

            $frontImagePath = 'public/admin/blogs/' . $frontName;
        }

        // Step 3: Handle detail_image upload
        if ($request->hasFile('detail_image')) {
            $detailImage = $request->file('detail_image');
            $detailName = \Str::slug(pathinfo($detailImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $detailImage->getClientOriginalExtension();
            $detailSavePath = $uploadPath . $detailName;

            if ($request->has('compress')) {
                $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                $image = $manager->read($detailImage->getRealPath());
                $image->toJpeg(75)->save($detailSavePath);
            } else {
                $detailImage->move($uploadPath, $detailName);
            }

            $detailImagePath = 'public/admin/blogs/' . $detailName;
        }

        // Step X: Handle cta_image upload
        if ($request->hasFile('cta_image')) {
            $ctaImage = $request->file('cta_image');
            $ctaName = \Str::slug(pathinfo($ctaImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $ctaImage->getClientOriginalExtension();
            $ctaSavePath = $uploadPath . $ctaName;

            if ($request->has('compress')) {
                $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
                $image = $manager->read($ctaImage->getRealPath());
                $image->toJpeg(75)->save($ctaSavePath);
            } else {
                $ctaImage->move($uploadPath, $ctaName);
            }

            $ctaImagePath = 'public/admin/blogs/' . $ctaName;
        }

        // Step 4: Store in DB
        Blogs::create([
            'title'              => $request->title,
            'short_description'  => $request->short_description,
            'conclusion'         => $request->conclusion,
            'detail_description' => $request->detail_description,
            'date'               => date('Y-m-d', strtotime($request->input('date'))),
            'url'                => $request->url,
            'status'             => $request->status ?? 'Active',
            'front_image'        => $frontImagePath,
            'detail_image'       => $detailImagePath,
            'cta_image'          => $ctaImagePath,
            'meta_title'         => $request->get('meta_title'),
            'meta_description'         => $request->get('meta_description'),
        ]); 
        return redirect()->route('blogs')->with('success', 'Blogs created successfully!');
    } catch (\Exception $e) {
        \Log::error('BlogsStore error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Failed to create blogs: ' . $e->getMessage());
    }
}

    public function getBlogsData()
    {
       $blogs = Blogs::whereNull('deleted_at')->get();
         
        return DataTables::of($blogs)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                
                $editUrl = route('blogs.edit', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-outline-primary btn-sm">
                        <i class="icofont-edit"></i>
                    </a>
                    <button type="button" class="btn btn-outline-danger btn-sm delete_blogs" data-id="' . $row->id . '">
                        <i class="icofont-ui-delete"></i>
                    </button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    public function EditBlogs($id){
        $blogs = Blogs::find($id);
        return view('admin.blogs.edit',compact('blogs'));
    }

    public function DestoryBlogs($id){
        $blogs = Blogs::find($id);
        if(empty($blogs)){
            return response()->json([
                'result' => false,
                "message" => "Product Not Found."
            ]);
        }
        $blogs->delete();
        return response()->json([
            'result' => true,
            'message' => "Data Deleted."
        ]);
    }


    // public function UpdateBlogs(Request $request, $id)
    // {
    //     dd($request->all());
    //     // Step 1: Validation
    //     $validator = Validator::make($request->all(), [
    //         'title'               => 'required|string',
    //         'short_description'   => 'required|string',
    //         'detail_description'  => 'required|string',
    //         'conclusion'          => 'required|string',
    //         'date'                => 'required',
    //         'url'                 => 'required|string',
    //         'front_image'         => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
    //         'detail_image'        => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
    //         'cta_image'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
    //         'status'              => 'required|in:Active,In-Active',
    //     ]);

    //     if ($validator->fails()) {
    //         return 1;
    //         return redirect()->back()
    //             ->withErrors($validator)
    //             ->withInput()
    //             ->with('error', 'Please fix the validation errors.');
    //     }
    //     return 2;
    //     try {
    //         // Step 2: Find existing record
    //         $blogs = Blogs::findOrFail($id);

    //         $frontImagePath = $blogs->front_image;
    //         $detailImagePath = $blogs->detail_image;

    //         $uploadPath = public_path('admin/blogs/');
    //         if (!file_exists($uploadPath)) {
    //             mkdir($uploadPath, 0755, true);
    //         }

    //         // Step 3: Handle front_image upload
    //         if ($request->hasFile('front_image')) {
    //             // Delete old image
    //             if ($frontImagePath && file_exists(public_path(str_replace('public/', '', $frontImagePath)))) {
    //                 unlink(public_path(str_replace('public/', '', $frontImagePath)));
    //             }

    //             $frontImage = $request->file('front_image');
    //             $frontName = \Str::slug(pathinfo($frontImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $frontImage->getClientOriginalExtension();
    //             $frontSavePath = $uploadPath . $frontName;

    //             if ($request->has('compress')) {
    //                 $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    //                 $image = $manager->read($frontImage->getRealPath());
    //                 $image->toJpeg(75)->save($frontSavePath);
    //             } else {
    //                 $frontImage->move($uploadPath, $frontName);
    //             }

    //             $frontImagePath = 'public/admin/blogs/' . $frontName;
    //         }

    //         // Step 4: Handle cta_image upload
    //         if ($request->hasFile('detail_image')) {
    //             // Delete old image
    //             if ($detailImagePath && file_exists(public_path(str_replace('public/', '', $detailImagePath)))) {
    //                 unlink(public_path(str_replace('public/', '', $detailImagePath)));
    //             }

    //             $detailImage = $request->file('detail_image');
    //             $detailName = \Str::slug(pathinfo($detailImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $detailImage->getClientOriginalExtension();
    //             $detailSavePath = $uploadPath . $detailName;

    //             if ($request->has('compress')) {
    //                 $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    //                 $image = $manager->read($detailImage->getRealPath());
    //                 $image->toJpeg(75)->save($detailSavePath);
    //             } else {
    //                 $detailImage->move($uploadPath, $detailName);
    //             }

    //             $detailImagePath = 'public/admin/blogs/' . $detailName;
    //         }

    //         if ($request->hasFile('cta_image')) {
    //             // Delete old image if exists
    //             if ($ctaImagePath && file_exists(public_path(str_replace('public/', '', $ctaImagePath)))) {
    //                 unlink(public_path(str_replace('public/', '', $ctaImagePath)));
    //             }

    //             $ctaImage = $request->file('cta_image');
    //             $ctaName = \Str::slug(pathinfo($ctaImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $ctaImage->getClientOriginalExtension();
    //             $ctaSavePath = $uploadPath . $ctaName;

    //             if ($request->has('compress')) {
    //                 $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    //                 $image = $manager->read($ctaImage->getRealPath());
    //                 $image->toJpeg(75)->save($ctaSavePath);
    //             } else {
    //                 $ctaImage->move($uploadPath, $ctaName);
    //             }

    //             $ctaImagePath = 'public/admin/blogs/' . $ctaName;
    //         }
    //         // Step 5: Update in DB
    //         $blogs->update([
    //             'title'              => $request->title,
    //             'short_description'  => $request->short_description,
    //             'detail_description' => $request->detail_description,
    //             'conclusion'         => $request->conclusion,
    //             'date'               => date('Y-m-d', strtotime($request->input('date'))),
    //             'url'                => $request->url,
    //             'status'             => $request->status ?? 'Active',
    //             'front_image'        => $frontImagePath,
    //             'detail_image'       => $detailImagePath,
    //             'cta_image'          => $ctaImagePath
    //         ]);
    //         return redirect()->route('blogs')->with('success', 'Blogs updated successfully!');
    //     } catch (\Exception $e) {
    //         \Log::error('BlogsUpdate error: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'Failed to update blogs: ' . $e->getMessage());
    //     }
    // }

    public function UpdateBlogs(Request $request, $id)
    {
        // Step 1: Validation
        $validator = Validator::make($request->all(), [
            'title'               => 'required|string',
            'date'                => 'required|date',
            'url'                 => 'required|string',
            'front_image'         => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'detail_image'        => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'cta_image'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'status'              => 'required|in:Active,In-Active',
            'short_description'       => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // remove all HTML tags and whitespace
                    $plainText = trim(strip_tags($value));
                    if ($plainText === '') {
                        $fail("Short Description cannot be blank.");
                    }
                },
            ],
            'detail_description'       => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    // remove all HTML tags and whitespace
                    $plainText = trim(strip_tags($value));
                    if ($plainText === '') {
                        $fail("Description cannot be blank.");
                    }
                },
            ],
            'conclusion'       => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    // remove all HTML tags and whitespace
                    $plainText = trim(strip_tags($value));
                    if ($plainText === '') {
                        $fail("Conclusion cannot be blank.");
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the validation errors.');
        }

        try {
            // Step 2: Find existing record
            $blogs = Blogs::findOrFail($id);

            $frontImagePath  = $blogs->front_image;
            $detailImagePath = $blogs->detail_image;
            $ctaImagePath    = $blogs->cta_image; // ✅ FIX

            $uploadPath = public_path('admin/blogs/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Step 3: Handle front_image upload
            if ($request->hasFile('front_image')) {
                if ($frontImagePath && file_exists(public_path(str_replace('public/', '', $frontImagePath)))) {
                    unlink(public_path(str_replace('public/', '', $frontImagePath)));
                }

                $frontImage = $request->file('front_image');
                $frontName = \Str::slug(pathinfo($frontImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $frontImage->getClientOriginalExtension();
                $frontImage->move($uploadPath, $frontName);

                $frontImagePath = 'public/admin/blogs/' . $frontName;
            }

            // Step 4: Handle detail_image upload
            if ($request->hasFile('detail_image')) {
                if ($detailImagePath && file_exists(public_path(str_replace('public/', '', $detailImagePath)))) {
                    unlink(public_path(str_replace('public/', '', $detailImagePath)));
                }

                $detailImage = $request->file('detail_image');
                $detailName = \Str::slug(pathinfo($detailImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $detailImage->getClientOriginalExtension();
                $detailImage->move($uploadPath, $detailName);

                $detailImagePath = 'public/admin/blogs/' . $detailName;
            }

            // Step 5: Handle cta_image upload
            if ($request->hasFile('cta_image')) {
                if ($ctaImagePath && file_exists(public_path(str_replace('public/', '', $ctaImagePath)))) {
                    unlink(public_path(str_replace('public/', '', $ctaImagePath)));
                }

                $ctaImage = $request->file('cta_image');
                $ctaName = \Str::slug(pathinfo($ctaImage->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . uniqid() . '.' . $ctaImage->getClientOriginalExtension();
                $ctaImage->move($uploadPath, $ctaName);

                $ctaImagePath = 'public/admin/blogs/' . $ctaName;
            }

            // Step 6: Update in DB
            $blogs->update([
                'title'              => $request->title,
                'short_description'  => $request->short_description,
                'detail_description' => $request->detail_description,
                'conclusion'         => $request->conclusion,
                'date'               => $request->date, // simplified
                'url'                => $request->url,
                'status'             => $request->status ?? 'Active',
                'front_image'        => $frontImagePath,
                'detail_image'       => $detailImagePath,
                'cta_image'          => $ctaImagePath,
                'meta_title'         => $request->get('meta_title'),
                'meta_description'   => $request->get('meta_description'),
            ]);

            return redirect()->route('blogs')->with('success', 'Blogs updated successfully!');
        } catch (\Exception $e) {
            \Log::error('BlogsUpdate error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update blogs: ' . $e->getMessage());
        }
    }


}
