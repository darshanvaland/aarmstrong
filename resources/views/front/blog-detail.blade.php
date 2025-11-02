@include('layouts.frontheader')
<section class="breadcrumb_wrapper">
    <div class="container">
        <nav aria-label="breadcrumb">
        <ol class="breadcrumb custom-breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('blog')}}">Blogs</a></li>
            {{-- <li class="breadcrumb-item active" aria-current="page">Certificates</li> --}}
        </ol>
    </nav>
    <div class="setting_vector_icon">
        <h1 class="heading">{{$blog->title}}</h1>
        <img src="{{ asset('public/front/img/setting_vector.svg') }}" alt="setting vector" class="img-fluid setting-wrapper">
    </div>
    </div>
</section>
<section class="">
    <div class="container">
        <div class="text-center my-5">
            <img src="{{asset('/'.$blog->detail_image)}}" alt="blog" class="img-fluid">
        </div>
        <div class="blog_detail_wrapper">
            <div class="row">
                <div class="col-lg-2">
                    <div class="blog_date">
                        <h2 class="hero-title">{{ \Carbon\Carbon::parse($blog->date)->format('d') }}</h2>
                        <h6>{{ strtoupper(\Carbon\Carbon::parse($blog->date)->format('F Y')) }}</h6>
                    </div>
                </div>
                <div class="col-lg-10">
                    <!--<h2 class="sub_head">{{$blog->title}}</h2>-->
                    <!--<p><Strong>Introduction</Strong></p>-->
                    <p>{!! $blog->short_description !!}</p>

                    <p>{!! $blog->detail_description !!}</p>
                    @if(!empty($blog->cta_image))
                        <a href="{{ route('contact') }}">
                            <img src="{{ asset('/' . $blog->cta_image) }}" alt="cta" class="img-fluid mb-3">
                        </a>
                    @endif
                    {!! $blog->conclusion !!}
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-mt">
    <div class="container">
        <div class="row justify-content-center my-lg-5">
            <div class="col-lg-8 text-center">
                <h2 class="main_head head_wrapper">Blogs You may also like</h2>
                <p>Explore more articles on innovation, engineering, and industry leadership.</p>
            </div>
        </div>
        <div class="blog_list_slider owl-theme owl-carousel">
            @foreach($blogs as $otherBlog)
                <div class="blogs_card">
                    <a href="{{ route('blogs.detail', $otherBlog->url) }}">
                        <img src="{{ asset('/'.$otherBlog->front_image) }}" alt="otherBlog" class="img-fluid">
                    </a>
                    <div class="blogs_card_bt">
                        <p>{{ \Carbon\Carbon::parse($otherBlog->date)->format('F j, Y') }}</p>
                        <div class="blogs_content">
                           <a href="{{ route('blogs.detail', $otherBlog->url) }}">
                                <h3 class="blogs-title">{{ $otherBlog->title }}</h3>
                           </a>
                            <span>
                                <a class="arrow_circle" href="{{ route('blogs.detail', $otherBlog->url) }}">
                                    <img src="{{ asset('public/front/img/arrow.png') }}" alt="arrow" class="img-fluid arrow_icon">
                                </a>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- Custom Navigation Buttons -->
        <div class="custom-nav">
            <div id="customPrev">                
                <a class="arrow_circle">
                    <img src="{{asset('public/front/img/arrow.png')}}" alt="arrow" class="img-fluid arrow_icon" style="transform: scaleX(-1);">
                </a> 
                Previous
            </div>
            <div id="customNext">
                 Next
                <a class="arrow_circle">
                    <img src="{{asset('public/front/img/arrow.png')}}" alt="arrow" class="img-fluid arrow_icon">
                </a>               
            </div>
        </div>
    </div>
</section>
@include('layouts.frontfooter')