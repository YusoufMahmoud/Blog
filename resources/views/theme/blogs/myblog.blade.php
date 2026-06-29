@extends('theme.master')
@section('hero','My-Blog')
{{-- @section('contact-active','active') --}}
=@section('content')
@include('theme.partials.hero')
  <!-- ================ contact section start ================= -->

 @if (session('delete'))
    
<div class="alert alert-success">
{{ session("delete") }}
</div>
@endif 



  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <table class="table">
  <thead>
    <tr>
      <th scope="col">Title</th>
      <th scope="col" width="15%">Action</th>
    </tr>
  </thead>
  <tbody>
@foreach ($blogs as $blog )
  
<tr>
  <td>

      <a href="{{ route("singleblog",["id"=>$blog->id]) }}"   target="_blank">{{ $blog->name }}</a>
  </td>
  <td>
        <a href="{{ route("blog.edit",["blog"=>$blog]) }}" class="btn btn-sm btn-primary mr-2">Edit</a>
                    
        <form action="{{ route("blog.destroy",["blog"=>$blog]) }}" class="d-inline" method="POST">
     @csrf
     @method("DELETE")
<button type="#" class="btn btn-sm btn-danger">Delete</button>
        </form>



  </td>
</tr>
@endforeach
 
  </tbody>


</table>
        </div>
      </div>
    </div>
     <div class="row">
              <div class="col-lg-12">
           
              </div>
            </div>


           <div class="row">
              <div class="col-lg-12">
                  {{ $blogs->render("pagination::bootstrap-4") }}
              </div>
            </div>
          </div>

  </section>
	<!-- ================ contact section end ================= -->



@endsection
