@extends('admin.layouts.main')

@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <form method="POST" action="{{route('config.data')}}" id="web-form">
                        @csrf
                        <div class="form-group">
                            <label for="exampleInputEmail1">Location</label>
                          <input type="text" value="{{$website->location}}" name="location" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter your location">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Email</label>
                          <input type="email" value="{{$website->email}}" name="email" class="form-control" id="exampleInputPassword1" placeholder="Enter Company Email">
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail12">Phone Number</label>
                            <input type="text"  value="{{$website->phone}}" name="phone" class="form-control" id="exampleInputEmail12" aria-describedby="emailHelp" placeholder="Enter your number">
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword13">Twitter Account</label>
                            <input type="text" value="{{$website->twitter}}" name="twitter" class="form-control" id="exampleInputPassword13" placeholder="Enter twitter account">
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword14">Linkedin Account</label>
                            <input type="text" value="{{$website->linkedin}}" name="linkedin" class="form-control" id="exampleInputPassword14" placeholder="Enter linkedin account">
                          </div>
                          <div class="form-group">
                            <label for="exampleInputPassword15">Instgram Account</label>
                            <input type="text" value="{{$website->instagram}}" name="instagram" class="form-control" id="exampleInputPassword15" placeholder="Enter instagram account">
                          </div>
                        <div class="continue-btn">
                            <a href="javascript:void(0)" class="btn btn-danger" id="sub-btn">Continue</a>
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
            $('#sub-btn').click(function(){
                $('#web-form').submit();
            })
        })
    </script>
@endpush