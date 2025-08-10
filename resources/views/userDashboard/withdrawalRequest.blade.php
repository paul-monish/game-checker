@extends('userDashboard.layouts.main')

@section('content')
    <div class="main-content">
        <div class="page-content">
            
            <div class="container-fluid">
                @if(session('success'))
                <div class="alert alert-success d-none" id="success-message">{{ session('success') }}</div>
                @else
                <div class="alert alert-danger d-none" id="error-message">{{ session('error') }}</div>
                @endif

                <!-- start page title -->
                <div class="row">
                    <h3>In Order to withdraw funds you need to have a paypal account</h3>
                    <p>Your Current Balance is ${{ $user->balance }}</p>
                    
                    <div class="row my-4">
                                    
                        <div>
                            <h5 class="font-size-16 mb-4">Previous Withdrawal Requests</h5>

                            <div class="table-responsive">
                                <table class="table table-nowrap table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">user</th>
                                            <th scope="col">Paypal Email</th>
                                            <th scope="col">Requested Amount</th>
                                            <th scope="col">Status</th>
                                            <!--<th scope="col" style="width: 120px;">Action</th>-->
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
                                            <!--<td>-->
                                            <!--    <div class="dropdown">-->
                                            <!--        <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">-->
                                            <!--            <i class="bx bx-dots-vertical-rounded"></i>-->
                                            <!--        </a>-->
                                            <!--        <div class="dropdown-menu dropdown-menu-end">-->
                                                        
                                            <!--            <div class="dropdown-item btn btn-primary">-->
                                                            <!-- Form for deletion -->
                                            <!--                <form action="{{ route('admin.withdrawalRequestDelete', $withdrawl->id) }}" method="POST" style="display:inline;">-->
                                            <!--                    @csrf-->
                                            <!--                    @method('POST') <!-- Ensure it's a POST request -->
                                            <!--                    <button type="submit" class="btn btn-link text-light p-0">Delete</button>-->
                                            <!--                </form>-->
                                            <!--            </div>-->
                                            <!--        </div>-->
                                            <!--    </div>-->
                                            <!--</td>-->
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
                    <div class="col-12">
                        <form method="POST" action="{{ route('user.withdrawalRequestPost') }}" id="web-form"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputEmail1">Withdraw Amount</label>
                                <input type="text" value="" name="amount" class="form-control"
                                    placeholder="Enter Withdraw Amount">
                                    @error('amount')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Paypal Email</label>
                                <input type="text" name="paypal_email" class="form-control"
                                    placeholder="Enter Paypal Email">
                                    @error('paypal_email')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                            </div>
                    
                            <div class="continue-btn mt-4">
                                <a href="javascript:void(0)" class="btn btn-danger" id="sub-btn">Withdraw</a>
                            </div>

                        </form>
                    </div>
                </div>
                <!-- end page title -->
            </div> <!-- container-fluid -->
        </div>
    </div>
@endsection
@push('js')
<script>
    $(document).ready(function() {
    $('#sub-btn').click(function(event) {
        var withdrawlAmount = $('[name="withdraw_amount"]').val(); // Corrected input selector
        var userBalance = {{ auth()->user()->balance }}; // Correct user balance

        // Compare withdrawal amount to user's balance
        if (parseFloat(withdrawlAmount) > userBalance) {
            alert('Insufficient balance!'); // Show a warning if balance is insufficient
            event.preventDefault(); // Prevent form submission
        } else {
            $('#web-form').submit(); // Submit form if balance is sufficient
        }
    });
});
</script>
@endpush
