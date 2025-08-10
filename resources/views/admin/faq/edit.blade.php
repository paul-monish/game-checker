@extends('admin.layouts.main')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <form method="POST" action="{{ route('admin.faq.storeUpdate' , $faqId->id) }}" id="web-form">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputEmail1">Question</label>
                                <input type="text" value="{{$faqId->question}}" name="question" class="form-control"
                                    id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter your Question">
                            </div>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Answer</label>
                                <textarea type="text" name="ans" class="form-control">{{$faqId->ans}}</textarea>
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
            $('#sub-btn').click(function() {
                $('#web-form').submit();
            })
        })
    </script>
@endpush
