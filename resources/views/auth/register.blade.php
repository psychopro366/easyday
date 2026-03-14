@extends('layouts.app')
@section('title', 'Register')

@section('style')

@endsection

@section('content')
<div class="card register-card">

	<div class="card-header">
		Create Account
	</div>

	<div class="card-body p-4">

		<form method="POST" action="{{ route('register.post') }}" enctype="multipart/form-data">
			@csrf

			<div class="row">
				<!--Show error messages-->
				@if(session()->has('error'))
				<div class="alert alert-warning alert-dismissible fade show" role="alert">
					<strong>{{session()->get('error')}}</strong> 
					<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
				</div>
				@enderror


				<div class="col-md-6 mb-3">
					<label class="form-label">Full Name</label>
					<input type="text" name="name" value="{{old('name')}}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter full name">
					@error('name')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Email</label>
					<input type="email" name="email" value="{{old('email')}}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email">
					@error('email')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Password</label>
					<input type="password" name="password" value="{{old('password')}}" class="form-control @error('password') is-invalid @enderror">
					@error('password')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Confirm Password</label>
					<input type="password" name="password_confirmation" value="{{old('password_confirmation')}}" class="form-control @error('password_confirmation') is-invalid @enderror">
					@error('password_confirmation')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Gender</label>

					<div>
						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="gender" value="Male">
							<label class="form-check-label">Male</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="gender" value="Female" >
							<label class="form-check-label">Female</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="radio" name="gender" value="Other">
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
							<input class="form-check-input" type="checkbox" name="hobbies[]" value="Reading">
							<label class="form-check-label">Reading</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" name="hobbies[]" value="Traveling">
							<label class="form-check-label">Traveling</label>
						</div>

						<div class="form-check form-check-inline">
							<input class="form-check-input" type="checkbox" name="hobbies[]" value="Gaming">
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
						<option value="uttarpradesh">Uttar Pradesh</option>
						<option value="maharastra">Maharashtra</option>
						<option value="delhi">Delhi</option>
					</select>
					@error('state')
					<span class="invalid-feedback d-block">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">City</label>
					<select class="form-select" name="city">
						<option value="">Select City</option>
						<option value="lucknow">Lucknow</option>
						<option value="kanpur">Kanpur</option>
					</select>
					@error('city')
					<span class="invalid-feedback d-block">{{$message}}</span>
					@enderror
				</div>

				<div class="col-md-6 mb-3">
					<label class="form-label">Profile Photo</label>
					<input type="file" name="profile" class="form-control @error('profile') is-invalid @enderror">
					@error('profile')
					<span class="invalid-feedback d-block">{{$message}}</span>
					@enderror

				</div>

				<div class="col-md-12 mb-3">
					<label class="form-label">Address</label>
					<textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"></textarea>
					@error('address')
					<span class="invalid-feedback">{{$message}}</span>
					@enderror
				</div>

			</div>

			<div class="text-center mt-3">
				<button type="submit" class="btn btn-primary px-5">Register</button>
			</div>

			<div class="text-center mt-3">
				Already have account? <a href="/login">Login</a>
			</div>

		</form>

	</div>

</div>

@endsection

@section('extra-js')

@endsection