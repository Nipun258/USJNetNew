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
        <!-- <div class="alert alert-danger" id="success-danger">
          <button type="button" class="close text-white" data-dismiss="alert">x</button>
          <strong>Notice!&nbsp;&nbsp;</strong>
          USJNet Services Tempory unavailable.in case department head functionality may have some dealy.
       </div> -->
        <div class="row">

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-id-card text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-id-card text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">My Profile</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-envelope-open-text text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-envelope-open-text text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">My Salary</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-book-reader text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-book-reader text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">E-Resources</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-cloud-download-alt text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-cloud-download-alt text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">Downloads</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-chalkboard-teacher text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-chalkboard-teacher text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">HRMS</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="http://localhost:8002/login/sso" class="text-decoration-none" target="_blank">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-clipboard-check text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-clipboard-check text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">Vehicle Pass Admin</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-hand-holding-usd text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-hand-holding-usd text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">Research Allowance</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-user-shield text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-user-shield text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">USJNet Admin</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-shield-alt text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-shield-alt text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">Add Email to Database</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-desktop text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-desktop text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">FGS MIS</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="fas fa-th-large text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="fas fa-th-large text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">SIMS</h6>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-6 mb-4">
                <a href="" class="text-decoration-none">
                    <div class="card h-100 shadow-sm text-center border">
                        <div class="card-body py-4">
                            @auth
                            <i class="far fa-compass text-{{ auth()->user()->sidebar_color }}" style="font-size: 3.5rem;"></i>
                            @else
                            <i class="far fa-compass text-primary" style="font-size: 3.5rem;"></i>
                            @endauth
                            <h6 class="mt-3 font-weight-bold text-dark">Welfare</h6>
                        </div>
                    </div>
                </a>
            </div>

        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</section>
<!-- /.content -->
@endsection
