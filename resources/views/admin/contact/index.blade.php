@extends('admin.layouts.app')
@section('title', 'View Blogs')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left w-100c">
            <div class="display-flex-c">
                <h1>Contact</h1>
                {{-- <h2>
                    <a href="{{ route('admin.blog.create') }}">
                        <button class="btn-primary">Add Blog</button>
                    </a>
                </h2> --}}
            </div>
            <ul class="breadcrumb">
                <li><a href="#">Contact</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Queries</a></li>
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
                <h3>Contact Queries</h3>
            </div>

            <table id="contactTable" class="table table-striped table-bordered w-100c">
                <thead>
                    <tr>
                        <th>Sr</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $id = 1; @endphp
                    @foreach ($contacts as $contact)
                        <tr>
                            <td>{{ $id++ }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->subject }}</td>
                            <td>{{ $contact->message }}</td>
                            <td>
                                <span class="badge 
                                    @if($contact->status == 'Approved') bg-success 
                                    @elseif($contact->status == 'Rejected') bg-danger 
                                    @else bg-secondary @endif">
                                    {{ $contact->status ?? 'Pending' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.contact.view', $contact->id) }}">
                                    <button class="btn btn-primary btn-sm">View</button>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>

@endsection

{{-- jQuery + DataTables --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('public/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/js/dataTables.bootstrap5.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#contactTable').DataTable({
            responsive: true,
            pageLength: 10,
            ordering: true,
            searching: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search contact..."
            }
        });
    });
</script>
