@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-4">@yield('policy_title')</h1>
                    <div class="policy-content text-muted">
                        @yield('policy_body')
                    </div>
                    <p class="small text-muted mt-4 mb-0">Last updated: {{ date('F j, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
