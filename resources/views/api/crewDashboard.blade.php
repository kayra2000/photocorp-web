
<!-- header Start -->

@extends('api.layout.app')
@section('content')


<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            @include('api.layout.alerts')
            <h1 class="text-center">{{ $breadcrumbTitle }}</h1>


            @if(session('user_role') == 'crew')
                <p class="text-center">Welcome to the Crew Dashboard</p>
            @elseif(session('user_role') == 'editor')
                <p class="text-center">Welcome to the Editor Dashboard</p>
            @elseif(session('user_role') == 'both')
                <p class="text-center">Welcome to the Crew & Editor Dashboard</p>
            @else
                <p class="text-center">Welcome to the Dashboard</p>
            @endif

        </div>
    </div>
</div>



<!-- Footer Start -->
@endsection
<!-- Footer End -->