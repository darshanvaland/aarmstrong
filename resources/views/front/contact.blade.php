@include('layouts.frontheader')
<style>
    .contact .select2-container--default .select2-selection--single {
    border-radius: 0px;
    border: none;
    /*border-bottom: 1px solid #aaa;*/
}
</style>
<section class="breadcrumb_wrapper">
  <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb custom-breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"> Contact Us</li>
            </ol>
        </nav>
   
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="hero-title mb-md-3">
                    Contact Us</h1>
            </div> 
        </div>
    </div>
</section>

<section class="section-mt">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-3 text-center text-lg-start mb-4 mb-lg-auto">
                <h3 class="sub_head fw-medium">Get In Touch</h3>
                <p class="my-4 mb-2">Need assistance in choosing the right finishing equipment for your PP/PE business? </p>
                <P>
                    Reach out to our experts for personalized support, expert guidance, and high-performance machinery to increase business efficiency and growth. 
                </P>
                <span>
                    <img src="{{ asset('public/front/img/fibca-iftex_2.svg') }}" alt="fibca iftex" class="img-fluid contact_log">
                </span>
            </div>
            

            <div class="col-lg-9">
                <div class="contact">
                    <div class="contact_bot">
                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row gx-5">
                                <div class="col-lg-6 floating-group">
                                    <input type="text" id="fname" name="name" onkeyup="hideerrormessage(this)"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/\s+/g, ' ').trimStart();"
                                    maxlength="70" placeholder=" ">
                                    <label for="fname">First Name <span>*</span></label>
                                </div>

                                <div class="col-lg-6 floating-group">
                                    <input type="text" id="fname" name="company_name" onkeyup="hideerrormessage(this)"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '').replace(/\s+/g, ' ').trimStart();"
                                    maxlength="70" placeholder=" ">
                                    <label for="fname">Company Name <span>*</span></label>
                                </div>

                                <div class="col-lg-6 floating-group">
                                    <input type="tel" id="phone" name="contact" onkeyup="hideerrormessage(this)"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 20);"
                                    maxlength="20" minlength="10" placeholder=" ">
                                    <label for="phone">Contact Number <span>*</span></label>
                                </div>
                                @php
            use App\Models\Country;
            // Fetch all countries
            $countries = Country::select('id', 'name', 'phonecode')->get();
            @endphp
        <!------------------------------->
            <!--<div class="col-lg-6 new_select_country">-->
            <!--                    <label for="country">Choose a Country</label>-->
            <!--                    <select id="country" name="country" style="width:100%">-->
            <!--                        <option value="" hidden>Select Country</option>-->
            <!--                        @foreach($countries as $country)-->
            <!--                            <option value="{{ $country->id }}" data-phonecode="{{ $country->phonecode }}">-->
            <!--                                {{ $country->name }}-->
            <!--                            </option>-->
            <!--                        @endforeach-->
            <!--                    </select>-->
            <!--                </div>-->
            <!-- Phone code and number -->
            <!--<div class="col-lg-6 new_select_country">-->
                               
            <!--                        <label for="home_contact_number">Contact Number<span class="required-star mb-2"></span></label>-->
            <!--                        <div class="d-flex align-items-center gap-2">-->
            <!--                            <input type="text" class="dyn_code text-center" id="phone_code" name="phone_code"-->
            <!--                                   style="max-width:100px;" readonly placeholder="+Code">-->
            <!--                            <input type="text" class="dyn_call " id="phone_number" name="phone_number"-->
            <!--                                   placeholder="Enter your phone number"-->
            <!--                                   oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,20);" >-->
            <!--                        </div>-->
                                
            <!--                </div>-->
        <!------------------------------->
                                
                                 <div class="col-lg-6 floating-group">
                                    <input type="text" id="email" onkeyup="hideerrormessage(this)" maxlength="60" name="email" placeholder=" ">
                                    <label for="email">Email <span>*</span></label>
                                </div>

                                <div class="col-lg-12 floating-group">
                                    <textarea id="message" rows="1" name="message"  placeholder=" "></textarea>
                                    <label for="message">Message</label>
                                </div>
                                <div class="row align-items-center mb-4">
                                    <!-- Captcha Image -->
                                    <div class="col-auto">
                                        <img id="contact-captcha-image" src="{{ route('captcha.image') }}" alt="CAPTCHA Image" style="border: 1px solid #ccc; height: 40px;">
                                    </div>

                                    <!-- Reload Button -->
                                    <div class="col-auto">
                                        <svg style="cursor: pointer;" id="contact_reload_button" width="23" height="20" viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.539 9.54947C19.539 4.46972 15.5667 0.755859 10.4869 0.755859C5.40715 0.755859 1.34335 4.81966 1.34335 9.89941C1.34335 14.9792 5.40715 19.043 10.4869 19.043C12.9252 19.043 14.9571 18.027 16.5826 16.6047" stroke="#333333" stroke-miterlimit="10" stroke-linecap="round"/>
                                            <path d="M21.5833 5.86837L19.589 9.66244L15.4799 8.32953" stroke="#333" stroke-miterlimit="10" stroke-linecap="round"/>
                                        </svg>
                                    </div>

                                    <!-- Captcha Input -->
                                    <div class="col-auto mt-3 mt-md-0">
                                        <input 
                                            type="text" 
                                            id="contact_custom_captcha" 
                                            placeholder="Enter captcha" 
                                            maxlength="4" 
                                            inputmode="numeric" 
                                            pattern="[0-9]*" 
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,4);" 
                                            autocomplete="off">
                                    </div>
                                    <small id="contact_custom_captcha_error" class="text-danger text-start" style="display:none;">Please Verify Captcha.</small>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="sub_btn">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-mt">
    <div class="container">
        <div class="contact_icon_main">

            <div class="contact_icon">
                <span>
                    <img src="{{asset('public/front/img/email-icon.svg')}}" alt="email">
                </span>
                <h5>Email:</h5>
                <p class="news-title  mb-0"><a href="mailto:exportsales@armstrongex.com">exportsales@armstrongex.com</a></p>
                <p class="news-title  mb-0"><a href="mailto:sales@armstrongex.com">sales@armstrongex.com</a></p>
                <p class="news-title"><a href="mailto:info@armstrongex.com">info@armstrongex.com</a></p>

            </div>

            <div class="contact_icon">
                <span>
                    <img src="{{ asset('public/front/img/phone-icon.svg')}}" alt="phone">
                </span>
                <h5>Mobile:</h5>
                <p class="news-title mb-0"><a href="tel:+916358740011">+91 63587 40011</a></p>
                <p class="news-title mb-0"><a href="tel:+916358740024">+91 63587 40024</a></p>
                <p class="news-title"><a href="tel:+916358740025">+91 63587 40025</a></p>
            </div>

            <div class="contact_icon">
                <span>
                    <img src="{{asset('public/front/img/telephone-icon.svg')}}" alt="telephone">
                </span>
                <h5>Telephone:</h5>
                <p class="news-title"><a href="tel:+079-27543747">+079-27543747</a></p>
            </div>
        </div>
    </div>
