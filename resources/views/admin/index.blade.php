@extends('admin.admin_master')
@section('admin')
{{-- <meta http-equiv="refresh" content="30" /> --}}
<!-- Content Header (Page header) -->

<!-- /.content-header -->

<!-- Main content -->
<style>

</style>
<br>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            @php
            $iconMap = [
            'My Profile' => 'fas fa-id-card',
            'My Salary' => 'fas fa-envelope-open-text',
            'E-Resources' => 'fas fa-book-reader',
            'Downloads' => 'fas fa-cloud-download-alt',
            'HRMS' => 'fas fa-chalkboard-teacher',
            'Vehicle Pass Admin' => 'fas fa-clipboard-check',
            'Research Allowance' => 'fas fa-hand-holding-usd',
            'USJNet Admin' => 'fas fa-user-shield',
            'Add Email to Database' => 'fas fa-shield-alt',
            'FGS MIS' => 'fas fa-desktop',
            'SIMS' => 'fas fa-th-large',
            'Welfare' => 'far fa-compass',
            ];
            @endphp

            @forelse ($applications as $app)
            <div class="col-lg-3 col-6 mb-4">
                {{-- Construct the OAuth authorization URL for this specific client --}}
                @php
                $ssoBaseUrl = rtrim(config('sso.base_url') ?? env('SSO_BASE_URL', 'http://localhost:8000'), '/');

                // The callback URL where the SSO should redirect back to the client app
                $redirectUri = rtrim($app['app_portal_url'], '/') . '/auth/callback';

                $oauthUrl = $ssoBaseUrl . '/oauth/authorize?' . http_build_query([
                'client_id' => $app['id'],
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => '',
                'prompt' => 'none',
                ]);

                $appName = $app['name'] ?? 'Application';
                $mappedIcon = $iconMap[$appName] ?? $app['app_icon'] ?? 'fas fa-cube';
                @endphp

                <a href="{{ $oauthUrl }}" class="text-decoration-none" target="_blank">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="{{ $mappedIcon }} text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="{{ $mappedIcon }} text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">{{ $appName }}</h6>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">
                    No applications available at the moment.
                </div>
            </div>
            @endforelse

        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection
