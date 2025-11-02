@include('layouts.frontheader')
<section style="height: 100vh; width: 100vw; overflow: hidden;" class="head_vid">
    <!--<video autoplay muted playsinline loop-->
    <!--       style="width: 100%; height: 100%; object-fit: fill; display: block;">-->
    <!--    <source src="{{ asset('public/front/img/Armstrong_home_vid.mp4') }}" type="video/mp4">-->
    <!--</video>-->
    <video autoplay muted playsinline loop
       style="width: 100%; height: 100%; object-fit: fill; display: block;"
       poster="{{ asset('public/front/img/Armstrong_home_thumb.jpg') }}">
  <source src="{{ asset('public/front/img/Armstrong_home_vid2.mp4') }}" type="video/mp4">
  Your browser does not support the video tag.
</video>

</section>
<!--<section>-->
<!--    <div class="container d-none">-->
<!--        <div class="row">-->
<!--            <div class="col-md-12 text-center">-->
<!--                <h1 class="hero-title mb-3">-->
<!--                    Engineering Precision & Excellence.<br>Shaping The Future of Packaging.</h1>-->
<!--                <p class="col-lg-8 m-auto">Leading FIBC machine manufacturers in India, specializing in innovative machines for woven -->
<!--                sacks and industrial packaging applications for businesses across all major industries.</p>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--    <div class="container-fluid px-md-0">-->
<!--        <div class="hero_slider ">-->
<!--            <div class="hero_swiper swiper">-->
<!--                <div class="swiper-wrapper">-->
<!--                    @foreach($homesliders as $slider)-->
<!--                        <div class="swiper-slide">-->
<!--                            <a href="#">-->
<!--                                <img class="w-100" src="{{ asset('/'.$slider->image) }}" alt="Slider Image">-->
<!--                            </a>-->
<!--                        </div>-->
<!--                    @endforeach-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->
<section class="light-bg section-space">
    <div class="container">
        <div class="row gx-lg-5">
            <div class="col-lg-7">
                <div class="mb-lg-4">
                    <h2 class="main_head head_wrapper">Precision From The Core</h2>
                    <!--<p>Precision-Built at Our In-House Facility</p>-->
                </div>
                <p>Our manufacturing infrastructure is equipped with state-of-the-art machinery designed to deliver precision, efficiency, and consistent quality. From advanced weaving and needle loom machines to high-speed finishing equipment, every setup is optimized for maximum productivity and minimal downtime.</p>
                <p class="mb-4">These machines not only ensure uniform output but also reduce wastage, save energy, and enhance operational safety. With cutting-edge technology at the core of our operations, our infrastructure supports scalable production while maintaining superior standards, making us a reliable partner in industrial manufacturing.</p>
                <a class="text-danger mb-0" href="{{ url('/our-infrastructure') }}">Explore Our Infrastructure • </a>
                <div class="row gy-3 mt-0">
                    <div class="col-md-6">
                        <div class="Infrastructure_card">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="55" height="56" viewBox="0 0 55 56" fill="none">
                                    <path d="M23.8533 50.8355H20.2196L18.4878 41.6787C18.9485 40.7641 19.2096 39.7326 19.2096 38.6406C19.2096 37.6843 19.0092 36.7741 18.65 35.9483L20.0458 27.5813H21.8123C22.2978 27.5813 22.6913 27.1878 22.6913 26.7023V18.9426C22.6913 18.4571 22.2978 18.0636 21.8123 18.0636H16.9476L18.5303 14.0278C19.4599 13.7578 20.2737 13.2137 20.8767 12.4879L29.0028 12.2511C29.6945 13.3315 30.8155 14.111 32.1239 14.3472L34.8956 18.8089C35.0565 19.0679 35.3393 19.224 35.6421 19.224C35.6581 19.224 35.6744 19.2236 35.6906 19.2227L44.8753 18.7156C45.14 18.7009 45.384 18.5676 45.5392 18.3528C45.6945 18.138 45.7445 17.8646 45.6755 17.6087L44.994 15.0854C44.8969 14.726 44.5838 14.4665 44.2124 14.4383L38.475 14.0002L37.3716 11.3388C37.556 10.8358 37.6567 10.2928 37.6567 9.72664C37.6567 9.16049 37.556 8.61772 37.3714 8.1149L38.4749 5.45329L44.2119 5.0182C44.5835 4.98999 44.8968 4.73062 44.994 4.37093L45.6755 1.84762C45.7445 1.59177 45.6945 1.31846 45.5393 1.10366C45.3841 0.888852 45.1402 0.755601 44.8757 0.740893L35.6909 0.230721C35.3666 0.210415 35.0648 0.371545 34.8954 0.644632L32.1236 5.10919C30.7742 5.35275 29.6232 6.17322 28.9379 7.30618L21.0809 6.65837C20.2123 5.45132 18.7961 4.66301 17.198 4.66301C14.5636 4.66301 12.4205 6.8061 12.4205 9.4405C12.4205 10.0804 12.5479 10.6908 12.7772 11.249L9.87221 18.0636H3.05074C2.56526 18.0636 2.17177 18.4571 2.17177 18.9426V26.7023C2.17177 27.1878 2.56526 27.5813 3.05074 27.5813H4.82262L6.23668 35.896C5.86283 36.7356 5.65341 37.6639 5.65341 38.6406C5.65341 39.8113 5.95185 40.9136 6.47651 41.8754L4.6537 50.8355H1.00983C0.524355 50.8355 0.130859 51.229 0.130859 51.7144V54.8912C0.130859 55.3766 0.524355 55.7701 1.00983 55.7701H23.8533C24.3388 55.7701 24.7323 55.3766 24.7323 54.8912V51.7144C24.7323 51.229 24.3388 50.8355 23.8533 50.8355ZM7.41135 38.6405C7.41135 35.8741 9.66344 33.6234 12.4315 33.6234C15.1996 33.6234 17.4517 35.8741 17.4517 38.6405C17.4517 41.4069 15.1996 43.6607 12.4315 43.6607C9.66344 43.6607 7.41135 41.4086 7.41135 38.6405ZM43.4591 16.1438L43.6957 17.0201L36.114 17.4386L34.1463 14.2712C34.9316 14.0662 35.6366 13.6618 36.2058 13.1165L37.0581 15.1721C37.1849 15.4779 37.4729 15.6867 37.8032 15.7118L43.4591 16.1438ZM36.114 2.01479L43.6958 2.43594L43.4592 3.31239L37.8036 3.74134C37.4732 3.76647 37.185 3.97513 37.0581 4.28115L36.2051 6.3383C35.6359 5.79366 34.931 5.38974 34.146 5.18493L36.114 2.01468V2.01479ZM32.9604 6.79118C34.5808 6.79118 35.899 8.1081 35.899 9.72675C35.899 11.3454 34.5807 12.6654 32.9604 12.6654C31.3401 12.6654 30.0217 11.3471 30.0217 9.72675C30.0217 8.10645 31.3401 6.79118 32.9604 6.79118ZM28.3172 9.0189C28.2821 9.24984 28.2638 9.48616 28.2638 9.72675C28.2638 9.99435 28.2875 10.2565 28.3307 10.512L21.8085 10.7021C21.9188 10.2999 21.9789 9.87724 21.9789 9.4405C21.9789 9.1145 21.9459 8.79608 21.8833 8.48831L28.3173 9.01879L28.3172 9.0189ZM17.1981 6.42095C18.865 6.42095 20.2209 7.77552 20.2209 9.44061C20.2209 11.1057 18.8649 12.4601 17.1981 12.4601C15.5314 12.4601 14.1785 11.1056 14.1785 9.44061C14.1785 7.77563 15.5331 6.42095 17.1981 6.42095ZM13.9624 12.9516C14.6719 13.6058 15.5793 14.0475 16.5835 14.1772L15.0592 18.0637H11.7832L13.9624 12.9516ZM3.92971 19.8215H20.9333V25.8234H3.92971V19.8215ZM18.2637 27.5813L17.2182 33.8484C15.9912 32.6239 14.2984 31.8657 12.4316 31.8657C10.5763 31.8657 8.89324 32.6152 7.66809 33.8265L6.60603 27.5814H18.2638L18.2637 27.5813ZM7.90341 43.6791C9.10465 44.7597 10.6925 45.4187 12.4315 45.4187C14.2197 45.4187 15.8471 44.7215 17.0595 43.5863L18.4304 50.8356H6.44754L7.9033 43.6792L7.90341 43.6791ZM22.9744 54.0123H1.8888V52.5934H5.36858C5.37 52.5934 5.37143 52.5936 5.37286 52.5936C5.3745 52.5936 5.37615 52.5934 5.3778 52.5934H19.4855C19.4871 52.5934 19.4888 52.5936 19.4903 52.5936C19.4918 52.5936 19.4934 52.5934 19.4949 52.5934H22.9745V54.0123H22.9744ZM12.4315 42.6589C14.6455 42.6589 16.4467 40.8563 16.4467 38.6406C16.4467 36.425 14.6455 34.6254 12.4315 34.6254C10.2175 34.6254 8.41633 36.4266 8.41633 38.6406C8.41633 40.8546 10.2175 42.6589 12.4315 42.6589ZM12.4315 36.3833C13.6762 36.3833 14.6888 37.3959 14.6888 38.6405C14.6888 39.8851 13.6761 40.9009 12.4315 40.9009C11.1869 40.9009 10.1743 39.887 10.1743 38.6405C10.1743 37.3941 11.1869 36.3833 12.4315 36.3833ZM19.222 22.8224C19.222 23.3079 18.8285 23.7014 18.3431 23.7014H6.51987C6.03439 23.7014 5.6409 23.3079 5.6409 22.8224C5.6409 22.3369 6.03439 21.9435 6.51987 21.9435H18.3431C18.8285 21.9435 19.222 22.3369 19.222 22.8224ZM54.2941 44.8255C54.2145 45.515 53.6345 46.0315 52.9443 46.0315H52.3236C52.0739 47.0365 51.6765 47.9969 51.1395 48.8917L51.5792 49.3333C52.0684 49.8226 52.112 50.5992 51.679 51.1384C51.3969 51.4901 51.0895 51.8345 50.7658 52.1616C50.4505 52.477 50.1049 52.7855 49.7357 53.0815C49.1974 53.5139 48.4206 53.4707 47.9298 52.9799L47.4909 52.5411C46.6002 53.0763 45.6389 53.4745 44.6293 53.7257V54.3465C44.6293 55.0367 44.1129 55.6168 43.428 55.6957C42.9695 55.7461 42.5089 55.7712 42.049 55.7712C41.5891 55.7712 41.132 55.7462 40.6769 55.6962C39.9874 55.6166 39.4709 55.0366 39.4709 54.3464V53.7257C38.4675 53.4765 37.5058 53.0788 36.608 52.5414L36.1661 52.9813C35.6875 53.4683 34.9108 53.5156 34.3662 53.0852C34.0027 52.7936 33.6582 52.4852 33.3377 52.1646C33.0101 51.8334 32.7026 51.4891 32.4209 51.1378C31.9916 50.6031 32.0312 49.8288 32.5136 49.3376L32.9586 48.8926C32.7355 48.5194 32.5323 48.1266 32.3526 47.7201C32.1562 47.2761 32.357 46.7571 32.8009 46.5608C33.2449 46.3643 33.7638 46.565 33.9602 47.0091C34.1485 47.4349 34.3666 47.8417 34.6083 48.2181C34.9568 48.7578 34.8832 49.4538 34.4283 49.9088L34.022 50.3151C34.2003 50.5232 34.3884 50.7275 34.5838 50.9249C34.7732 51.1144 34.9743 51.3003 35.183 51.4794L35.5917 51.0727C36.0442 50.6201 36.7389 50.5442 37.2794 50.8898C38.1691 51.4595 39.1379 51.8603 40.1591 52.0812C40.792 52.2236 41.2287 52.7682 41.2287 53.407V53.9825C41.7738 54.0239 42.3242 54.0241 42.8715 53.9825V53.4071C42.8715 52.7684 43.3083 52.2239 43.9338 52.0829C44.9636 51.8602 45.9308 51.4597 46.8162 50.8911C47.3649 50.5458 48.0585 50.6231 48.51 51.0742L48.9152 51.4793C49.1298 51.296 49.3322 51.1096 49.5197 50.9221C49.7123 50.7275 49.8994 50.5243 50.0776 50.3164L49.6708 49.9078C49.2172 49.4629 49.1389 48.7659 49.4878 48.22C50.0575 47.333 50.458 46.3656 50.6792 45.3433C50.8198 44.7114 51.3645 44.2737 52.005 44.2737H52.5805C52.6222 43.7271 52.6222 43.1753 52.5803 42.6278H52.005C51.3661 42.6278 50.8216 42.1924 50.681 41.569C50.4585 40.54 50.0576 39.5714 49.4883 38.6821C49.1423 38.141 49.2182 37.4462 49.6727 36.9922L50.0776 36.5852C49.8981 36.376 49.7114 36.1744 49.52 35.983C49.3243 35.7873 49.1215 35.5998 48.9143 35.4232L48.5071 35.8304C48.0523 36.2852 47.3563 36.3591 46.8148 36.0096C45.938 35.4463 44.9698 35.0457 43.9389 34.8198C43.3131 34.6873 42.8716 34.1418 42.8716 33.4946V32.9209C42.3259 32.8779 41.7757 32.8779 41.2288 32.9209V33.4976C41.2288 34.1329 40.7774 34.6895 40.1554 34.8212C39.1317 35.0455 38.1623 35.4463 37.2803 36.0113C36.7522 36.3576 36.0565 36.2879 35.5962 35.8361L35.1834 35.4235C34.9818 35.5962 34.7799 35.7836 34.5807 35.9828C34.3886 36.175 34.2015 36.3771 34.0221 36.5863L34.4282 36.9924C34.8835 37.4566 34.9548 38.1478 34.6089 38.6827C34.3778 39.0483 34.1726 39.4255 33.9988 39.8039C33.7962 40.245 33.2745 40.4382 32.8334 40.236C32.3921 40.0335 32.1987 39.5117 32.4012 39.0706C32.5652 38.7132 32.7525 38.3575 32.9595 38.0097L32.5193 37.5696C32.0297 37.0799 31.9874 36.3034 32.4212 35.7631C32.708 35.4053 33.0164 35.061 33.3376 34.7399C33.6743 34.4032 34.02 34.0936 34.365 33.8201C34.9072 33.3913 35.6817 33.4357 36.1674 33.9216L36.6069 34.361C37.5018 33.826 38.4611 33.4297 39.4709 33.1766V32.5549C39.4709 31.8667 39.9872 31.2881 40.6719 31.2088C41.5869 31.105 42.5129 31.1049 43.4265 31.2085C44.1131 31.2881 44.6295 31.8667 44.6295 32.5549V33.1767C45.6448 33.4314 46.6035 33.8284 47.4908 34.3606L47.9299 33.9215C48.4267 33.4334 49.2011 33.3936 49.7363 33.8234C50.0871 34.1014 50.434 34.4111 50.7628 34.74C51.0831 35.0601 51.3917 35.4045 51.6796 35.7634C52.1163 36.3074 52.0703 37.0865 51.5721 37.5754L51.1395 38.0101C51.6755 38.9054 52.0725 39.8648 52.323 40.8701H52.9446C53.6345 40.8701 54.2146 41.388 54.2938 42.0746C54.3946 42.9887 54.3946 43.9129 54.2943 44.8257L54.2941 44.8255ZM42.0485 50.3781C45.8683 50.3781 48.9759 47.2705 48.9759 43.4507C48.9759 39.6309 45.8683 36.5264 42.0485 36.5264C38.2287 36.5264 35.1242 39.6326 35.1242 43.4507C35.1242 47.2688 38.2305 50.3781 42.0485 50.3781ZM42.0485 38.2842C44.899 38.2842 47.2181 40.6018 47.2181 43.4506C47.2181 46.2994 44.899 48.6202 42.0485 48.6202C39.198 48.6202 36.8821 46.3011 36.8821 43.4506C36.8821 40.6001 39.1998 38.2842 42.0485 38.2842ZM34.1885 42.739L28.2334 36.7838C27.9821 36.5324 27.604 36.4571 27.2755 36.5932C26.947 36.7293 26.7329 37.0497 26.7329 37.4053V39.5039H21.6567C21.1712 39.5039 20.7777 39.8974 20.7777 40.3829V46.338C20.7777 46.8235 21.1712 47.217 21.6567 47.217H26.7329V49.3156C26.7329 49.6711 26.9471 49.9916 27.2755 50.1276C27.3842 50.1726 27.4984 50.1945 27.6116 50.1945C27.8403 50.1945 28.0652 50.1052 28.2333 49.937L34.1884 43.9818C34.5317 43.6386 34.5317 43.0821 34.1884 42.7389L34.1885 42.739ZM28.4909 47.1936V46.338C28.4909 45.8525 28.0974 45.459 27.6119 45.459H22.5356V41.2618H27.6119C28.0974 41.2618 28.4909 40.8683 28.4909 40.3829V39.5273L32.324 43.3605L28.4909 47.1936Z" fill="#333333" />
                                </svg>
                            </div>
                            <P class="mb-0">State-of-the-art assembly & fabrication units</P>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="Infrastructure_card">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="59" height="60" viewBox="0 0 59 60" fill="none">
                                    <path d="M35.3568 54.2427C35.0269 54.0824 34.6306 54.2202 34.4707 54.5502C33.5363 56.4769 31.6338 57.6738 29.5055 57.6738C27.3797 57.6738 25.4786 56.4769 24.5441 54.5502C24.3848 54.2203 23.9883 54.0829 23.658 54.2427C23.3281 54.4024 23.1907 54.7992 23.3506 55.1287C24.5086 57.517 26.8672 59.0003 29.5055 59.0003C32.1062 59.0003 34.5238 57.4807 35.6642 55.1287C35.8239 54.7992 35.6866 54.4024 35.3568 54.2427Z" fill="#333333" />
                                    <path d="M40.2454 42.8333C44.5703 39.3011 46.9149 33.8463 46.5177 28.2406C45.9201 19.8076 39.1486 12.9913 30.767 12.3851C20.6037 11.6455 12.4509 19.7827 12.4509 29.4989C12.4509 34.6956 14.7543 39.5568 18.7709 42.8354C19.6526 43.5552 20.1587 44.5942 20.1587 45.6857V47.6469H18.6508C18.2847 47.6469 17.9875 47.944 17.9875 48.3102C17.9875 48.6765 18.2846 48.9735 18.6508 48.9735H20.1587V50.2218C20.1587 51.6709 21.3323 52.8498 22.7745 52.8498H36.2281C37.6703 52.8498 38.8439 51.6709 38.8439 50.2218V48.9735H40.3629C40.7291 48.9735 41.0262 48.6765 41.0262 48.3102C41.0262 47.944 40.7292 47.6469 40.3629 47.6469H38.8546V45.6861C38.8546 44.5945 39.3616 43.5547 40.2454 42.8333ZM37.5173 50.2217C37.5173 50.9394 36.9387 51.5232 36.2279 51.5232H22.7744C22.0637 51.5232 21.4851 50.9394 21.4851 50.2217V48.9734H37.5173V50.2217ZM37.5281 45.6861V47.6468H21.4852V45.6856C21.4852 44.1941 20.8017 42.7804 19.6095 41.8076C15.9032 38.782 13.7775 34.2957 13.7775 29.4988C13.7775 20.5368 21.2876 13.0288 30.6713 13.708C38.3996 14.2667 44.6433 20.5549 45.1948 28.3346C45.5618 33.5101 43.3976 38.5462 39.4065 41.8054C38.2125 42.7801 37.5281 44.1942 37.5281 45.6861Z" fill="#333333" />
                                    <path d="M38.616 33.8873C38.1592 30.5516 35.9269 27.7267 32.7308 26.5354V21.1127C33.4346 20.8288 33.9338 20.1414 33.9338 19.3369C33.9338 18.2799 33.0741 17.4197 32.017 17.4197H26.996C25.939 17.4197 25.0793 18.2799 25.0793 19.3369C25.0793 20.1413 25.5784 20.8288 26.2823 21.1127V26.5354C23.0862 27.7266 20.8539 30.5516 20.3971 33.8873C19.62 39.3663 23.8968 44.3561 29.5065 44.3561C35.061 44.3561 39.4011 39.423 38.616 33.8873ZM26.996 18.7463H32.017C32.3426 18.7463 32.6073 19.0115 32.6073 19.337C32.6073 19.6626 32.3426 19.9273 32.017 19.9273H26.996C26.6705 19.9273 26.4058 19.6626 26.4058 19.337C26.4058 19.0115 26.6705 18.7463 26.996 18.7463ZM27.1446 27.6413C27.4209 27.5545 27.6088 27.2985 27.6088 27.0087V21.2538H31.4043V27.0087C31.4043 27.2985 31.5921 27.5545 31.8685 27.6413C34.0581 28.33 35.7656 29.8959 36.6688 31.8813C29.3652 30.1511 28.9134 34.4569 22.1237 32.4191C22.948 30.1798 24.7607 28.391 27.1446 27.6413ZM29.5065 43.0297C24.5862 43.0297 20.8565 38.5391 21.77 33.7081C29.403 35.9899 29.5199 31.1629 37.1743 33.3843C38.3304 38.3467 34.5227 43.0297 29.5065 43.0297Z" fill="#333333" />
                                    <path d="M30.1642 7.0386V1.74044C30.1642 1.3743 29.8672 1.07715 29.5009 1.07715C29.1348 1.07715 28.8376 1.37418 28.8376 1.74044V7.0386C28.8376 7.40475 29.1346 7.7019 29.5009 7.7019C29.867 7.70178 30.1642 7.40475 30.1642 7.0386Z" fill="#333333" />
                                    <path d="M48.5537 9.35729L44.8074 13.1036C44.5483 13.3626 44.5483 13.7823 44.8074 14.0414C45.0665 14.3005 45.4862 14.3005 45.7453 14.0414L49.4915 10.2951C49.7506 10.036 49.7506 9.61637 49.4915 9.35729C49.2324 9.0982 48.8128 9.0982 48.5537 9.35729Z" fill="#333333" />
                                    <path d="M13.2574 44.6536L9.51116 48.3999C9.25207 48.659 9.25207 49.0787 9.51116 49.3377C9.77024 49.5968 10.1899 49.5968 10.449 49.3377L14.1953 45.5915C14.4544 45.3324 14.4544 44.9127 14.1953 44.6536C13.9362 44.3945 13.5165 44.3945 13.2574 44.6536Z" fill="#333333" />
                                    <path d="M57.1082 28.6841H51.81C51.4439 28.6841 51.1467 28.9811 51.1467 29.3474C51.1467 29.7136 51.4438 30.0107 51.81 30.0107H57.1082C57.4743 30.0107 57.7715 29.7136 57.7715 29.3474C57.7715 28.9811 57.4743 28.6841 57.1082 28.6841Z" fill="#333333" />
                                    <path d="M7.19192 28.6841H1.89376C1.52738 28.6841 1.23047 28.9811 1.23047 29.3474C1.23047 29.7136 1.52738 30.0107 1.89376 30.0107H7.19192C7.55831 30.0107 7.85522 29.7136 7.85522 29.3474C7.85522 28.9811 7.55831 28.6841 7.19192 28.6841Z" fill="#333333" />
                                    <path d="M45.7453 44.6536C45.4862 44.3945 45.0665 44.3945 44.8074 44.6536C44.5483 44.9127 44.5483 45.3324 44.8074 45.5915L48.5537 49.3377C48.8128 49.5968 49.2324 49.5968 49.4915 49.3377C49.7506 49.0787 49.7506 48.659 49.4915 48.3999L45.7453 44.6536Z" fill="#333333" />
                                    <path d="M13.2574 14.0414C13.5165 14.3005 13.9362 14.3005 14.1953 14.0414C14.4544 13.7823 14.4544 13.3626 14.1953 13.1036L10.449 9.35729C10.1899 9.0982 9.77024 9.0982 9.51116 9.35729C9.25207 9.61637 9.25207 10.036 9.51116 10.2951L13.2574 14.0414Z" fill="#333333" />
                                    <path d="M35.3568 54.2427C35.0269 54.0824 34.6306 54.2202 34.4707 54.5502C33.5363 56.4769 31.6338 57.6738 29.5055 57.6738C27.3797 57.6738 25.4786 56.4769 24.5441 54.5502C24.3848 54.2203 23.9883 54.0829 23.658 54.2427C23.3281 54.4024 23.1907 54.7992 23.3506 55.1287C24.5086 57.517 26.8672 59.0003 29.5055 59.0003C32.1062 59.0003 34.5238 57.4807 35.6642 55.1287C35.8239 54.7992 35.6866 54.4024 35.3568 54.2427Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M40.2454 42.8333C44.5703 39.3011 46.9149 33.8463 46.5177 28.2406C45.9201 19.8076 39.1486 12.9913 30.767 12.3851C20.6037 11.6455 12.4509 19.7827 12.4509 29.4989C12.4509 34.6956 14.7543 39.5568 18.7709 42.8354C19.6526 43.5552 20.1587 44.5942 20.1587 45.6857V47.6469H18.6508C18.2847 47.6469 17.9875 47.944 17.9875 48.3102C17.9875 48.6765 18.2846 48.9735 18.6508 48.9735H20.1587V50.2218C20.1587 51.6709 21.3323 52.8498 22.7745 52.8498H36.2281C37.6703 52.8498 38.8439 51.6709 38.8439 50.2218V48.9735H40.3629C40.7291 48.9735 41.0262 48.6765 41.0262 48.3102C41.0262 47.944 40.7292 47.6469 40.3629 47.6469H38.8546V45.6861C38.8546 44.5945 39.3616 43.5547 40.2454 42.8333ZM37.5173 50.2217C37.5173 50.9394 36.9387 51.5232 36.2279 51.5232H22.7744C22.0637 51.5232 21.4851 50.9394 21.4851 50.2217V48.9734H37.5173V50.2217ZM37.5281 45.6861V47.6468H21.4852V45.6856C21.4852 44.1941 20.8017 42.7804 19.6095 41.8076C15.9032 38.782 13.7775 34.2957 13.7775 29.4988C13.7775 20.5368 21.2876 13.0288 30.6713 13.708C38.3996 14.2667 44.6433 20.5549 45.1948 28.3346C45.5618 33.5101 43.3976 38.5462 39.4065 41.8054C38.2125 42.7801 37.5281 44.1942 37.5281 45.6861Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M38.616 33.8873C38.1592 30.5516 35.9269 27.7267 32.7308 26.5354V21.1127C33.4346 20.8288 33.9338 20.1414 33.9338 19.3369C33.9338 18.2799 33.0741 17.4197 32.017 17.4197H26.996C25.939 17.4197 25.0793 18.2799 25.0793 19.3369C25.0793 20.1413 25.5784 20.8288 26.2823 21.1127V26.5354C23.0862 27.7266 20.8539 30.5516 20.3971 33.8873C19.62 39.3663 23.8968 44.3561 29.5065 44.3561C35.061 44.3561 39.4011 39.423 38.616 33.8873ZM26.996 18.7463H32.017C32.3426 18.7463 32.6073 19.0115 32.6073 19.337C32.6073 19.6626 32.3426 19.9273 32.017 19.9273H26.996C26.6705 19.9273 26.4058 19.6626 26.4058 19.337C26.4058 19.0115 26.6705 18.7463 26.996 18.7463ZM27.1446 27.6413C27.4209 27.5545 27.6088 27.2985 27.6088 27.0087V21.2538H31.4043V27.0087C31.4043 27.2985 31.5921 27.5545 31.8685 27.6413C34.0581 28.33 35.7656 29.8959 36.6688 31.8813C29.3652 30.1511 28.9134 34.4569 22.1237 32.4191C22.948 30.1798 24.7607 28.391 27.1446 27.6413ZM29.5065 43.0297C24.5862 43.0297 20.8565 38.5391 21.77 33.7081C29.403 35.9899 29.5199 31.1629 37.1743 33.3843C38.3304 38.3467 34.5227 43.0297 29.5065 43.0297Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M30.1642 7.0386V1.74044C30.1642 1.3743 29.8672 1.07715 29.5009 1.07715C29.1348 1.07715 28.8376 1.37418 28.8376 1.74044V7.0386C28.8376 7.40475 29.1346 7.7019 29.5009 7.7019C29.867 7.70178 30.1642 7.40475 30.1642 7.0386Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M48.5537 9.35729L44.8074 13.1036C44.5483 13.3626 44.5483 13.7823 44.8074 14.0414C45.0665 14.3005 45.4862 14.3005 45.7453 14.0414L49.4915 10.2951C49.7506 10.036 49.7506 9.61637 49.4915 9.35729C49.2324 9.0982 48.8128 9.0982 48.5537 9.35729Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M13.2574 44.6536L9.51116 48.3999C9.25207 48.659 9.25207 49.0787 9.51116 49.3377C9.77024 49.5968 10.1899 49.5968 10.449 49.3377L14.1953 45.5915C14.4544 45.3324 14.4544 44.9127 14.1953 44.6536C13.9362 44.3945 13.5165 44.3945 13.2574 44.6536Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M57.1082 28.6841H51.81C51.4439 28.6841 51.1467 28.9811 51.1467 29.3474C51.1467 29.7136 51.4438 30.0107 51.81 30.0107H57.1082C57.4743 30.0107 57.7715 29.7136 57.7715 29.3474C57.7715 28.9811 57.4743 28.6841 57.1082 28.6841Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M7.19192 28.6841H1.89376C1.52738 28.6841 1.23047 28.9811 1.23047 29.3474C1.23047 29.7136 1.52738 30.0107 1.89376 30.0107H7.19192C7.55831 30.0107 7.85522 29.7136 7.85522 29.3474C7.85522 28.9811 7.55831 28.6841 7.19192 28.6841Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M45.7453 44.6536C45.4862 44.3945 45.0665 44.3945 44.8074 44.6536C44.5483 44.9127 44.5483 45.3324 44.8074 45.5915L48.5537 49.3377C48.8128 49.5968 49.2324 49.5968 49.4915 49.3377C49.7506 49.0787 49.7506 48.659 49.4915 48.3999L45.7453 44.6536Z" stroke="#333333" stroke-width="0.5" />
                                    <path d="M13.2574 14.0414C13.5165 14.3005 13.9362 14.3005 14.1953 14.0414C14.4544 13.7823 14.4544 13.3626 14.1953 13.1036L10.449 9.35729C10.1899 9.0982 9.77024 9.0982 9.51116 9.35729C9.25207 9.61637 9.25207 10.036 9.51116 10.2951L13.2574 14.0414Z" stroke="#333333" stroke-width="0.5" />
                                </svg>
                            </div>
                            <P class="mb-0">Dedicated R&D and prototyping zone</P>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="Infrastructure_card">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="37" height="38" viewBox="0 0 37 38" fill="none">
                                    <path d="M13.1468 19.4808L9.95351 16.4123L8.38181 18.0509L13.2535 22.7285L22.8845 12.1953L21.2085 10.6633L13.1468 19.4808Z" fill="#333333" />
                                    <path d="M31.8363 16.696C31.8363 7.93081 24.7301 0.824707 15.965 0.824707C7.19985 0.824707 0.09375 7.93081 0.09375 16.696C0.09375 25.4612 7.19985 32.5673 15.965 32.5673C19.9391 32.5673 23.5625 31.0966 26.3473 28.6829L34.8026 37.1382L36.4072 35.5336L27.9519 27.0782C30.3656 24.2934 31.8363 20.67 31.8363 16.696ZM2.36334 16.696C2.36334 9.19615 8.46512 3.0943 15.965 3.0943C23.465 3.0943 29.5667 9.19608 29.5667 16.696C29.5667 24.1959 23.465 30.2977 15.965 30.2977C8.46512 30.2976 2.36334 24.1958 2.36334 16.696Z" fill="#333333" />
                                </svg>
                            </div>
                            <P class="mb-0">Fully equipped testing and inspection lab</P>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="Infrastructure_card">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="41" height="42" viewBox="0 0 41 42" fill="none">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M20.5006 0.492676C31.7751 0.492676 40.9895 9.70708 40.9895 20.9816C40.9895 32.256 31.7751 41.4704 20.5006 41.4704C9.22612 41.4704 0.0117188 32.256 0.0117188 20.9816C0.0117188 9.70708 9.22612 0.492676 20.5006 0.492676ZM20.5006 2.68439C30.564 2.68439 38.7978 10.9181 38.7978 20.9816C38.7978 31.045 30.564 39.2787 20.5006 39.2787C10.4372 39.2787 2.20343 31.045 2.20343 20.9816C2.20343 10.9181 10.4372 2.68439 20.5006 2.68439Z" fill="#333333" />
                                    <path d="M27.826 20.9488C27.826 20.8896 27.826 20.8237 27.826 20.7645L29.7544 22.6929C30.1822 23.1208 30.8733 23.1208 31.3011 22.6929C31.7289 22.2651 31.7289 21.5741 31.3011 21.1462L27.5035 17.3486C27.0757 16.9208 26.3846 16.9208 25.9568 17.3486L22.1591 21.1462C21.7313 21.5741 21.7313 22.2651 22.1591 22.6929C22.5869 23.1208 23.278 23.1208 23.7058 22.6929L25.6343 20.7645V20.9488C25.6343 22.8904 24.8445 24.6477 23.5742 25.9246C22.3039 27.1948 20.54 27.9846 18.5984 27.9846C16.6568 27.9846 14.8995 27.1948 13.6226 25.9246C12.3524 24.6543 11.5626 22.897 11.5626 20.9488C11.5626 19.0072 12.3524 17.2499 13.6226 15.973C14.6889 14.9068 16.0908 14.1828 17.6506 13.9788C19.0855 13.7879 18.7893 11.6159 17.3611 11.8068C15.3076 12.0832 13.4647 13.031 12.0694 14.4263C10.3976 16.0981 9.37085 18.4017 9.37085 20.9488C9.37085 23.4959 10.4042 25.7995 12.0694 27.4713C13.7411 29.143 16.0447 30.1698 18.5918 30.1698C21.139 30.1698 23.4426 29.1364 25.1143 27.4713C26.7861 25.7995 27.8128 23.4959 27.8128 20.9488H27.826Z" fill="#333333" />
                                </svg>
                            </div>
                            <P class="mb-0">Continuous process improvement & innovation</P>
                        </div>
                    </div>
                </div>
            </div>
            <!--<div class="col-lg-6 text-center">-->
            <!--    <div class="position-relative">-->
            <!--        <img src="{{ asset('public/front/img/round_vector1.png') }}" alt="" class="img-fluid">-->
            <!--        <img src="{{ asset('public/front/img/our-manufacturing.png') }}" alt="" class="img-fluid img-position2">-->
            <!--        <img src="{{ asset('public/front/img/paly-iocn.png') }}" alt="" class="img-fluid pay-ico2">-->
            <!--    </div>-->
            <!--</div>-->
            <div class="col-lg-5">
                <a href="{{ asset('https://www.youtube.com/watch?v=k4UdNdvoUGQ') }}" data-fancybox data-width="100%"
                    data-height="100%">
                    <img src="{{ asset('public/front/img/manufacture.png') }}" alt="our manu vid" class="img-fluid">
                </a>
            </div>
        </div>
    </div>
