@extends('layouts.index')

@section('content')
<div class="container">
    <h1>Clients Manager</h1>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Clients Table
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>Name</th>
                        <th>Whatsapp No</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Office</th>
                        <th>Age</th>
                        <th>Start date</th>
                        <th>Salary</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach($messages as $message)
                    <tr>
                        <td>{{$message->id}}</td>
                        <td>{{$message->name}}</td>
                        <td>{{ ($message->number) }}</td>
                        <td>{{ ($message->email) }}</td>
                        <td>{{$message->subject}}</td>
                        <td>{{$message->created_at}}</td>
                        <td>
                        <a href="{{ route('Userview', ['id' => $message->id]) }}"  class="btn-view">view</a>
                        <a href="{{ route('Userdelete', ['id' => $message->id]) }}"  class="btn-delete">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Popup Modal -->
<div id="popup-modal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closePopup()">&times;</span>
        <div id="popup-content"></div>
    </div>
</div>

<script>
    function openPopup(action, id) {
        let url = '';
        if (action === 'view') {
            url = `/admin/blogs/${id}`;
        } else if (action === 'edit') {
            url = `/admin/blogs/${id}/edit`;
        } else if (action === 'delete') {
            url = `/admin/blogs/${id}/delete`;
        }
        
        fetch(url)
            .then(response => response.text())
            .then(data => {
                document.getElementById('popup-content').innerHTML = data;
                document.getElementById('popup-modal').style.display = 'block';
            });
    }

    function closePopup() {
        document.getElementById('popup-modal').style.display = 'none';
    }
</script>

@endsection