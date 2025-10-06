@extends('layouts.app')

@section('title', 'Add New Department')

@push('css_or_js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endpush
    @php
        $data = [];
        $ordersPerMonth = 0;
        $usersPerMonth = 0;
        $salesPerMonth = 0;
    @endphp

@section('content')
    <div class="col-12">
        <h1>Add New Department</h1>

        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        New Student
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form action="{{ route('department.store') }}" method="POST">
                    @csrf

                    {{-- Name --}}
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Name">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Number of Students --}}
                    <div class="mb-3">
                        <label>Number of Students</label>
                        <input type="number" class="form-control" name="numOfStudents" placeholder="Number of Students"
                            min="0">
                        @error('numOfStudents')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Number of Supervisors --}}
                    <div class="mb-3">
                        <label>Number of Supervisors</label>
                        <input type="number" class="form-control" name="numOfSupervisors"
                            placeholder="Number of Supervisors" min="0">
                        @error('numOfSupervisors')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <button class="btn btn-success px-5">
                        <i class="fas fa-save"></i> Add
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('js')

    <script>
        "use strict";
        var KTDatatablesBasicBasic = function() {

            var initTable1 = function() {
                var table = $('#kt_table_1');

                // begin first table
                table.DataTable({
                    responsive: true,

                    // DOM Layout settings
                    dom: `<'row'<'col-sm-12'tr>>
			<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'lp>>`,

                    lengthMenu: [5, 10, 25, 50],

                    pageLength: 10,

                    language: {
                        'lengthMenu': 'Display _MENU_',
                    },

                    order: [
                        [1, 'desc']
                    ],


                })

            };

            return {

                //main function to initiate the module
                init: function() {
                    initTable1();
                },

            };

        }();

        jQuery(document).ready(function() {
            KTDatatablesBasicBasic.init();
        });
        @endsection

        @push('script')
            <
            !--Chart JS-- >
            <
            script src = "{{ asset('assets/back-end/assets/plugins/apexchart/apexcharts.min.js') }}" >
    </script>
    <script src="{{ asset('assets/back-end/assets/plugins/apexchart/chart-data.js') }}"></script>

    <script>
        if ($('#apexcharts-area').length > 0) {
            var options = {
                chart: {
                    height: 350,
                    type: "line",
                    toolbar: {
                        show: false
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: "smooth"
                },
                series: [{
                    name: "Orders",
                    color: '#6da017',
                    data: JSON.parse('{!! $ordersPerMonth !!}')
                }, {
                    name: "Users",
                    color: '#70C4CF',
                    data: JSON.parse('{!! $usersPerMonth !!}')
                }],
                xaxis: {
                    categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                }
            }
            var chart = new ApexCharts(
                document.querySelector("#apexcharts-area"),
                options
            );
            chart.render();
        }
        if ($('#bar').length > 0) {
            var optionsBar = {
                chart: {
                    type: 'bar',
                    height: 350,
                    width: '100%',
                    stacked: false,
                    toolbar: {
                        show: false
                    },
                },
                dataLabels: {
                    enabled: false
                },
                plotOptions: {
                    bar: {
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                series: [{
                    name: "Total Seals",
                    color: '#6da017',
                    data: JSON.parse('{!! $salesPerMonth !!}'),
                }, {
                    name: "Total Earnings",
                    color: '#3D5EE1',
                    data: JSON.parse('{!! $salesPerMonth !!}'),
                }],
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                xaxis: {
                    labels: {
                        show: false
                    },
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                },
                yaxis: {
                    axisBorder: {
                        show: false
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: '#777'
                        }
                    }
                },
                title: {
                    text: '',
                    align: 'left',
                    style: {
                        fontSize: '18px'
                    }
                }

            }

            var chartBar = new ApexCharts(document.querySelector('#bar'), optionsBar);
            chartBar.render();
        }


        var chart = new ApexCharts(document.querySelector("#piechart-area"), options);
        chart.render();
    </script>
@endpush