</section>
<section class="about-section  section-space">
    <div class="container">
        <div class="row gx-lg-5">
            <!--<div class="col-lg-6">-->
            <!--    <div class="position-relative">-->
            <!--        <img src="{{ asset('public/front/img/round_vector.png') }}" alt="" class="img-fluid">-->
            <!--        <img src="{{ asset('public/front/img/about-armstrong.png') }}" alt="" class="img-fluid img-position">-->
            <!--        <img src="{{ asset('public/front/img/paly-iocn.png') }}" alt="" class="img-fluid pay-ico1">-->
            <!--    </div>-->
            <!--</div>-->
            <div class="col-lg-5">
                <div class="position-relative ">
                    <a href="{{ asset('https://www.youtube.com/watch?v=hyyzInLP9tI') }}" data-fancybox data-width="100%"
                        data-height="100%">
                        <img src="{{ asset('public/front/img/about.png') }}" alt="about vid" class="img-fluid">
                    </a>
                    <div class="abt_left_counter counter_start">
                        <h2 class="count counter"  data-count="43" data-suffix="+">0</h2>
                        <p class="mb-0">YEARS OF <br>Experience</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <div class="mb-4">
                    <h2 class="main_head head_wrapper text-ddd">A Bit About Us</h2>
                    <p>Engineering precision, delivering excellence.Transforming the industrial packaging industry.</p>
                </div>
                <p>With over 40 years of experience in working for the industrial packaging industry, we are now a leading name as the top FIBC machine manufacturers in India. From FIBC machines and woven sack machinery to HDPE sack sewing solutions. Our FIBC machines are built for durability, precision, and efficiency.</p>
                <p>Every machine we deliver is designed, assembled, and tested in-house in our state-of-the-art workplace, meeting industrial standards for high-quality and powerful performance. Today we serve across 30 countries, not just with our machines, but even additional technical expertise through customization and after-sales support.</p>
                <div class="row mt-3 mt-lg-5 gy-md-0 gy-4 why_choseus_counter counter_start">
                    <div class="col-md-3 col-6">
                        <div class="counter_card">
                            <h2 class="count counter" data-count="70" data-suffix="+">70+</h2>
                            <p class="mb-0">Export <br> Countries</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="counter_card">
                            <h2 class="count counter" data-count="120" data-suffix="+">120+</h2>
                            <p class="mb-0">Talented <br> Team</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="counter_card">
                            <h2 class="count counter" data-count="80" data-suffix="+">80+</h2>
                            <p class="mb-0">Innovatoive <br> Products</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="counter_card">
                            <h2 class="count counter" data-count="5500" data-suffix="+">5500+</h2>
                            <p class="mb-0">Worldwide <br> Customer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-mt">
    <div class="container">
        <div class="text-center">
            <h2 class="main_head head_wrapper">Innovations We Deliver</h2>
        </div>
        <p class="text-center">
            Check out our FIBC machines built on innovation for speed, precision and excellence.
        </p>
        <div class="machine-tab-section py-2 py-xxl-5 py-md-3">
            <div class="row align-items-end machine-tab-wrapper">
                <!--<div class="tab-separator">-->
                <!--    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">-->
                <!--        <circle cx="11.7791" cy="11.1606" r="11.1311" fill="#E41E29" />-->
                <!--    </svg>-->
                <!--    <div class="tab-line"></div>-->
                <!--</div>-->
                <div class="col-md-3">
                    <ul class="nav flex-column machine-tabs scroll-tabs" id="machineTab" role="tablist">
                        @foreach($category as $index => $cat)
                            <li class="nav-item">
                                 <span><img src="{{ asset('/' . $cat->category_small_image ?? 'public/front/img/cp.png') }}" alt="product"></span>
                                <a class="nav-link {{ $index == 0 ? 'active' : '' }}" id="tab{{ $index + 1 }}-tab" data-bs-toggle="pill" href="#tab{{ $index + 1 }}" role="tab">
                                    {{ $cat->name }} <br>
                                     @if($cat->name == 'Mulch Film Punching' || $cat->name == 'Needle Loom')
                                                        Machine
                                                    @elseif($cat->name=='Spare Parts')
                                                    
                                                    @else
                                                        Machines
                                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class=" col-md-9">
                    <div class="tab-content" id="machineTabContent">
                        @foreach($category as $index => $cat)
                            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="tab{{ $index + 1 }}" role="tabpanel">
                                <div class="content-box d-flex align-items-center gap-4">
                                    <div class="machine-info">
                                        <p>{{ $cat->description }}</p>
                                       <a href="{{ route('products.listing', $cat->url) }}" class="text-danger fw-bold">View Details →</a>
                                    </div>
                                    <div class="machine-img position-relative">
                                        <img src="{{ asset('/' . $cat->category_image) }}" class="img-fluid" alt="{{ $cat->name }} Machines">
                            
                                            <!--<img src="{{ asset('public/front/img/red_circle.png') }}" alt="" class="img-fluid circle-img" >-->
                                            <div class="info-tag d-none d-md-flex">{{ $cat->short_desc }}</div>
                                            <img src="{{ asset('public/front/img/setting_vector.svg') }}" alt="setting vector" class="img-fluid setting_vector" >

                                            <!--<div class="info-tag">{{ $cat->short_desc }}</div>-->

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-pt">
    <div class="container">
        <div class="why-choose-us ">
            <div class="box box1" data-aos="zoom-in" data-aos-duration="1200">
                <div class="box1_wrapper">
                    <div>
                        <h2 class="sub_head">Proven Expertise</h2>
                        <p>40+ years delivering high-quality PP/PE machinery globally.
                        </p>
                    </div>
                    <img src="{{ asset('public/front/img/inhouse.svg') }}" alt="inhouse" class="img-fluid">
                </div>
            </div>
            <div class="box box2" data-aos="fade-down" data-aos-duration="1300">
                <h2 class="sub_head">Innovative Solutions</h2>
                <p>Cutting-edge technology for maximum productivity and efficiency.</p>
            </div>
            <div class="box box3" data-aos="fade-down" data-aos-duration="1400">
                <div class="box3_wrapper gap-0 row">
                    <img src="{{ asset('public/front/img/tbilw.png') }}" alt="tbilw" class="img-fluid col-md-5">
                    <div class="col-md-7 mt-3 mt-md-0">
                        <h2 class="sub_head">End-to-End Offerings</h2>
                        <p>Comprehensive machines and spare parts!! All under one roof.</p>
                    </div>
                </div>
            </div>
            <div class="box box4" data-aos="zoom-in" data-aos-duration="1500">
                <div class="box3_wrapper gap-0 row">
                    <img src="{{ asset('public/front/img/ftgd.svg') }}" alt="energy efficient" class="img-fluid col-md-5">
                    <div class="col-md-7 mt-3 mt-md-0">
                        <h2 class="sub_head">Global Reach</h2>
                        <p>Trusted partner across 70+ countries with local support.</p>
                    </div>
                </div>
            </div>
            <div class="box box5" data-aos="zoom-in-up" data-aos-duration="1600">
                <h2 class="main_head head_wrapper mx-auto">Why Choose Us</h2>
                <p>Armstrong is more than just a machine manufacturer — we’re your <br> long-term technology partner in
                    industrial packaging.</p>
            </div>
            <div class="box box6" data-aos="fade-up" data-aos-duration="1700">
                <div class="box1_wrapper">
                    <div>
                        <h2 class="sub_head">Durable Design</h2>
                        <p>Heavy-duty machinery built for long-lasting performance.
                        </p>
                    </div>
                    <img src="{{ asset('public/front/img/Energy-Efficient.svg') }}" alt="ftgd" class="img-fluid">
                </div>
            </div>
            <div class="box box7" data-aos="fade-up" data-aos-duration="1800">
                <h2 class="sub_head">Customer Focused</h2>
                <p>Tailored solutions and dedicated service for every client.</p>
            </div>
        </div>
    </div>
</section>
<section class="section-pt">
    <div class="container">
        <div class=" help-card">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="main_head text-white mb-3"> Ready to upgrade your production?</h2>
                    <P class="help_card_subtext">Our experts are here to get you innovative finishing solutions that drive performance and reliability.</P>
                    <div class=" mt-5">
                        <a class="need-request"  href="#" data-bs-toggle="modal" data-bs-target="#exampleModal"> Get A Quote • </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="how-it-works section-pt">
    <div class="container-fluid px-0">
        <div class="text-center">
            <h2 class="main_head head_wrapper">How It Works</h2>
        </div>
        <p class="text-center">Our Process: From Idea to Installation</p>

        <!-- Owl Slider -->
        <div class="how-slider owl-carousel">
            @foreach($steps as $step)
            <div class="slide-content">
                <div class="image-circle">
                    <img src="{{ asset('/'.$step->image) }}" alt="{{  str_replace(['-', '_'],' ', pathinfo($step->alt_tag, PATHINFO_FILENAME)) }}">
                </div>
                <div class="slide-text">
                    <h3>{{ $step->title }}</h3>
                    <div>{!! $step->description !!}</div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Custom Arrows -->
        <div class="custom_arrow">
            <img src="{{ asset('public/front/img/arrow_left.svg') }}" alt="Previous" class="img-fluid custom-prev">
            <img src="{{ asset('public/front/img/arrow_right.svg') }}" alt="Next" class="img-fluid custom-next">
        </div>
    </div>
