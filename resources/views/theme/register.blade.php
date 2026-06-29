@extends("theme.master")
@section("hero","Register")
@section("content")
<!--================ Hero sm banner start =================-->  
  @include("theme.partials.hero")
  <!--================ Hero sm banner end =================--> 

  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <form action="{{ route("register.store") }}" method="POST" class="form-contact contact_form"   id="contactForm" novalidate="novalidate">
            @csrf
            <div class="row">
              <div class="col-6">
                <div class="form-group">
                  @error("name")
                    <span class="text-danger">
                      {{ $message }}

                    </span>
                  @enderror

                  <input class="form-control border" name="name" id="name" type="text" placeholder="Enter your name">
                </div>
                <div class="form-group">
                  @error("email")
                    <span class="text-danger">
                      {{ $message }}

                    </span>
                  @enderror

                  <input class="form-control border" name="email" id="email" type="email" placeholder="Enter email address">
                </div>
              </div>
              <div class="col-6">
                <div class="form-group">
                  <input class="form-control border" name="password" id="name" type="password" placeholder="Enter your password">
                </div>
                <div class="form-group">
                  <input class="form-control border" name="password_confirmation" type="password" placeholder="Enter your password confirmation">
                </div>
              </div>
            </div>
            <div class="form-group text-center text-md-right mt-3">
              <button type="submit" class="button button--active button-contactForm">Register</button>
<a href="{{ route("login") }}">Login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
	<!-- ================ contact section end ================= -->
@endsection
