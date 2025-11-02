@include('layouts.frontheader')


<section class="breadcrumb_wrapper">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb custom-breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="Javascript:Void(0)">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
            </ol>
        </nav>
        <div class="setting_vector_icon">
            <h1 class="heading">{{ $category->name }}
             @if($category->name == 'Mulch Film Punching' || $category->name == 'Needle Loom')
                                                            Machine
                                                        @elseif($category->name=='Spare Parts')
                                                        
                                                        @else
                                                            Machines
                                                        @endif
            </h1>
            <img src="{{ asset('public/front/img/setting_vector.svg') }}" alt="setting vector" class="img-fluid setting-wrapper">
        </div>
    </div>
    <!-- Search Button -->
<div class="search_button"data-bs-toggle="modal" data-bs-target="#SearchModal">
    <i class="fas fa-search"></i>
</div>
<!-- Search Modal -->
<!-- Modal -->
<div class="modal SearchModalbox fade" id="SearchModal" tabindex="-1" aria-labelledby="SearchModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-body">
        <div class=" Searchbody">
            <div class="search_box position-relative">
          <input type="text" id="searchInput" class="form-control ps-5" placeholder="Search...">
          <i class="fas fa-search position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: #888;"></i>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="search_suggestions" id="searchSuggestions"></div>
      </div>
    </div>
  </div>
</div>

</section>

<section class="section-pt">
    <div class="container">
        <div class="row">
            @forelse($products as $product)
                @php
                    $images = [];

                    // Decode front_image if it's JSON array
                    if(!empty($product->front_image)) {
                        $decoded = json_decode($product->front_image, true);
                        if(is_array($decoded)) {
                            $images = $decoded; // multiple images
                        } else {
                            $images = [$product->front_image]; // single image
                        }
                    }
                    // Fallback to related images if front_image is empty
                    elseif($product->images->isNotEmpty()) {
                        $images = $product->images->pluck('image')->toArray();
                    }
                @endphp

                <div class="col-mb-6 col-lg-4 mb-4 product_card">

                    @if(count($images) > 1)
                        {{-- Multiple images: slider (no link) --}}
                        <div class="spare_par_slider owl-carousel owl-theme  product_card_img overflow-hidden">
                            @foreach($images as $img)
                                <img src="{{ asset('public/admin/product/front_image/' . $img) }}"
                                     alt="{{ str_replace(['-', '_'],' ', pathinfo($img, PATHINFO_FILENAME)) }}"
                                     class="img-fluid  mb-2">
                            @endforeach
                        </div>

                    @elseif(count($images) === 1)
                        {{-- Single image (clickable) --}}
                        <a href="{{ route('products.detail', $product->url) }}">
                            <img src="{{ asset('public/admin/product/front_image/' . $images[0]) }}"
                                 alt="{{ str_replace(['-', '_'],' ', pathinfo($images[0], PATHINFO_FILENAME)) }}"
                                 class="img-fluid product_card_img">
                        </a>

                    @else
                        {{-- No image (clickable) --}}
                        <a href="{{ route('products.detail', $product->url) }}">
                            <img src="{{ asset('public/front/img/no-image.png') }}"
                                 alt="{{ $product->product_name }}"
                                 class="img-fluid product_card_img">
                        </a>
                    @endif

                    {{-- ✅ Product content --}}

                    <!------------------->
                    
                    <div class="product-contant">
                        @if(count($images) > 1)
                            {{-- Multiple images → no link --}}
                          
                                <h3 class="news-title">{{ $product->product_name }}</h3>
                           
                        @else
                            {{-- Single / no image → linked --}}
                            <a href="{{ route('products.detail', $product->url) }}">
                                <h3 class="news-title">{{ $product->product_name }}</h3>
                            </a>
                        @endif

                        <span>
                            @if(count($images) > 1)
                                {{-- No link --}}
                                 <a class="request_btn px-3 py-1" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal2" data-product="{{ $product->product_name }}">
                                <span>Enquire Now</span>
                            </a>
                            @else
                                {{-- Linked --}}
                                <a class="arrow_circle" href="{{ route('products.detail', $product->url) }}">
                                    <img src="{{ asset('public/front/img/arrow.png') }}" 
                                         alt="arrow" 
                                         class="img-fluid arrow_icon">
                                </a>
                            @endif
                        </span>
                        
                    </div>
                    
                    <!---------------->

                </div>
            @empty
                <p class="text-center">No products found in this category.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="section-pt">
    <div class="container">
        <div class="help-card">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="main_head text-white mb-3">Need Help Finding the Right Machine?</h2>
                    <p class="help_card_subtext">Our experts are here to guide you with personalized solutions.</p>
                    <div class="mt-5">
                        <a class="need-request" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Request a Quote • </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-pt">
    <div class="container">
        <div class="row justify-content-center">
            <div class="text-center">
                <img src="{{ asset('public/front/img/fibca-iftex.svg') }}" alt="fibca iftex" class="img-fluid">
            </div>
        </div>
    </div> 
</section>
<script>
    window.PRODUCTS = @json($productsForJs);
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const suggestionsBox = document.getElementById('searchSuggestions');

    let ajaxTimer;

    searchInput.addEventListener('keyup', function () {
        const query = this.value.trim();

        clearTimeout(ajaxTimer);

        if (query.length < 3) {
            suggestionsBox.innerHTML = '';
            return;
        }

        // Small delay (debounce) before request
        ajaxTimer = setTimeout(() => {
            fetch(`{{ route('products.search') }}?q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(products => {
                    if (products.length === 0) {
                        suggestionsBox.innerHTML = '<p>No matching products found.</p>';
                        return;
                    }

                    suggestionsBox.innerHTML = products.map(product => `
                        <div class="suggestion-item d-flex align-items-center mb-2" style="cursor:pointer;" onclick="window.location.href='${product.url}'">
                            <img src="${product.image}" alt="${product.name}" style="width:40px; height:40px; object-fit:cover; margin-right:10px;">
                            <span>${product.name}</span>
                        </div>
                    `).join('');
                })
                .catch(err => {
                    console.error(err);
                    suggestionsBox.innerHTML = '<p>Error fetching products.</p>';    
                });
        }, 300); // debounce 300ms
    });
});
</script>
<script>
    
</script>

@include('layouts.frontfooter')