</section>

<section class="section-pt">
    <div class="container">
        <div class="text-center ">
            <h2 class="main_head head_wrapper">Latest Insights & Updates</h2>
            <p>
                We’re proud to serve leading brands across manufacturing, agriculture, food processing, and industrial packaging.
            </p>
        </div>
        <div class="d-none d-lg-block">
            <div class="row gx-5 pt-5">
    @foreach($blogs->take(3) as $item)
        <div class="col-md-4">
            <div class="news-card">
                {{-- Image position: First or Last --}}
                @if($loop->iteration == 2)
                    {{-- Title first for second card --}}
                    <p class="news-title pt-0"><a href="{{ route('blogs.detail', $item->url) }}">{{ $item->title }}</a></p>
                    <hr>
                    <p class="new_date">{{ \Carbon\Carbon::parse($item->date)->format('F j, Y') }}</p>
                    
                   <a href="{{ route('blogs.detail', $item->url) }}"> <img src="{{ asset($item->front_image ? '/' . $item->front_image : 'public/front/img/news2.png') }}" alt="news" class="img-fluid"></a>
                @else
                    {{-- Image first for other cards --}}
                    <a href="{{ route('blogs.detail', $item->url) }}"><img src="{{ asset($item->front_image ? '/' . $item->front_image : 'public/front/img/news.png') }}" alt="news" class="img-fluid"></a>
                    <p class="news-title"><a href="{{ route('blogs.detail', $item->url) }}">{{ $item->title }}</a></p>
                    <hr>
                    <p class="new_date">{{ \Carbon\Carbon::parse($item->date)->format('F j, Y') }}</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
        </div>
        <!--mobile slider-->
        <div class="d-block d-lg-none">
            <div class="owl-carousel team-carousel owl-theme pt-3">
                @foreach($blogs as $item)
                    <div class="col-lg-12 item">
                        <div class="news-card">
                            @if($loop->iteration % 2 == 0)
                                {{-- Even cards: Title first --}}
                                <a href="{{ route('blogs.detail', $item->url) }}"><img src="{{ asset($item->front_image ? '/' . $item->front_image : 'public/front/img/news.png') }}"
                                     alt="news" class="img-fluid mb-3"></a>
                                <p class="news-title pt-0">
                                    <a href="{{ route('blogs.detail', $item->url) }}">{{ $item->title }}</a>
                                </p>
                                <hr>
                                <p class="new_date">
                                    {{ \Carbon\Carbon::parse($item->date)->format('F j, Y') }}
                                </p>
                                
                            @else
                                {{-- Odd cards: Image first --}}
                                <a href="{{ route('blogs.detail', $item->url) }}"><img src="{{ asset($item->front_image ? '/' . $item->front_image : 'public/front/img/news.png') }}"
                                     alt="news" class="img-fluid mb-3"></a>
                                <p class="news-title">
                                    <a href="{{ route('blogs.detail', $item->url) }}">{{ $item->title }}</a>
                                </p>
                                <hr>
                                <p class="new_date">
                                    {{ \Carbon\Carbon::parse($item->date)->format('F j, Y') }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div
        </div>
    </div>
    </div>
</section>
@include('layouts.frontfooter')