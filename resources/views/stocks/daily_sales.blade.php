@extends('stocks.master')

@section('content')
<a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">
    <i class="fas fa-arrow-left"></i> Back
</a>

<div class="container mt-5">
    <h1>{{ $product->item_name }} - Daily Sales (Last 100 Days)</h1>
    
    <div class="table-responsive mt-4">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Mon</th>
                    <th>Tue</th>
                    <th>Wed</th>
                    <th>Thu</th>
                    <th>Fri</th>
                    <th>Sat</th>
                    <th>Sun</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Split the sales data into weeks
                    $weeks = array_chunk($salesData, 7, true); // Reverse for latest first
                @endphp
                @foreach($weeks as $week)
                    <tr>
                        @foreach(range(1, 7) as $dayOfWeek)
                            @php
                                $sales = collect($week)->firstWhere('dayOfWeek', $dayOfWeek);
                            @endphp
                            <td>{{ $sales['total_sales'] ?? '' }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

