<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HowItWork;
use App\Models\HomeSlider;
use App\Models\Client;
use App\Models\Blogs;
use App\Models\ProductCategory;
use App\Models\ProductEnquiry;
use App\Models\LandingQuote;
use Intervention\Image\ImageManager;
use App\Mail\SendProductInQMailToAdmin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Mail\SendProductInQMailToUser;
use App\Models\Milestone;
use App\Models\AboutUsSlider;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\Event;
use App\Models\OurFacility;
use App\Models\InfrastructureSlider;
use App\Models\Certificate;
use App\Models\LifeArmstrong;
use App\Models\ResearchDevelopmentSlider;
use App\Models\ProductMaster;

class HomeController extends Controller
{
    public function index()
    {    
        $metatitle = "Machinery and spare parts Manufacturer for PP industry";
        $metadescription = "From advanced weaving and needle loom machines to high-speed finishing equipment & spare parts, Armstrong delivers high-quality industrial machinery.";
        $steps = HowItWork::orderBy('id','desc')->where('status','Active')->get();
        $homesliders = HomeSlider::orderBy('id','asc')->where('status','Active')->select('id','image')->get();
        $clientsays = Client::orderBy('id','asc')->where('status','Active')->get();
        $blogs = Blogs::orderBy('id','desc')->where('status','Active')->get();
        $category = ProductCategory::with('products')->where('status', 'Active')->get();
        return view('front.dashboard',compact('metatitle','metadescription','steps','homesliders','clientsays','blogs','category'));
    }
    
        public function about()
    {
        $metatitle="About Us | Armstrong";
        $metadescription="With over 43 years of experience, Armstrong is a trusted manufacturer and exporter of finishing machinery & spare parts for PP/FIBC and woven-sack industries.";
        $milestones = Milestone::orderBy('id','asc')->where('status','Active')->get();
        $aboutsliders = AboutUsSlider::where('status','Active')->get();
        $homesliders = HomeSlider::orderBy('id','asc')->where('status','Active')->select('id','image')->get();
        return view('front.about',compact('metatitle','metadescription','milestones','aboutsliders' , 'homesliders'));
    }
    
    public function events()
    {    
        $metatitle = "Events & Exhibitions | Armstrong";
        $metadescription = "At Armstrong, every event is a chance to engage, celebrate, & make a difference. We have participated in 20 worldwide exhibitions in Brazil, Germany, and more.";
        Event::where('status', 'Active')->where('type', 'upcoming')->whereDate('end_date', '<', now())->update(['type' => 'past']);
        $upcomingevents = Event::where('status','Active')->orderBy('id','desc')->where('type','upcoming')->get();
        $pastevents = Event::where('status','Active')->orderBy('end_date', 'desc')->orderBy('id','desc')->where('type','past')->get();
        return view('front.event',compact('metatitle','metadescription','upcomingevents','pastevents'));
    }
    
    public function certificate()
    {
        $metatitle="Our Certifications | Armstrong";
        $metadescription="At Armstrong, certifications reflect more than compliance and showcase our commitment to global quality standards, reliability, and customer trust.";
        $certificates = Certificate::orderBy('id','asc')->where('status','Active')->get();
        return view('front.certificate',compact('metatitle','metadescription','certificates'));
    }
    
    public function productlist()
    {    
        $metatitle = "Check Out Our Product Categories | Armstrong";
        $metadescription = "Explore our product lists at Armstrong like FIBC Machines, Woven Sack Machines, Sewing Machines, Mulch Film Punching Machine, Bag Closing Machines & many more.";
        $category = ProductCategory::with('products')->where('status', 'Active')->get();
        return view('front.product-list',compact('metatitle','metadescription','category'));
    }
    
    
    