</section>

<section class="section-mt">
    <div class="container">
        <div class="row gx-xxl-5 justify-content-between">
            <div class="col-xxl-8 col-lg-9 mb-4 mb-lg-auto">
                <div>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d917.8695178765508!2d72.56648176947161!3d23.04292833279844!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e848a71fc1291%3A0x488613e99d533cc7!2sARMSTRONG!5e0!3m2!1sen!2sin!4v1757924451007!5m2!1sen!2sin"
                        width="100%" height="550" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-xxl-4 col-lg-3">
                <div class="mb-4">
                    <h4 class="sub__head_red mb-4">Office Address:</h4>
                    <a href="https://www.google.com/maps/place/Navajivan+Trust+Campus/@23.043368,72.5633172,17z/data=!3m1!4b1!4m6!3m5!1s0x395e848ac8a7faf3:0xef7e3956674804fc!8m2!3d23.043368!4d72.5658921!16s%2Fg%2F1tcztbjm?entry=ttu&g_ep=EgoyMDI1MDkxMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                    <p>6th Floor, SARAP Building, Opp. Navjivan Press, B/H Gujarat Vidyapith, Ahmedabad - 380014, Gujarat, India.</p>
                    </a>
                </div>

                <h4 class="sub__head_red mb-4">Factory Address:</h4>

                <div>
                    <h6 class="address_small_head">Unit 1</h6>
                    <a href="https://www.google.com/maps/search/Plot+no.+A2%2F502-1,+Opp.+Indo-German+Tool+Room+Phase+-+4,+GIDC+Estate,+Vatva,+Ahmedabad,+Gujarat+382445,+India/@22.9713059,72.6397786,17z/data=!3m1!4b1?entry=ttu&g_ep=EgoyMDI1MDgxMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                        <p>Plot No. A2/502-1, Opp. Indo German Tool Room, Phase-4, GIDC Estate, Vatva, Ahmedabad - 382445, Gujarat, India.</p>
                    </a>
                </div>
                 <div>
                    <h6 class="address_small_head">Unit 2</h6>
                    <a href="https://www.google.com/maps/search/7603,+Phase+IV,+GIDC+Industrial+Estate,+Vatva,+Ahmedabad+-+382445,+Gujarat,+India./@22.9739435,72.6536447,12z/data=!3m1!4b1?entry=ttu&g_ep=EgoyMDI1MDkxMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                    <p>7603, Phase IV, GIDC Industrial Estate, Vatva, Ahmedabad - 382445, Gujarat, India.</p>
                    </a>    
                </div>
                <div>
                    <h6 class="address_small_head">Unit 3</h6>
                    <a href="https://www.google.com/maps/place/Swarnim+Industrial+Park/@22.9739649,72.7308973,16z/data=!4m10!1m2!2m1!1sA-55,+Swarnim+Ind+Park,+Bakrol+Road,+Bakrol+Bujrang,+Ahmedabad-382430,+Gujarat,+India.!3m6!1s0x395e62c80f6936fb:0x76902217b7bddf0e!8m2!3d22.9758715!4d72.7356428!15sClZBLTU1LCBTd2FybmltIEluZCBQYXJrLCBCYWtyb2wgUm9hZCwgQmFrcm9sIEJ1anJhbmcsIEFobWVkYWJhZC0zODI0MzAsIEd1amFyYXQsIEluZGlhLpIBFm1hY2hpbmluZ19tYW51ZmFjdHVyZXKqAZ4BEAEqJSIhYSA1NSBzd2FybmltIGluZCBwYXJrIGJha3JvbCByb2FkKAAyHhABIhoM-idHTV2-xq4dHlut32m5av40p1O654ZnATJTEAIiT2EgNTUgc3dhcm5pbSBpbmQgcGFyayBiYWtyb2wgcm9hZCBiYWtyb2wgYnVqcmFuZyBhaG1lZGFiYWQgMzgyNDMwIGd1amFyYXQgaW5kaWHgAQA!16s%2Fg%2F11dd_nxsbv?entry=ttu&g_ep=EgoyMDI1MDkxMC4wIKXMDSoASAFQAw%3D%3D" target="_blank">
                    <p>A-55, Swarnim Ind Park, Bakrol Road, Bakrol Bujrang, Ahmedabad-382430, Gujarat, India.</p>
                    </a>    
                </div>
                
                
            </div>
        </div>
    </div>
</section>



@include('layouts.frontfooter')
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const phoneCodeInput = document.getElementById("phone_code");

    // Initialize Select2 for country dropdown
    $('#country').select2({
        placeholder: 'Select Country',
        allowClear: true,
        width: '100%'
    });

    // Update phone code on country change
    $('#country').on('change', function () {
        // Get selected option's data-phonecode
        const phoneCode = $(this).find(':selected').data('phonecode');
        phoneCodeInput.value = phoneCode ? '+' + phoneCode : '';
    });
});
</script>
