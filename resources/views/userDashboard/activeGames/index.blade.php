@extends('userDashboard.layouts.main')

@push('css')
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css"> --}}
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endpush

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">

                        <table id="example" class="display table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Player First</th>
                                    <th>Player Second</th>
                                    <th>Room Code</th>
                                    <th>Winner Player</th>
                                    <th>Bet Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $count = 1;
                                @endphp
                                @foreach ($matchRoom as $item)
                                    <tr>
                                        <td>{{ $count++ }}</td>
                                        <td>{{ isset($item->getMatchUser_One->username) ? $item->getMatchUser_One->username : '' }}
                                        </td>
                                        <td>{{ isset($item->getMatchUser_Two->username) ? $item->getMatchUser_Two->username : '' }}
                                        </td>
                                        <td>{{ $item->room_code }}</td>
                                        <td>{{ isset($item->getMatchWinner_User->username) ? $item->getMatchWinner_User->username : '' }}
                                        </td>
                                        <td>{{ $item->bet_amount }}</td>

                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>S.No</th>
                                    <th>Player First</th>
                                    <th>Player Second</th>
                                    <th>Room Code</th>
                                    <th>Winner Player</th>
                                    <th>Bet Amount</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <!-- end page title -->
            </div> <!-- container-fluid -->
        </div>
    </div>
@endsection

@push('js')
    {{-- <script src="//cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script> --}}
    <script>
        console.log('yes');
        let table = new DataTable('#example');
        // new DataTable('#example');
    </script>
@endpush
