
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request A Quote</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="contact">
                        <div class="contact_bot">
                            <form id="quoteForm" action="{{ route('quote.store') }}" method="POST">
                                @csrf
                                <div style="display:none;">
                                    <input type="text" name="website_url" id="website_url" value="">
                                </div>
                                <div class="row gx-5">
                                    <div class="col-lg-12 floating-group">
                                        <input type="text" id="quote_fname" name="name" onkeyup="hideerrormessage(this)"
                                            oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '').replace(/\s+/g, ' ').trimStart();"
                                            maxlength="70" placeholder=" ">
                                        <label for="fname">First Name <span>*</span></label>
                                    </div>

                                    <div class="col-lg-12 floating-group">
                                        <input type="text" id="quote_company_name" onkeyup="hideerrormessage(this)"
                                            name="company_name"
                                            oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '').replace(/\s+/g, ' ').trimStart();"
                                            maxlength="70" placeholder=" ">
                                        <label for="fname">Company Name <span>*</span></label>
                                    </div>

                                    <div class="col-lg-12 floating-group">
                                        <input type="tel" id="quote_phone" name="contact"
                                            onkeyup="hideerrormessage(this)"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 20);"
                                            maxlength="20" minlength="10" placeholder=" ">
                                        <label for="phone">Contact Numbers <span>*</span></label>
                                    </div>
                                    

                                    
                                    <div class="col-lg-12 floating-group">
                                        <input type="email" id="quote_email" onkeyup="hideerrormessage(this)"
                                            maxlength="60" name="email" placeholder=" ">
                                        <label for="email">Email <span>*</span></label>
                                    </div>
                                    
                                  

                                    <div class="col-lg-12 floating-group">
                                        <textarea id="quote_message" rows="1" name="message" maxlength="150"
                                            placeholder=" "></textarea>
                                        <label for="message">Message </label>
                                    </div>

                                    <div class="row align-items-center mb-4">
                                        <!-- Captcha Image -->
                                        <div class="col-auto">
                                            <img id="captcha-image" src="{{ route('captcha.image') }}"
                                                alt="CAPTCHA Image" style="border: 1px solid #ccc; height: 40px;">
                                        </div>

                                        <!-- Reload Button -->
                                        <div class="col-auto">
                                            <svg style="cursor: pointer;" id="reload-button" width="23" height="20"
                                                viewBox="0 0 23 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M19.539 9.54947C19.539 4.46972 15.5667 0.755859 10.4869 0.755859C5.40715 0.755859 1.34335 4.81966 1.34335 9.89941C1.34335 14.9792 5.40715 19.043 10.4869 19.043C12.9252 19.043 14.9571 18.027 16.5826 16.6047"
                                                    stroke="#333333" stroke-miterlimit="10" stroke-linecap="round" />
                                                <path d="M21.5833 5.86837L19.589 9.66244L15.4799 8.32953" stroke="#333"
                                                    stroke-miterlimit="10" stroke-linecap="round" />
                                            </svg>
                                        </div>

                                        <!-- Captcha Input -->
                                        <div class="col-auto mt-3 mt-md-0">
                                            <input type="text" id="custom_captcha" placeholder="Enter captcha"
                                                maxlength="4" inputmode="numeric" pattern="[0-9]*"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,4);"
                                                autocomplete="off">
                                        </div>
                                        <small id="custom_captcha_error" class="text-danger text-start"
                                            style="display:none;">Please Verify Captcha.</small>
                                    </div>
                                    <!--<div class="col-lg-12 mb-3">-->
                                    <!--    <div class="g-recaptcha" id="headerCaptcha" data-sitekey="6LeAZKQrAAAAAJdGdsBwY4sOeKTZbXzTWHV_a3D-"></div>-->
                                    <!--    <small class="text-danger " id="header-captcha-error" style="display:none;">Please verify that you are not a robot.</small>-->
                                    <!--</div>-->

                                    <div class="col-lg-12">
                                        <button type="button" id="quoteSubmitBtn" class="sub_btn">Submit</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
