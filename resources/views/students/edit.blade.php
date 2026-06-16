<x-app-layout>

<div class="container mt-4">

<h2>Edit Student</h2>

<form
action="{{ route('students.update',$student) }}"
method="POST">

@csrf
@method('PUT')

<input
type="text"
name="name"
value="{{ $student->name }}"
class="form-control mb-3">

<input
type="email"
name="email"
value="{{ $student->email }}"
class="form-control mb-3">

<input
type="number"
name="age"
value="{{ $student->age }}"
class="form-control mb-3">

<input
type="text"
name="course"
value="{{ $student->course }}"
class="form-control mb-3">

<button class="btn btn-primary">
Update
</button>

</form>

</div>

</x-app-layout>