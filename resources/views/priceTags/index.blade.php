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
    .card-body {
      overflow: auto;
      height: 500px;
    }
  </style>
</head>
<body class="bg-light">

    <div class="text-center mt-6">
      <a href="{{url('price-tags/generate')}}" class="btn btn-primary" >
        Download File
      </a>
    </div>

  <!-- Floating Table Container -->
  <div class="floating-table card shadow-lg">
    <div class="card-header bg-primary text-white text-center">
      <h5 class="mb-0">For Prints</h5>
    </div>
    <div class="card-body">
      <!-- Table -->
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th scope="col">Item Name</th>
            <th scope="col">Short Name</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
        @php $counter = 1; @endphp
        @foreach($items as $item)
          <tr>
            <td>{{ $counter }}</td>
            @php $counter++; @endphp
            <td>{{$item->item_name}}</td>
            <td>{{$item->short_name}}</td>
            <td>
            <form action="{{ url('price-tags/edit/' . $item->item_id) }}" method="GET" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                </form>

                <!-- Delete Button -->
                <form action="{{ url('price-tags/delete/' . $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this reminder?');">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
      <!-- Add Button -->
      
    </div>
    <a href="{{ url('price-tags\add') }}" class="btn btn-primary btn-sm w-100">Add</a>
  </div>
  
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>