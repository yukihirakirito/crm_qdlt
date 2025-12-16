<div class="d-flex flex-column flex-md-row align-items-center p-3 px-md-4 mb-3 bg-white border-bottom shadow-sm">
    <h5 class="my-0 mr-md-auto font-weight-normal">
        <img src="{{  asset(config('app.logo_path')) }}" alt="homepage" class="dark-logo" style="height:70px" />
    </h5>
    <nav class="my-2 my-md-0 mr-md-3">
        @if(session('user'))
            <a class="p-2 text-dark" href="{{ route('student.home') }}">Sinh viên</a>
        @else
            <a class="p-2 text-dark" href="#" data-toggle="modal" data-target="#exampleModalCenter">Sinh viên</a>
        @endif
    </nav>
</div>
