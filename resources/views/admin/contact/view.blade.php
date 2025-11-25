@extends('admin.layouts.app')
@section('title', 'Admin | Contact Query')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left w-100c">
            <div class="display-flex-c">
                <h1>Contact Query</h1>
            </div>
            <ul class="breadcrumb">
                <li><a href="#">Contact</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">View</a></li>
            </ul>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger mb-3">{{ session('error') }}</div>
    @endif

    <div class="table-data">
        <div class="order p-4">
            <div class="head mb-3">
                <h3>Query Details</h3>
            </div>
            <div class="p-4 bg-lightblue mb-4 rounded">
                <h3><strong>Name:</strong> {{ $contacts->name }}</h3>
                <h4><strong>Email:</strong> {{ $contacts->email }}</h4>
                <hr>
                <h5><strong>Subject:</strong> {{ $contacts->subject }}</h5>
                <h5><strong>Message:</strong> {{ $contacts->message }}</h5>
                <hr>
                <h5>
                    <strong>Admin Action:</strong> 
                    {{ $contacts->admin_action != '' ? $contacts->admin_action : '---' }}
                </h5>
            </div>

            <form action="{{ route('admin.contact.update', $contacts->id) }}" method="post">
                @csrf
                <div class="form-group mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-input2">
                        <option value="" disabled selected>Select any one</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Approved">Approved</option>
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="admin_action" class="form-label">Message</label>
                    <textarea name="admin_action" id="admin_action" class="form-input2" rows="6" placeholder="Message"></textarea>
                </div>

                <button type="submit" class="btn-primary">Update</button>
            </form>
        </div>
    </div>
</main>

@endsection
