<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Batches</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    body {
      background-color: #f8f9fa;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .container-box {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      width: 90%;
      max-width: 800px; /* Consistent layout with other pages */
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      text-align: left;
      padding: 10px;
      border: 1px solid #ddd;
      font-size: 0.9rem;
    }
    th {
      background-color: #6a5acd;
      color: white;
    }
    .table-responsive {
      overflow-x: auto;
      max-height: 80vh;
    }
    tr.clickable-row:hover {
      background-color: #f1f1f1;
      cursor: pointer;
    }
    a {
      text-decoration: none;
      color: inherit;
    }
  </style>
</head>
<body>

    <div style="position: absolute; top: 20px; right: 20px;">
        <a href="{{ url('/delivery') }}" class="btn btn-light">
            <i class="fas fa-home"></i> Home
        </a>
    </div>

  <div class="container-box">
    <h3 class="text-center mb-4">Batches</h3>

    <!-- List of Batches -->
    <div class="table-responsive">
      <table class="table table-hover">
        <tbody>
          @forelse ($batches as $batch)
            <tr>
              <td>
                <a href="{{ url('/delivery/batch?batchId=' . $batch->id) }}" class="d-block text-capitalize">
                  {{ $batch->formatted_batch_name }}
                </a>
              </td>
              <td>{{ $batch->total_amount }}</td>
      
              @if(auth()->user()->role === 'super admin' || auth()->user()->role === 'admin')
                <td>
                  <!-- Display cage count summary for each batch -->
                  S: {{ $batch->cage_summary['S'] }},
                  B: {{ $batch->cage_summary['B'] }},
                  R: {{ $batch->cage_summary['R'] }},
                  PP: {{ $batch->cage_summary['PP'] }}
                </td>
              @endif            
      
              @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super admin')
                <td class="d-flex justify-content-start">
                  <!-- Only show the delete button if the user is a super admin -->
                  @if(auth()->user()->role === 'super admin')
                    <form action="{{ url('/delivery/deleteBatch/' . $batch->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('POST')
                      <button type="submit" class="btn btn-danger me-2" onclick="return confirm('Are you sure you want to delete this batch?')">Delete</button>
                    </form>
                  @endif
      
                  <!-- Mark as Completed button -->
                  <form action="{{ url('/delivery/markCompleted/' . $batch->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to mark this batch as completed?')">
                    @csrf
                    <button type="submit" class="btn btn-success">
                      <i class="fas fa-check-circle me-2"></i> Mark as Completed
                    </button>
                  </form>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="3">No batches found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      
      
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
