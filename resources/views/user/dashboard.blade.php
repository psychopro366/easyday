@extends('layouts.app')
@section('title', 'Dashboard')

@section('style')

@endsection

@section('content')
<div class="container">
	<div class="row">
		<div class="col-sm-8">
			<div class="show-users mt-5 mb-5">
				<h2 class="text-center">Your Info</h2>
				<table class="table table-striped">
					<thead>
						<tr>
							<th>Email</th>
							<th>Gender</th>
							<th>Hobbies</th>
							<th>Profile</th>
							<th>Date</th>
							<th width="200" class="text-center">Action</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>{{$user['name']}}</td>
							<td>{{$user['email']}}</td>
							<td>{{$user['gender']}}</td>
							<td>{{$user['gender']}}</td>
							<td><img src="{{ asset('storage/'.$user['profile']) }}" width="80"></td>
							<td class="text-center">
								<a class="btn btn-primary" href="{{route('users.edit', $user['id'])}}">Edit</a>
								<a class="btn btn-danger" href="{{route('users.delete', $user['id'])}}" onclick="return confirm('Are you sure?');">Delete</a>

							</td>
							
						</tr>
					
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection

@section('extra-js')

@endsection