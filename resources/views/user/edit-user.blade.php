@extends('layouts.app')
@section('title', 'Register')

@section('style')

@endsection

@section('content')
<div class="card register-card">

	<div class="card-header">
		Update Account
	</div>

	<div class="card-body p-4">
		<!--Show error messages-->
				@if(session()->has('error'))
				<div class="alert alert-warning alert-dismissible fade show" role="alert">
					<strong>{{session()->get('error')}}</strong> 
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
				@enderror

		<form method="POST" action="{{route('users.update', $user)}}" enctype="multipart/form-data">
			@csrf

			<div class="row">
				<div class="col-md-6 mb-3">
					<label class="form-label">Full Name</label>
					<input type="text" name="name" value="{{$user->name}}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name">
					@error('name')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Email</label>
					<input type="email" name="email" value="{{$user->email}}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email">
					@error('email')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Gender</label>

					<div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="gender" value="male" @if($user->gender ==='male') checked @endif>
							<label class="form-check-label" >Male</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="gender" value="Female" @if($user->gender ==='female') checked @endif>
							<label class="form-check-label">Female</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="gender" value="other" @if($user->gender ==='other') checked @endif>
							<label class="form-check-label">Other</label>
						</div>
						<div class="form-check-inline">
							@error('gender')
							<span class="invalid-feedback d-block">{{$message}}</span>
							@enderror
						</div>
						
					</div>

				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Hobbies</label>

					<div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" name="hobbies[]" value="Reading" @checked(in_array('Reading', old('hobbies', $user->hobbies ?? [])))>
							<label class="form-check-label">Reading</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" name="hobbies[]" value="Traveling" @checked(in_array('Traveling', old('hobbies', $user->hobbies ?? [])))>
							<label class="form-check-label">Traveling</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" name="hobbies[]" value="Gaming" @checked(in_array('Gaming', old('hobbies', $user->hobbies ?? [])))>
							<label class="form-check-label">Gaming</label>
						</div>
						@error('hobbies')
						<span class="invalid-feedback d-block">{{$message}}</span>
						@enderror
					</div>

				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">State</label>
					<select class="form-select" name="state">
						<option value="">Select State</option>
						<option value="uttarpradesh" @selected(old('state', $user->state) == 'uttarpradesh')>Uttar Pradesh</option>

						<option value="maharastra" @selected(old('state', $user->state) == 'maharastra')>Maharashtra</option>
						<option value="delhi" @selected(old('state', $user->state) == 'delhi')>Delhi</option>
					</select>
					@error('state')
					<span class="invalid-feedback d-block">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">City</label>
					<select class="form-select" name="city">
						<option value="">Select City</option>
						<option value="lucknow" @selected(old('city', $user->city) == 'lucknow')>Lucknow</option>
						<option value="kanpur" @selected(old('city', $user->city) == 'kanpur')>Kanpur</option>
					</select>
					@error('city')
					<span class="invalid-feedback d-block">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Profile Photo</label>
					@if($user['profile'])
					<img src="{{ asset('storage/'.$user['profile']) }}" width="80">
					@endif
					<input type="file" name="profile" class="form-control @error('profile') is-invalid @enderror">
					@error('profile')
					<span class="invalid-feedback d-block">{{$message}}</span>
					@enderror

				</div>

				<div class="col-md-12 mb-3">
					<label class="form-label">Address</label>
					<textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3" >{{old('address', $user['address'])}}</textarea>
					@error('address')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

			</div>

			<div class="text-center mt-3">
				<button type="submit" class="btn btn-primary px-5">update</button>
			</div>

		</form>

	</div>

</div>

@endsection

@section('extra-js')

@endsection