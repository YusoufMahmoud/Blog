<!DOCTYPE html>
<html lang="en">
@include("theme.partials.head")
<body>
  <!--================Header Menu Area =================-->
 @include("theme.partials.header")
  <!--================Header Menu Area =================-->
  
  <main class="site-main">

    
 
@yield("content")

  @include("theme.partials.footer")

  @include("theme.partials.scripts")
</body>
</html>
