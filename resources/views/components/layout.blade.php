<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>IdeaSpace - Turn Your Ideas Into Reality</title>
    
    <link rel="icon" type="image/svg+xml"
      href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body>
  <x-navbar />
<div class="container">
    {{-- <div class="row">
        <button class="btn btn-primary"
                x-data
                @click= "$dispatch('open model',{'name' : 'create idea'})"
        >Hello</button>
    </div> --}}
    
  @session('success')
    <div class="row">
        <div 
        class="offset-4 mt-3 col-5 alert alert-success alert-dismissible " 
        x-data="{ show: true }"
        x-init = "setTimeout(() => show = false, 3000)"
        x-show = "show"
        role="alert"        
        x-transition.opocity.duration.500ms
        >
            {{ $value }}
        </div>
    </div>
@endsession
</div>
  

  

 {{-- <div x-data="{ 'show':false }">
    <p x-show="show">Can you see me?</p>
    <button @click="show = !show" class="btn btn-primary">Toggle</button>
 </div> --}}

  {{ $slot }}






  {{-- Footer --}}
  <footer class="bg-dark text-white py-4">
    <div class="container text-center">

            <h5 class="fw-bold">
                <i class="bi bi-lightbulb-fill text-warning"></i>
                IdeaSpace
            </h5>

            <p class="text-white-50 mb-2">
                Think big. Start small. Make it happen.
            </p>

            <small class="text-white-50">
                &copy; {{ date('Y') }} IdeaSpace. All rights reserved.
            </small>

        </div>
    </footer>

</body>
</html>
