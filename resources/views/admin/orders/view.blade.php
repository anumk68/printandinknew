@extends('admin.layouts.app')
@section('title', 'View Orders')
@section('admin-section')

    {{-- <div class="header">
        <h1>View Orders</h1>
    </div>
    <form method="GET" action="{{ route('admin.orders.view') }}" class="mb-4 d-flex flex-wrap gap-3">
        <div class="d-flex">
            <!-- Order ID -->
            <input type="text" name="order_id" class="form-control mx-1" placeholder="Order ID"
                value="{{ request('order_id') }}">

            <!-- Product Name -->
            <input type="text" name="product" class="form-control mx-1" placeholder="Product Name"
                value="{{ request('product') }}">

            <!-- Status Filter -->
            <select name="status" class="form-control mx-1">
                <option value="">All Status</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Processing" {{ request('status') == 'Processing' ? 'selected' : '' }}>Processing</option>
                <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>

            <!-- Date Range -->
            <input type="date" name="from_date" class="form-control mx-1" value="{{ request('from_date') }}">
            <input type="date" name="to_date" class="form-control mx-1" value="{{ request('to_date') }}">

            <!-- Buttons -->
            <button type="submit" class="btn btn-primary px-1 mx-1">Filter</button>
            <a href="{{ route('admin.orders.view') }}" class="btn btn-secondary px-1 mx-1">Reset</a>
        </div>
    </form>

    <div class="container mt-4">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Products</th>
                    <th>View</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr id="order-row-{{ $order->id }}">
                        <!-- Order ID -->
                        <td>{{ $order->id }}</td>

                        <!-- Products List -->
                        <td>
                            @foreach ($order->items as $item)
                                <div>
                                    <strong>{{ $item->product->title }}</strong>
                                    (x{{ $item->qty }})
                                    - ₹{{ number_format($item->price, 2) }}
                                </div>
                            @endforeach
                            <div><strong>Total:</strong> ₹{{ number_format($order->total, 2) }}</div>
                        </td>
                        <!-- Action Button -->
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-primary btn-sm">View</a>
                        </td>

                        <td>
                            <span
                                class="badge-custom 
        @if ($order->status == 'Pending') bg-warning text-dark
        @elseif($order->status == 'Processing') bg-info text-dark
        @elseif($order->status == 'Completed') bg-success
        @elseif($order->status == 'Cancelled') bg-danger @endif">
                                {{ $order->status }}
                            </span>
                        </td>

                        <!-- Status Dropdown -->
                        <td>
                            <select class="form-select order-status" data-id="{{ $order->id }}">
                                <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>
                                    Processing</option>
                                <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>Completed
                                </option>
                                <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>Cancelled
                                </option>
                            </select>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div> --}}

    <main>
        <div class="head-title">
            <div class="left">
                <h1>Orders</h1>
                <ul class="breadcrumb">
                    <li> <a href="#">Orders</a> </li>
                    <li><i class='bx bx-chevron-right'></i></li>
                    <li> <a class="active" href="#">View</a> </li>
                </ul>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-data">
            <div class="order">
                <div class="head">
                    <h3>Recent Orders</h3> <i class='bx bx-search'></i> <i class='bx bx-filter'></i>
                </div>
                <table id="ordersTable">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Products</th>
                            <th>View</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @php
                            $index = 1;

                        @endphp --}}
                        @foreach ($orders as $order)
                            <tr id="order-row-{{ $order->id }}">
                                <!-- Order ID -->
                                <td>{{ $order->id }}</td>

                                <!-- Products List -->
                                <td style="width:60%; white-space:normal; word-wrap:break-word;">
                                    @foreach ($order->items as $item)
                                        <div>
                                            <strong>{{ $item->product->title }}</strong>
                                            (x{{ $item->qty }})
                                            - ₹{{ number_format($item->price, 2) }}
                                        </div>
                                    @endforeach
                                    <div><strong>Total:</strong> ₹{{ number_format($order->total, 2) }}</div>
                                </td>
                                <!-- Action Button -->
                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="btn btn-primary btn-sm">View</a>
                                </td>

                                <td>
                                    <span
                                        class="badge-custom 
        @if ($order->status == 'Pending') bg-warning text-dark
        @elseif($order->status == 'Processing') bg-info text-dark
        @elseif($order->status == 'Completed') bg-success
        @elseif($order->status == 'Cancelled') bg-danger @endif">
                                        {{ $order->status }}
                                    </span>
                                </td>

                                <!-- Status Dropdown -->
                                <td>
                                    <select class="form-select order-status" data-id="{{ $order->id }}">
                                        <option value="Pending" {{ $order->status == 'Pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="Processing" {{ $order->status == 'Processing' ? 'selected' : '' }}>
                                            Processing</option>
                                        <option value="Completed" {{ $order->status == 'Completed' ? 'selected' : '' }}>
                                            Completed
                                        </option>
                                        <option value="Cancelled" {{ $order->status == 'Cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                {{-- <div class="mt-4 pagination-bootstrap-five">
                    {{ $allusers->links('pagination::bootstrap-5') }}
                </div> --}}
            </div>
        </div>

    </main>

@endsection
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>


<script>
    $(document).ready(function() {
        $('.order-status').on('change', function() {
            let status = $(this).val();
            let orderId = $(this).data('id');

            $.ajax({
                url: "{{ route('admin.orders.updateStatus') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    order_id: orderId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        alert('Order status updated to ' + status);
                    } else {
                        alert('Failed to update status');
                    }
                },
                error: function() {
                    alert('Something went wrong!');
                }
            });
        });
    });
</script>
<script>
    $(document).ready(function() {
        // DataTables initialization
        $('#ordersTable').DataTable({
            pageLength: 10, // default rows per page
            lengthMenu: [5, 10, 25, 50, 100], // dropdown options
            ordering: true, // sorting enable
            searching: true, // search enable
            columnDefs: [{
                    orderable: false,
                    targets: [2, 4]
                } // "View" & "Actions" sortable na ho
            ]
        });

        // Status change ke liye existing AJAX
        $('.order-status').on('change', function() {
            let status = $(this).val();
            let orderId = $(this).data('id');

            $.ajax({
                url: "{{ route('admin.orders.updateStatus') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    order_id: orderId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        alert('Order status updated to ' + status);
                    } else {
                        alert('Failed to update status');
                    }
                },
                error: function() {
                    alert('Something went wrong!');
                }
            });
        });
    });
</script>