    public function privacypolicy()
    {    
        $metatitle = "Our Privacy Policy | Armstrong";
        $metadescription = "We are committed to protecting the privacy of our users and have taken all necessary measures in line with the best industry practice to protect the confidentiality of our users.";
        return view('front.privacy-policy',compact('metatitle','metadescription'));
    }
    public function termsandcondition()
    {    
        $metatitle = "Our Terms & Conditions | Armstrong";
        $metadescription = "Welcome to Armstrong’s official website. By accessing, browsing, or using this website, you agree to be bound by these Terms and Conditions.";
        return view('front.term-condition',compact('metatitle','metadescription'));
    }
    public function thankyou()
    {    
        $metatitle = "";
        $metadescription = "";
        return view('front.thank-you',compact('metatitle','metadescription'));
    }
    public function thankyouwidewidth()
    {    
        $metatitle = "";
        $metadescription = "";
        return view('front.thankyouwidewidth',compact('metatitle','metadescription'));
    }
    
//   public function productenquirystore(Request $request)
//     {
//         $request->validate([
//             'name'         => 'required|string|max:255',
//             'product_name' => 'required|string|max:255',
//             'company_name' => 'required|string|max:255',
//             'contact'      => 'required|digits_between:10,15',
//             'email'        => 'required|email',
//         ]); 

//          $produt_url =  $request->original_product_url;
//         $find_category = null;
//         if($produt_url){
//             $find_category = ProductMaster::where('url', $produt_url)->first();
//         }else{
//             $find_category = ProductMaster::where('product_name', $request->product_name)->first();
//         }   
//         $product_inquiry = ProductEnquiry::create([
//             'name'         => $request->name,
//             'company_name' => $request->company_name,
//             'product_name' => $find_category->product_name,
//             'contact'      => $request->contact,
//             'email'        => $request->email,
//             'message'      => $request->message,
            
//         ]);

//         if ($find_category) {
//             // Get the category using the category_id from ProductMaster
//             $find_category_name = ProductCategory::where('id', $find_category->category_id)->first();

//             if ($find_category_name) {
//                 // Map each individual category name to its email
//                 $adminEmails = [
//                     'Woven Sack'  => 'inquiry@armstrongex.com',
//                     'Needle Loom' => 'inquiry@armstrongex.com',
//                     'FIBC'         => 'sales@armstrongex.com',
//                     'Mulch'        => 'sales@armstrongex.com',
//                     'Lumber'       => 'sales@armstrongex.com',
//                     'Bag Closing'  => 'marketing.bagclosing@armstrongex.com',
//                     'Sewing'       => 'saleswest@armstrongex.com',
//                 ];

//                 $categoryName = $find_category_name->name;

//                 // Determine the admin email based on category name 
//                 if (isset($adminEmails[$categoryName])) {
//                     $adminEmail = $adminEmails[$categoryName];
//                 } else {
//                     $adminEmail = 'inquiry@armstrongex.com'; // fallback email
//                 }

//                 try {
//                     // Send email to user
//                     Mail::to($request->email)->send(new SendProductInQMailToUser());

//                     // Send email to appropriate admin
//                     Mail::to($adminEmail)->send(new SendProductInQMailToAdmin($product_inquiry));
//                     return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
//                 } catch (\Exception $e) {
//                     Log::error('Mail sending failed: ' . $e->getMessage());
//                     return redirect()->back()->with('error', 'Failed to send email.');
//                 }
//             } else {
//                 return redirect()->back()->with('error', 'Category not found.');
//             }
//         } else {
//             return redirect()->back()->with('error', 'Product not found.');
//         }
//     }



    public function productenquirystore(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'product_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'contact'      => 'required|digits_between:10,20',
            'email'        => 'required|email',
        ]);
    
        $produt_url = $request->original_product_url;
        $find_category = $produt_url
            ? ProductMaster::where('url', $produt_url)->first()
            : ProductMaster::where('product_name', $request->product_name)->first();
    
        if (!$find_category) {
            return redirect()->back()->with('error', 'Product not found.');
        }
    
        $product_inquiry = ProductEnquiry::create([
            'name'         => $request->name,
            'company_name' => $request->company_name,
            'product_name' => $find_category->product_name,
            'contact'      => $request->contact,
            'email'        => $request->email,
            'message'      => $request->message,
        ]);
    
        $find_category_name = ProductCategory::where('id', $find_category->category_id)->first();
    
        if (!$find_category_name) {
            return redirect()->back()->with('error', 'Category not found.');
        }
    
        // Category-wise email mapping
        $adminEmails = [
            'Woven Sack'  => 'inquiry@armstrongex.com',
            'Needle Loom' => 'inquiry@armstrongex.com',
            'FIBC'        => 'sales@armstrongex.com',
            'Mulch'       => 'sales@armstrongex.com',
            'Lumber'      => 'sales@armstrongex.com',
            'Bag Closing' => 'marketing.bagclosing@armstrongex.com',
            'Sewing'      => 'saleswest@armstrongex.com',
        ];
    
        $categoryName = $find_category_name->name;
        $adminEmail = $adminEmails[$categoryName] ?? 'inquiry@armstrongex.com'; // fallback
    
        $sheetData = [
            'form_type'    => 'Product Form',
            'name'         => $request->name ?? $request->fullname ?? '',
            'company_name' => $request->company_name ?? '',
            'contact'      => $request->contact ?? $request->phone ?? '',
            'email'        => $request->email ?? '',
            'product_name' => $find_category->product_name ?? '',
            'message'      => $request->message ?? '',
            'date'         => Carbon::now()->format('d/m/Y H:i:s'),
        ];
    
        try {
            // Send emails
            Mail::to($request->email)->send(new SendProductInQMailToUser());
            Mail::to($adminEmail)->send(new SendProductInQMailToAdmin($product_inquiry));
        } catch (\Exception $e) {
            Log::error('Mail sending failed: ' . $e->getMessage());
        }
    
        // Send to Google Sheets
        $response = Http::timeout(30)
            ->withHeaders(['Content-Type' => 'application/json'])
            ->post('https://script.google.com/macros/s/AKfycbxnMJSN6Lk7ejJTqpUXFCXIIMKo5oxk4GcbcXn-nvALvAFE4dl9IrGnCTboVJ1V_2DZ/exec', $sheetData);
    
        // Optional logging for Sheets response
        if ($response->successful()) {
            Log::info('Data successfully sent to Google Sheets', [
                'email' => $request->email,
                'response' => $response->json(),
            ]);
        } else {
            Log::warning('Google Sheets API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        }
    
        // ✅ SPECIAL REDIRECT CONDITION
        if (trim($find_category->product_name) === 'The Wide-Width Flexo Printing Machine') {
            return redirect()->route('thankyouwidewidth')
                ->with('success', 'Your message has been sent successfully.');
        }
    
        // Default redirect for all other products
        return redirect()->route('thankyou')
            ->with('success', 'Your message has been sent successfully.');
    }



    // public function productenquirystore(Request $request)
    // {
    //     $request->validate([
    //         'name'         => 'required|string|max:255',
    //         'product_name' => 'required|string|max:255',
    //         'company_name' => 'required|string|max:255',
    //         'contact'      => 'required|digits_between:10,15',
    //         'email'        => 'required|email',
    //     ]);
 
    //      $produt_url =  $request->original_product_url;
    //     $find_category = null;
    //     if($produt_url){
    //         $find_category = ProductMaster::where('url', $produt_url)->first();
    //     }else{
    //         $find_category = ProductMaster::where('product_name', $request->product_name)->first();
    //     }   
    //     $product_inquiry = ProductEnquiry::create([
    //         'name'         => $request->name,
    //         'company_name' => $request->company_name,
    //         'product_name' => $find_category->product_name,
    //         'contact'      => $request->contact,
    //         'email'        => $request->email,
    //         'message'      => $request->message,
            
    //     ]);
 
    //     if ($find_category) {
    //         // Get the category using the category_id from ProductMaster
    //         $find_category_name = ProductCategory::where('id', $find_category->category_id)->first();
 
    //         if ($find_category_name) {
    //             // Map each individual category name to its email
    //             $adminEmails = [
    //                 'Woven Sack'  => 'inquiry@armstrongex.com',
    //                 'Needle Loom' => 'inquiry@armstrongex.com',
    //                 'FIBC'         => 'sales@armstrongex.com',
    //                 'Mulch'        => 'sales@armstrongex.com',
    //                 'Lumber'       => 'sales@armstrongex.com',
    //                 'Bag Closing'  => 'marketing.bagclosing@armstrongex.com',
    //                 'Sewing'       => 'saleswest@armstrongex.com',
    //             ];
 
    //             $categoryName = $find_category_name->name;
 
    //             // Determine the admin email based on category name 
    //             if (isset($adminEmails[$categoryName])) {
    //                 $adminEmail = $adminEmails[$categoryName];
    //             } else {
    //                 $adminEmail = 'inquiry@armstrongex.com'; // fallback email
    //             }
    //             $sheetData = [
    //                 'form_type'=>'Product Form',
    //                 'name' => $request->name ?? $request->fullname ?? '',
    //                 'company_name' => $request->company_name ?? '', 
    //                 'contact' => $request->contact ?? $request->phone ?? '',
    //                 'email' => $request->email ?? '',
    //                 'product_name' => $find_category->product_name ?? '',
    //                 'message' => $request->message ?? '',
    //                 'date' => Carbon::now()->format('d/m/Y H:i:s')
    //             ];
    //             try {
    //                 // Send email to user
    //                 Mail::to($request->email)->send(new SendProductInQMailToUser());
 
    //                 // Send email to appropriate admin
    //                 Mail::to($adminEmail)->send(new SendProductInQMailToAdmin($product_inquiry));
    //                 // return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
    //             } catch (\Exception $e) {
    //                 Log::error('Mail sending failed: ' . $e->getMessage());
    //                 // return redirect()->back()->with('error', 'Failed to send email.');
    //             }
    //             $response = Http::timeout(30)
    //             ->withHeaders([
    //                 'Content-Type' => 'application/json'
    //             ])
    //             ->post('https://script.google.com/macros/s/AKfycbyswmCHMz2TdxbdLWNt_Z4KcCiEiToW9j3V8iav6RdAx0SdxXWKG68zkyEUmQdEBjl6sw/exec', $sheetData);
 
    //         // Check response
    //         if ($response->successful()) {
    //             $responseData = $response->json();
    //             if (isset($responseData['status']) && $responseData['status'] === 'success') {
    //                 Log::info('Data successfully sent to Google Sheets', [
    //                     'email' => $request->email,
    //                     'response' => $responseData
    //                 ]);
    //                             return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
 
    //             } else {
    //                 Log::warning('Google Sheets API returned error', [
    //                     'response' => $responseData,
    //                     'email' => $request->email
    //                 ]);
    //                 return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
 
    //             }
    //         } else {
    //             Log::error('Google Sheets API request failed', [
    //                 'status' => $response->status(),
    //                 'body' => $response->body(),
    //                 'email' => $request->email
    //             ]);
    //                 return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
 
    //         }
    //         } else {
    //             return redirect()->back()->with('error', 'Category not found.');
    //         }
    //     } else {
    //         return redirect()->back()->with('error', 'Product not found.');
    //     }
    // }
    
    public function rDevelopment()
    {
        $metatitle="Research & Development | Armstrong";
        $metadescription="At Armstrong, our dedicated R&D team explores new technologies, prototypes smarter solutions, and refines processes to meet the changing industry needs.";
        $slider = ResearchDevelopmentSlider::orderBy('id','asc')->where('status','Active')->get();
        return view('front.research-development',compact('metatitle','metadescription','slider'));
    }
    
    public function ourInfrasturcture()
    {
        $metatitle="Our Infrastructure | Armstrong";
        $metadescription="From single-unit machines to full-line systems, our robust and scalable infrastructure helps us get you engineering solutions that reduce labor involvement";

        $infrastructureslider = InfrastructureSlider::where('status','Active')->get();
        $facilities = OurFacility::orderBy('id','asc')->where('status','Active')->get();
        return view('front.our-infrastructure',compact('metatitle','metadescription','infrastructureslider','facilities'));
    }
    public function lifearmstrong()
    {
        $metatitle="Life At Armstrong";
        $metadescription="Join our team where ambition drives action, collaboration sparks innovation, and every day brings the chance to create finishing solutions that create a powerful impact.";
        $lifearmstrong = LifeArmstrong::where('status','Active')->get();
        return view('front.life-armstrong',compact('metatitle','metadescription','lifearmstrong'));
    }
}
