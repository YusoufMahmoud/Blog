@extends("theme.master")
@section("hero","singleBlog")
@section("content")
@include("theme.partials.hero")

@php
    $comment=App\Models\Comment::all();
@endphp
<section class="blog-post-area section-margin">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
          <div class="main_blog_details">
              <img class="img-fluid" src="{{asset("storage/blogs/$blog->image")}}" alt="">
              <a href="#"><h4>Cartridge Is Better Than Ever <br /> A Discount Toner</h4></a>
              <div class="user_details">
                <div class="float-right mt-sm-0 mt-3">
                  <div class="media">
                    <div class="media-body">
                      <h5>{{ $blog->name }}</h5>
                      <p>{{ $blog->created_at->format("d M Y ") }}</p>
                    </div>
                    <div class="d-flex">
                      <img width="42" height="42" src="{{asset("assets")}}/img/avatar.png" alt="">
                    </div>
                  </div>
                </div>
              </div>
              <p>
                {{ $blog->description }}
              </p>

            </div>
        
            <div class="comments-area">
                <h4>{{ count($blog->comments) }}</h4>
                @if(count($blog->comments)>0)
                @foreach ($comment as $comments)
                @if($comments->blog_id==$blog->id)
                         
                     <div class="comment-list">
                         <div class="single-comment justify-content-between d-flex">
                             <div class="user justify-content-between d-flex">
                                 <div class="thumb">
                                     <img src="{{asset("assets")}}/img/avatar.png" width="50px">
                                 </div>
                                 <div class="desc">
                                     <h5><a href="#">{{ $comments->name }}</a></h5>
                                     <p class="date">{{ $comments->created_at->format("d M Y") }} </p>
                                     <p class="comment">
                                        {{ $comments->subject }}
                                     </p>
                                 </div>
                             </div>
                         </div>
                     </div>
                     @endif
                     @endforeach
                @endif
                  
               	 
                                                       				
            </div>

            <div class="comment-form">
                <h4>Leave a Reply</h4>
                <form action="{{ route("single.store",["id"=>$blog->id]) }}" method="POST"> 
                    @csrf
                             @if (session('comment'))
    <div class="alert alert-success">
        {{ session('comment') }}
    </div>
@endif 
                    <div class="form-group form-inline">
                      <div class="form-group col-lg-6 col-md-6 name">
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Name'">
                      </div>
                      <div class="form-group col-lg-6 col-md-6 email">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter email address'">
                      </div>										
                    </div>
                    <div class="form-group">
                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Subject'">
                    </div>
                    <div class="form-group">
                        <textarea class="form-control mb-10" rows="5" name="message" name="Message" placeholder="message" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Messege'" ></textarea>
                    </div>
                    <button>Comment</button>	
                </form>
            </div>
      </div>

      <!-- Start Blog Post Siddebar -->
      @include("theme.partials.siddebar")
      <!-- End Blog Post Siddebar -->
    </div>
</section>
@endsection

