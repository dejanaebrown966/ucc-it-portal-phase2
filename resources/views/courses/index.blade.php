@extends('layouts.portal')

@section('title', 'Courses')

@section('content')
    <h1>IT Department Courses</h1>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Course</th>
                    <th>Credits</th>
                    <th>Prerequisites</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($courses as $course)
                    <tr>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->credits }}</td>
                        <td>{{ $course->prerequisites }}</td>
                        <td><a href="{{ route('courses.show', $course) }}">View details</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

       