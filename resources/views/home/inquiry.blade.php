@extends('layouts.app')
@section('content')
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Inquiry Form</title>
    </head>
    <body>
        <div class="container mt-5">
            <h1 class="text-center">Inquiry Form</h1>
            <form action="{{ route('home.inquiry.form.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    {{-- <label for="studentId" class="form-label">Student ID</label> --}}
                    <input type="hidden" class="form-control" id="studentid" name="student_id" value="{{ Auth::guard('student')->user()->id }}" readonly>
                </div>
                {{-- <div class="mb-3">
                    {{-- <label for="collegedetailId" class="form-label">College ID</label> --}}
                    <input type="hidden" name="college_id" value="{{ $college_id }}" readonly>

                {{-- </div> --}}
                <input type="hidden" name="coursedetail_id" value="{{ $coursedetail_id }}" readonly>
                <div class="mb-3">
                    <label for="message" class="form-label">Type your Message Inquiry here !!</label>
                    <textarea name="message" id="message" class="form-control" cols="30" rows="10"></textarea>
                    {{-- <input type="text" class="form-control" id="message" name="message" required> --}}
                </div>
                <button type="submit" class="btn btn-primary">Submit Inquiry</button>
            </form>
        </div>

        <!-- Bootstrap JS, Popper.js, and jQuery (Optional) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@2.10.2/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    </body>
  @endsection

