<x-app-layout>

<div class="container mt-4">

<h2>Add Student</h2>

<form action="{{ route('students.store') }}"
      method="POST">

@csrf

<input
type="text"
name="name"
class="form-control mb-3"
placeholder="Name">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email">

<input
type="number"
name="age"
class="form-control mb-3"
placeholder="Age">

<input
type="text"
name="course"
class="form-control mb-3"
placeholder="Course">

<button class="btn btn-success">
Save
</button>

</form>

</div>

</x-app-layout>