@extends('layouts.app')
@section('title', 'Home')

@section('style')

@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12">
            <h2 class="mt-3 mb-3 text-center">Registered Users</h2>
           @if(isset($users))
           <div class="show-users mt-3 mb-3">
               <table class="table table-striped">
                   <thead>
                       <tr>
                           <th>S.No</th>
                           <th>Name</th>
                           <th>Email</th>
                           <th>Gender</th>
                           <th>Hobbies</th>
                           <th>Date</th>
                       </tr>
                   </thead>
                   <tbody>
                    @foreach($users as $user)
                       <tr>
                           <td>{{$loop->iteration}}</td>
                           <td>{{$user->name}}</td>
                           <td>{{$user->email}}</td>
                           <td>{{$user->gender}}</td>
                           <td>{{ implode(', ', $user->hobbies) }}</td>
                           <td>{{$user->created_at}}</td>
                       </tr>
                       @endforeach
                   </tbody>
               </table>
               <div class="pagination">
                   <p>{{$users->links()}}</p>
               </div>
           </div>
           @else
           <h2>No User Found</h2>
           @endif
        </div>
    </div>
</div>
@endsection

@section('extra-js')

@endsection