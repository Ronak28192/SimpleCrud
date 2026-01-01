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

<div class="container mt-5">
 <center> <h2 class=" text-success">Show Student</h2></center>
 
  <table class="table">
    <thead>
        <tr>
            <th>Sr</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th colspan="2">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($student as $v )
            <tr>
            <td>{{ $v->id}}</td>           
            <td>{{ $v->name}}</td>
            <td>{{ $v->email}}</td>
            <td>{{ $v->password}}</td>
            <td><a href="/student/{{ $v->id}}/edit" class="btn btn-warning"> Edit</a></td>
            <td>
                <form action="/student/{{ $v->id}}" method="post">
                    @csrf
                    @method('delete')
                    <input type="submit" value="Delete"  class="btn btn-danger" />
                </form>
            </td>
            
          
            
           </tr>
        @endforeach
       
        
    </tbody>
  </table>
  <a href="/student/create" class="btn btn-dark"> Add</a>
</div>

</body>
</html>
