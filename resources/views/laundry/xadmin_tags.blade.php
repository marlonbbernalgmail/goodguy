@extends('laundry.layouts.master')

@section('content')
    <div class="dashboard position-relative">

        @include('laundry.partials.header')

        <h2 class="text-center mt-5">For Pick Up</h2>
        <table class="table table-bordered table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Total</th>
                    <th>Paid</th>
                </tr>
            </thead>
            <tbody>
                @forelse($forPickUpLists as $list)
                    <tr onclick="openListActionModal({{ $list->id }}, '{{ $list->customer->name }}')">
                        <td>{{ $list->customer->name }}</td>
                        <td>{{ peso_format($list->total, 2) }}</td>
                        <td>{{ $list->is_paid == 'true' ? 'Yes' : 'No' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">No records available for tagging</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $forPickUpLists->links() }}
        </div>
</div>

<!-- List Action Modal -->
<div class="modal fade" id="listActionModal" tabindex="-1" aria-labelledby="listActionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="listActionModalLabel">Choose Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="modalCustomerName"></p>
                <form id="listActionForm" method="POST">
                    @csrf
                    <input type="hidden" name="list_id" id="listIdInput">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-warning" onclick="tagList('void')">Tag as Void</button>
                        <button type="button" class="btn btn-info" onclick="tagList('inhouse')">Tag as Inhouse</button>
                        <button type="button" class="btn btn-danger" onclick="deleteList()">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function openListActionModal(listId, customerName) {
        document.getElementById('listIdInput').value = listId;
        document.getElementById('modalCustomerName').textContent = `Customer: ${customerName}`;
        const listActionModal = new bootstrap.Modal(document.getElementById('listActionModal'));
        listActionModal.show();
    }

    function tagList(tag) {
        const listId = document.getElementById('listIdInput').value;

        fetch(`/laundry/admin/tag/${listId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ tag }),
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                location.reload();
            })
            .catch(error => {
                console.error('Error tagging list:', error);
            });
    }

    function deleteList() {
        const listId = document.getElementById('listIdInput').value;

        if (confirm('Are you sure you want to delete this list?')) {
            fetch(`/laundry/admin/delete/${listId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(error => {
                    console.error('Error deleting list:', error);
                });
        }
    }
</script>
@endsection
