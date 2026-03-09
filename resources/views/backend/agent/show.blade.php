<!-- Modal Header -->
<div class="modal-header bg-dark text-white border-0">
    <h5 class="modal-title text-white" id="dataEditModalLabel">Customer Information</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<!-- Modal Body -->
<div class="modal-body">
    <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>First Name:</strong>
            <span id="first_name" class="text-primary">{{ $data->first_name }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Last Name:</strong>
            <span id="last_name" class="text-primary">{{ $data->last_name }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Username:</strong>
            <span id="username">{{ $data->user_name }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Email:</strong>
            <span id="email">{{ $data->email }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Phone Number:</strong>
            <span id="phone">{{ $data->mobile ? $data->mobile : '-' }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Address:</strong>
            <span id="address">{{ $data->address ? $data->address : '-' }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Country:</strong>
            <span id="country">{{ $data->country ? $data->country->name : '' }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>State:</strong>
            <span id="state">{{ $data->state ? $data->state->name : '' }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>City:</strong>
            <span id="state">{{ $data->city ? $data->city->name : '' }}</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Zip/Postal:</strong>
            <span id="zip_postal_code">{{ $data->zip_postal_code }}</span>
        </li>

        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>Profile Picture:</strong>
            <span id="discount"> <img
                    src="{{ $data->image ? asset('uploads/marchant/' . $data->image) : asset('uploads/supplier/default.png') }}"
                    style="width: 50px;" alt="Supplier Image"></span>
        </li>



    </ul>
</div>

<!-- Modal Footer -->
<div class="modal-footer border-0">
    <button type="button" class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal">Close</button>
</div>

<!-- Optional Custom CSS -->
<style>
    .modal-body {
        max-height: 60vh;
        overflow-y: auto;
    }

    .list-group-item {
        font-size: 0.95rem;
        padding: 0.75rem 1rem;
    }

    .modal-header h5 {
        font-weight: 600;
    }
</style>
