@extends('admin.layouts.main')

@section('content')

<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">WithDrawal Requests Section</h4>

                        <!--<div class="page-title-right">-->
                        <!--    <ol class="breadcrumb m-0">-->
                        <!--        <li class="breadcrumb-item"><a href="javascript: void(0);">Contacts</a></li>-->
                        <!--        <li class="breadcrumb-item active">Admin Settings</li>-->
                        <!--    </ol>-->
                        <!--</div>-->

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row mb-4">
                <div class="col-xl-12">
                    <div class="card mb-0">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#about" role="tab">
                                    <i class="bx bx-user-circle font-size-20"></i>
                                    <span class="d-none d-sm-block">WithDrawal Requests</span> 
                                </a>
                            </li>
                            <!--<li class="nav-item">-->
                            <!--    <a class="nav-link" data-bs-toggle="tab" href="#tasks" role="tab">-->
                            <!--        <i class="bx bx-clipboard font-size-20"></i>-->
                            <!--        <span class="d-none d-sm-block">Tasks</span> -->
                            <!--    </a>-->
                            <!--</li>-->
                            <!--<li class="nav-item">-->
                            <!--    <a class="nav-link" data-bs-toggle="tab" href="#messages" role="tab">-->
                            <!--        <i class="bx bx-mail-send font-size-20"></i>-->
                            <!--        <span class="d-none d-sm-block">Messages</span>   -->
                            <!--    </a>-->
                            <!--</li>-->
                        </ul>
                        <!-- Tab content -->
                        <div class="tab-content p-4">
                            <div class="tab-pane active" id="about" role="tabpanel">
                                <div class="row">
                                    
                                    <div>
                                        <h5 class="font-size-16 mb-4">Requests</h5>

                                        <div class="table-responsive">
                                            <table class="table table-nowrap table-hover mb-0">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">user</th>
                                                        <th scope="col">Paypal Email</th>
                                                        <th scope="col">Requested Amount</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col" style="width: 120px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php 
                                                        $i = 1; // Start from 1 to show row number starting from 1
                                                    @endphp
                                                    @foreach($withdrawls as $withdrawl)
                                                    <tr>
                                                        <th scope="row">{{ $i++ }}</th>
                                                        <td>{{ isset($withdrawl->user) ? $withdrawl->user->name : '' }}</td>
                                                        <td>{{ $withdrawl->paypal_email ?? '' }}</td>
                                                        <td>{{ $withdrawl->amount ?? '' }}</td>
                                                        <td>{{ $withdrawl->status ?? '' }}</td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-menu-end">
                                                                    <!-- Open the modal with a unique ID for each row -->
                                                                    <button type="button" class="dropdown-item btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal-{{ $withdrawl->id }}">
                                                                      Edit
                                                                    </button>
                                                                    <div class="dropdown-item btn btn-primary">
                                                                        <!-- Form for deletion -->
                                                                        <form action="{{ route('admin.withdrawalRequestDelete', $withdrawl->id) }}" method="POST" style="display:inline;">
                                                                            @csrf
                                                                            @method('POST') <!-- Ensure it's a POST request -->
                                                                            <button type="submit" class="btn btn-link text-light p-0">Delete</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                
                                                    <!-- Modal for editing withdrawal status -->
                                                    <div class="modal fade" id="editModal-{{ $withdrawl->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Edit Withdrawal Status</h5>
                                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form action="{{ route('admin.withdrawalRequestUpdate', $withdrawl->id) }}" method="POST" id="editForm-{{ $withdrawl->id }}">
                                                                        @csrf
                                                                        <select class="form-control" name="status">
                                                                            <option value="pending" {{ $withdrawl->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                            <option value="completed" {{ $withdrawl->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                                            <option value="failed" {{ $withdrawl->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                                                        </select>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    <!-- This button now submits the form -->
                                                                    <button type="submit" form="editForm-{{ $withdrawl->id }}" class="btn btn-primary">Save changes</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- end row -->

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
    
    
    <script>
        
    </script>
    
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <script>document.write(new Date().getFullYear())</script>2024 © C4Checkers.
                </div>
                <!--<div class="col-sm-6">-->
                <!--    <div class="text-sm-end d-none d-sm-block">-->
                <!--        Crafted with <i class="mdi mdi-heart text-danger"></i> by <a href="https://Themesbrand.com/" target="_blank" class="text-reset">Themesbrand</a>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </footer>
</div>




@endsection