@extends('layouts.master')
@section('title') @lang('translation.Apex_Slope_Chart') @endsection
@section('content')

@component('components.breadcrumb')
@slot('li_1') Apexcharts @endslot
@slot('title') Slope Charts @endslot
@endcomponent

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Basic</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div id="basic_slope_chart" data-colors='["--tb-danger", "--tb-success", "--tb-primary"]' class="apex-charts" dir="ltr"></div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Multi group Charts</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div id="multi_group_chart" data-colors='["--tb-primary", "--tb-success", "--tb-danger", "--tb-warning"]' class="apex-charts" dir="ltr"></div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Scatter Images Chart</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div id="images_scatter" data-colors='["--tb-primary", "--tb-danger"]' class="apex-charts" dir="ltr"></div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

@endsection
@section('script')
<script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/apexcharts-slope.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection