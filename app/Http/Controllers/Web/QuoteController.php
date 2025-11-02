<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quote;

use App\Mail\SendContactMailToUser;
use App\Mail\SendContactMailToAdmin;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
class QuoteController extends Controller
{
    
    public function store(Request $request)
    { 
        // $request->validate([
        //     'name'         => 'required|string|max:255',
        //     'company_name' => 'required|string|max:255',
        //     'contact'      => 'required|digits_between:10,20',
        //     'email'        => 'required|email',
        //     'message'      => 'required|string',
        // ]);
        // Honeypot check
        if (!empty($request->website_url)) {
            return back()->with('error', 'Invalid form submission.');
        }
        $quate = Quote::create([
            'name'         => $request->name,
            'company_name' => $request->company_name, 
            'contact'      => $request->contact,
            'email'        => $request->email,
            'message'      => $request->message,
        ]);
        $find_category = $find_category ?? null; 
         $sheetData = [
            'form_type'=>'Header Form',
            'name' => $request->name ?? $request->fullname ?? '',
            'company_name' => $request->company_name ?? '', 
            'contact' => $request->contact ?? $request->phone ?? '',
            'email' => $request->email ?? '',
            'product_name' => $find_category->product_name ?? '',
            'message' => $request->message ?? '',
            'date' => Carbon::now()->format('d/m/Y H:i:s')
        ];
        // Redirect to contact route with success message
        try { 
            Mail::to($request->email)->send(new SendContactMailToUser());    
 
            Mail::to('sales@armstrongex.com')
            ->send(new SendContactMailToAdmin($quate));
            // return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
        }catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            // return back()->with('error', 'Failed to send the email. Please try again later.');
        }
        $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json'
                ])
                ->post('https://script.google.com/macros/s/AKfycbxnMJSN6Lk7ejJTqpUXFCXIIMKo5oxk4GcbcXn-nvALvAFE4dl9IrGnCTboVJ1V_2DZ/exec', $sheetData);
 
            // Check response
            if ($response->successful()) {
                $responseData = $response->json();
                if (isset($responseData['status']) && $responseData['status'] === 'success') {
                    Log::info('Data successfully sent to Google Sheets', [
                        'email' => $request->email,
                        'response' => $responseData
                    ]);
                                return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
 
                } else {
                    Log::warning('Google Sheets API returned error', [
                        'response' => $responseData,
                        'email' => $request->email
                    ]);
                    return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
 
                }
            } else {
                Log::error('Google Sheets API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'email' => $request->email
                ]);
                    return redirect()->route('thankyou')->with('success', 'Your message has been sent successfully.');
 
            }
    }
}
