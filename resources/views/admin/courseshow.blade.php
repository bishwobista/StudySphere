@extends('layouts.admin')
@section('content')
<div class="container">
<h2 class="text-center">Course</h2>
<div class="row">
    <a href="{{ route('admin.course.index') }}">
    <button class="btn btn-primary">Add Course</button>
    </a>
</div>
<div class="container">
        <table class="table table-bordered shadow text-center table-stripped">
            <tr>
                <th>Id</th>
                <th>Stream</th>
                <th>Sub Stream</th>
                <th>Name</th>
                <th>Short Name</th>
                <th>Action</th>
            </tr>
            @foreach($course as $course)
            <tr>
                <td scope="row"><b>{{ $loop->index + 1 }}</b></td>
                <td>{{$course->stream}}</td>
                <td>{{$course->subStream}}</td>
                <td>{{$course->name}}</td>
                <td>{{$course->shortName}}</td>
                <td class="d-flex justify-content-center">
                    <a style="width: 100px;" href="/admin/course/view/{{$course->id}}" class="btn btn-primary">View</a>&nbsp;
                    <a style="width: 100px;" class="btn btn-danger">DELETE</a>
                 </td>
                
            </tr>


            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection
