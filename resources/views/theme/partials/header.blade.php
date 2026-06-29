 @php
   $category=App\Models\Category::all();
 @endphp
 <header class="header_area">
    <div class="main_menu">
      <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container box_1620">
          <!-- Brand and toggle get grouped for better mobile display -->
          <a class="navbar-brand logo_h" href="index.html"><img src="{{asset("assets")}}/img/logo.png" alt=""></a>
          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
          </button>
          <!-- Collect the nav links, forms, and other content for toggling -->
          <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
            <ul class="nav navbar-nav menu_nav justify-content-center">
              <li class="nav-item @yield("home")"><a class="nav-link" href="{{ route("theme.index") }}">Home</a></li> 
              <li class="nav-item @yield("category") submenu dropdown">
                <a href="#" class="nav-link   dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                  aria-expanded="false">Categories</a>
                <ul class="dropdown-menu  ">
                  @foreach ($category as $cat )
                    
                  <li class="nav-item "><a class="nav-link" href="{{ route("theme.category",["id"=>$cat->id]) }}">{{ $cat->name }}</a></li>
                  @endforeach
                </ul>
              </li>
              <li class="nav-item @yield("contact")"><a class="nav-link" href="{{ route("theme.contact") }}">Contact</a></li>
            </ul>
            
              @if(!Auth::check())
            
            <ul class="nav navbar-nav navbar-right navbar-social">
                <a href="{{ route("register") }}" class="btn btn-sm btn-warning">Register / Login</a>
                <!-- <li class="nav-item submenu dropdown">
                  <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                  aria-expanded="false">Welcome User</a>
                  <ul class="dropdown-menu">
                    <li class="nav-item"><a class="nav-link" href="blog-details.html">My Blogs</a></li>
                  </ul>
                </li> -->
              </ul>
              @else
<a href="{{ route("blog.create") }}" class="btn btn-sm btn-primary mr-2">Add New</a>
                     <ul class="nav navbar-nav navbar-right navbar-social">
              <li class="nav-item submenu dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                  {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu">
                  <li class="nav-item"><a  href="{{ route("myblog") }}" class="nav-link" >My Blogs</a></li>
                  <li class="nav-item">
                    <form action="{{ route('logout') }}" method="post" class="d-inline">
                      @csrf
                      <button type="submit" class="nav-link btn btn-link" style="display: block; width: 100%; text-align: left; padding: 10px 20px;">
                        Log Out
                      </button>
                    </form>
                  </li>
                </ul>
              </li> 
            </ul>

            @endif

          </div> 
        </div>
      </nav>
    </div>
  </header>