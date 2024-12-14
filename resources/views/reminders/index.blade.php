<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reminder Table</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .floating-table {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 400px;
    }
  </style>
</head>
<body class="bg-light">
  <!-- Floating Table Container -->
  <div class="floating-table card shadow-lg">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">Reminders</h5>
    </div>
    <div class="card-body">
      <!-- Table -->
      <table class="table table-hover">
        <thead>
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Title</th>
            <th scope="col">Details</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
        @foreach($reminders as $reminder)
          <tr>
            <th scope="row">{{$reminder->id}}</th>
            <td>{{$reminder->title}}</td>
            <td>{{$reminder->details}}</td>
            <td>
                <form action="{{ url('reminder/edit/' . $reminder->id) }}" method="GET" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                </form>

                <!-- Delete Button -->
                <form action="{{ url('reminder/delete/' . $reminder->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this reminder?');">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
      <!-- Add Button -->
      <a href="{{ url('reminder\add') }}" class="btn btn-primary btn-sm w-100">Add</a>
      <a href="{{ url('grocery') }}" class="btn btn-primary btn-sm mt-1 w-100">Grocery</a>
    </div>
  </div>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>