  @php
   $category=App\Models\Category::all();
   $blogs=App\Models\Blog::latest()->take(4)->get();
  @endphp
  <!-- Start Blog Post Siddebar -->
          <div class="col-lg-4 sidebar-widgets">
              <div class="widget-wrap">
                <div class="single-sidebar-widget newsletter-widget">
                  <h4 class="single-sidebar-widget__title">Newsletter</h4>
                  <div class="form-group mt-30">
                    <div class="col-autos">
                                     @if (session('subscriber'))
    
<div class="alert alert-success">
{{ session("subscriber") }}
</div>
@endif
                    <form action="{{ route("subcriber") }}" method="POST">
                      @csrf


                      <input type="text" class="form-control" name="email" id="inlineFormInputGroup" placeholder="Enter email" onfocus="this.placeholder = ''"
                        onblur="this.placeholder = 'Enter email'">
                    </div>
                  </div>
                  <button class="bbtns d-block mt-20 w-100">Subcribe</button>
                   <x-input-error :messages="$errors->get('email')" class="mt-2" />

                </div>
                      
                    </form>

                <div class="single-sidebar-widget post-category-widget">
                  <h4 class="single-sidebar-widget__title">Category</h4>
                  <ul class="cat-list mt-20">
                    @foreach ($category as $cat )
                      
                    <li>

                      <a href="{{ route("theme.category",["id"=>$cat->id]) }}" class="d-flex justify-content-between">
                        <p>{{ $cat->name }}</p>
                        <p>{{ count($cat->blogs) }}</p>
                      </a>

                    </li>
                    @endforeach

                  

                    

                  

                  

                  </ul>
                </div>

                <div class="single-sidebar-widget popular-post-widget">
                  <h4 class="single-sidebar-widget__title">Recent Post</h4>
                  <div class="popular-post-list">
                    @foreach ($blogs as $blog )
                      
                    <div class="single-post-list">
                      <div class="thumb">
                        <img class="card-img rounded-0" src="{{asset("storage/blogs/$blog->image")}}" alt="">
                        <ul class="thumb-info">
                          <li><a href="#">{{ $blog->description }}</a></li>
                          <li><a href="#">{{ $blog->created_at->format("d M Y") }}</a></li>
                        </ul>
                      </div>
                      <div class="details mt-20">
                        <a href="{{ route("singleblog",["id"=>$blog->id]) }}">
                          <h6>{{ $blog->name }}</h6>
                        </a>
                      </div>
                    </div>
                    @endforeach

                   

                  </div>
                </div>
              </div>
          </div>
          <!-- End Blog Post Siddebar -->