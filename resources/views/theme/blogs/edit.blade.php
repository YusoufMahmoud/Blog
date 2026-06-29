@extends('theme.master')
@section('hero','Edit-Blog')
{{-- @section('contact-active','active') --}}
@section('content')
@include('theme.partials.hero')
  <!-- ================ contact section start ================= -->
  <section class="section-margin--small section-margin">
    <div class="container">
      <div class="row">
        <div class="col-12">
          <form enctype="multipart/form-data" action="{{ route("blog.update",["blog"=>$blog]) }}" class="form-contact contact_form"  method="POST" id="contactForm" novalidate="novalidate">
             @csrf
             @method("PUT")
            @if (session('edit'))
    
<div class="alert alert-success">
{{ session("edit") }}
</div>
@endif
             <div class="form-group">
               <input class="form-control border" name="name" value="{{ $blog->name}}" id="name" type="text" placeholder="Enter your name">
               <x-input-error :messages="$errors->get('name')" class="mt-2" />
               </div>




               <div class="form-group">
               <input class="form-control border" name="image" value="{{old("image")}}" id="image" type="file" placeholder="Enter your image">
               <x-input-error :messages="$errors->get('image')" class="mt-2" />
               </div>
            


               
               <div class="form-group" >
                <select name="category_id" id=""  >
                  @if (count($category)>0)
                  @foreach ($category as $cat)
                  <option  value="{{ $cat->id }}" @if($cat->id==$blog->category_id)selected @endif >{{ $cat->name }}</option>
                  @endforeach
                  @endif
                </select>

                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
               </div>



              <div class="form-group" >
                <textarea name="description"    id="" cols="30" rows="10" >{{ $blog->description }}</textarea>
               <x-input-error  :messages="$errors->get('description')" class="mt-2" />
               </div>
            

            <div class="form-group text-center text-md-right mt-3">
              <button type="submit" class="button button--active button-contactForm">Submmit</button>            
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
	<!-- ================ contact section end ================= -->
@endsection
