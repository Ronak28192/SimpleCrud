<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<div class="container mt-3 col-6">
  <h2 class=" text-center">Edit Student</h2>
  <form action="/student/{{ $student->id }}" method="post">
    @csrf
    @method('PATCH')
    <div class="mb-3 mt-3">
      <label for="email">Name:</label>
      <input type="text" class="form-control" id="name" placeholder="Enter Name" name="name" value="{{ $student->name }}">
      @error('name')
          <p class=" text-danger">{{ $message }}</p>
      @enderror
    </div>
    <div class="mb-3 mt-3">
      <label for="email">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" value="{{ $student->email }}">
       @error('email')
          <p class=" text-danger">{{ $message }}</p>
      @enderror
    </div>
    <div class="mb-3">
      <label for="pwd">Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="password" value="{{ $student->password }}">
       @error('password')
          <p class=" text-danger">{{ $message }}</p>
      @enderror
    </div>
    <div class="form-check mb-3">
      <label class="form-check-label">
        <input class="form-check-input" type="checkbox" name="remember"> Remember me
      </label>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
  </form>
  <a href="/student" class="btn btn-dark mt-4"> Back</a>
</div>

</body>
</html>
