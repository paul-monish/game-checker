@extends('admin.layouts.main')

@push('css')
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css"> --}}
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endpush

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">


                @if (\Session::has('msg'))
                    <div class="alert alert-success">{{ Session::get('msg') }}</div>
                @endif

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <a class="btn btn-sm btn-primary" href="{{ route('admin.faq.create') }}">Create Faq</a>
                        <table id="example" class="display table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Question</th>
                                    <th>Ans</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $count = 1;
                                @endphp
                                @foreach ($faqs as $item)
                                    <tr>
                                        <td>{{ $count++ }}</td>
                                        <td>{{ $item->question }}</td>
                                        <td>{{ $item->ans }}</td>
                                        <td>
                                            <a class="btn btn-primary btn-sm"
                                                href="{{ route('admin.faq.edit', $item->id) }}">Edit</a>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#exampleModal{{ $item->id }}">Delete</button>
                                        </td>

                                    </tr>

                                    <!-- Modal -->
                                    <div class="modal fade" id="exampleModal{{ $item->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="text-center">Are you sure you want to delete.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <a href="{{ route('admin.faq.delete', $item->id) }}"
                                                        class="btn btn-primary">Delete</a </div>
                                                </div>
                                            </div>
                                        </div>
                                @endforeach


                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>S.No</th>
                                    <th>Question</th>
                                    <th>Ans</th>
                                    <th>Action</th>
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
