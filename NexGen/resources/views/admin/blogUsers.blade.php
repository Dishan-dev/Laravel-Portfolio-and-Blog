@extends('layouts.index')

@section('content')
<div class="container">
    <h1>Blog Sign-ups</h1>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Signup Table
        </div>
        <div class="card-body">
            <table id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Join Date</th>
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
                    @foreach($users as $user)
                    <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->password}}</td>
                        
                        <td>{{$user->created_at}}</td>
                        <td>
                        <button class="btn-view" >View</button>
                        <a href="{{ route('edit', ['id' => $user->id]) }}"  class="btn-edit">Edit</a>
                        <a href="{{ route('delete', ['id' => $user->id]) }}"  class="btn-delete">Delete</a>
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