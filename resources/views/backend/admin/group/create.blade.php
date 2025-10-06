@extends('layouts.app')

@section('title', 'Add New Group')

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
        <h1>Add New Group</h1>

        <div class="kt-portlet kt-portlet--mobile">
            <div class="kt-portlet__head kt-portlet__head--lg">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        New Group
                    </h3>
                </div>
            </div>
            <div class="kt-portlet__body">
                <form action="{{ route('group.store') }}" method="POST">
                    @csrf


                    <div class="mb-3">
                        <label for="project_id">Project</label>
                        <select class="form-control" name="project_id" id="project_id" required>
                            <option value="" disabled>-- Select Project --</option>
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}"
                                    {{ old('project_id', $project->id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="supervisor_id">Supervisor</label>
                        <select class="form-control" name="supervisor_id" id="supervisor_id" required>
                            <option value="" disabled>-- Select Supervisor --</option>
                            @foreach ($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}"
                                    {{ old('supervisor_id', $supervisor->id) == $supervisor->id ? 'selected' : '' }}>
                                    {{ $supervisor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supervisor_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    {{-- Submit Button --}}
                    <button type="submit" class="btn btn-success px-5">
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
