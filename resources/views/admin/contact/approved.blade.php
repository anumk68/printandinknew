@extends('admin.layouts.app')
@section('title', 'Admin | Contact Query')
@section('admin-section')


    <div class="header">
        <h1>Contact Query</h1>
    </div>
    <table class="table table-stripped">
        <thead>
            <tr>
                <th>Sr</th>
                               <th>Subject</th>
                <th>Message</th>
                <th>Admin</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php
                $id = 1;
            @endphp
            @foreach ($contacts as $contact)
                @if ($contact->status == 'Approved')
                    <tr>
                        <td>{{ $id++ }}</td>                        
                        <td>{{ $contact->subject }}</td>
                        <td>{{ $contact->message }}</td>
                        <td>{{ $contact->admin_action }}</td>

                        <td>                          
                            
                        <a href="{{ route('admin.contact.view', $contact->id) }}"><button class="btn btn-primary">View</button></a>
                        </td>
                    </tr>
                @endif
            @endforeach

        </tbody>
    </table>

@endsection

