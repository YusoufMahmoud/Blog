@extends("theme.master")
@section("home","active")
@section("content")
  <!--================Hero Banner start =================-->  
    <section class="mb-30px">
      <div class="container">
        <div class="hero-banner">
          <div class="hero-banner__content">
            <h3>Tours & Travels</h3>
            <h1>Amazing Places on earth</h1>
            <h4>December 12, 2018</h4>
          </div>
        </div>
      </div>
    </section>
    <!--================Hero Banner end =================-->  

 <!--================ Blog slider start =================-->  
    <section>
      <div class="container">
        <div class="owl-carousel owl-theme blog-slider">
          @foreach ($blogs as $blog )
            
          <div class="card blog__slide text-center">
            <div class="blog__slide__img">
              <img class="card-img rounded-0" src="{{asset("storage/blogs/$blog->image")}}" alt="">
            </div>
            <div class="blog__slide__content">
              <a class="blog__slide__label" href="#">{{ $blog->category->name }}</a>
              <h3><a href="{{ route("singleblog",["id"=>$blog->id]) }}">{{ $blog->description }}</a></h3>
              <p>{{ $blog->created_at->format("d M Y ") }}</p>
            </div>
          </div>
          @endforeach
        
        </div>
      </div>
    </section>
    <!--================ Blog slider end =================--> 





     <!--================ Start Blog Post Area =================-->
    <section class="blog-post-area section-margin mt-4">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            @foreach ($blogs as $blog )
              
            <div class="single-recent-blog-post">
              <div class="thumb">
                <img class="img-fluid" src="{{asset("storage/blogs/$blog->image")}}" alt="">
                <ul class="thumb-info">
                  <li><a href="#"><i class="ti-user"></i>{{$blog->name  }}</a></li>
                  <li><a href="#"><i class="ti-notepad"></i>{{ $blog->created_at->format("d M Y") }}</a></li>
                  <li><a href="#"><i class="ti-themify-favicon"></i>{{ $blog->description }}</a></li>
                </ul>
              </div>
              <div class="details mt-20">
                <a href="blog-single.html">
                  <h3>Woman claims husband wants to name baby girl
                    after his ex-lover sparking.</h3>
                </a>
                <p>Over yielding doesn't so moved green saw meat hath fish he him from given yielding lesser cattle were fruitful lights. Given let have, lesser their made him above gathered dominion sixth. Creeping deep said can't called second. Air created seed heaven sixth created living</p>
                <a class="button" href="{{ route("singleblog",["id"=>$blog->id]) }}">Read More <i class="ti-arrow-right"></i></a>
              </div>
            </div>
            @endforeach
          </div>
          

                
  
          <!-- Start Blog Post Siddebar -->
          
             @include("theme.partials.siddebar")
        
          <!-- End Blog Post Siddebar -->
          <div class="row">
              <div class="col-lg-12">
                  {{ $blogs->render("pagination::bootstrap-4") }}
              </div>
            </div>
          </div>


        </div>
        
    </section>
    <!--================ End Blog Post Area =================-->


@endsection
