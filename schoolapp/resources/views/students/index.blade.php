@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Student List</div>
                <a href="{{ route('students.create') }}"
           class="btn btn-primary">
            Add Student
        </a>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                            </tr>
                    </thead>
                    <tbody>
                        
                            @foreach ($students as $student)
                            <tr>
                            <td>{{ $student->id }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->phone}}</td>
                            <td>
                                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">Edit</a>
                                <form method="POST" action="{{ route('students.destroy', $student->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </tr>
                            @endforeach
                        
                    </tbody>

                </table>

                {{ $students->links() }}
            </div>
        </div>
    </div>
</div>
@endsection