@extends('layouts.app')
@section('title', 'Login')

@section('style')

@endsection

@section('content')
<div class="card login-card">

	<div class="card-header">
		Login Account
	</div>

	<div class="card-body p-4">
		<!--Show error messages-->
		@if(session()->has('error'))
		<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>{{session()->get('error')}}</strong> 
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@enderror
		@if(session()->has('success'))
		<div class="alert alert-warning alert-dismissible fade show" role="alert">
			<strong>{{session()->get('success')}}</strong> 
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@enderror
		@if($errors->any())
		<div class="alert alert-warning alert-dismissible fade show" role="alert">
			@foreach($errors->all() as $error)
			<strong>{{$error}}</strong>
			@endforeach 
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@enderror
		<form method="POST" action="{{ route('login.post') }}">
			@csrf

			<div class="mb-3">

				<label class="form-label">Email</label>

				<input 
				type="email"
				name="email"
				class="form-control @error('email') is-invalid @enderror"
				placeholder="Enter email"
				value="{{ old('email') }}">

				@error('email')
				<div class="invalid-feedback">
					{{ $message }}
				</div>
				@enderror

			</div>

			<div class="mb-3">
				<label class="form-label">Password</label>
				<input 
				type="password"
				name="password"
				class="form-control @error('password') is-invalid @enderror"
				placeholder="Enter password">

				@error('password')
				<div class="invalid-feedback">
					{{ $message }}
				</div>
				@enderror

			</div>

			<div class="d-flex justify-content-between mb-3">

				<div class="form-check">
					<input class="form-check-input" type="checkbox" name="remember">
					<label class="form-check-label">Remember me</label>
				</div>

				<a href="{{route('password.request')}}" class="text-decoration-none">
					Forgot Password?
				</a>

			</div>

			<button class="btn btn-primary w-100 mb-3">
				Login
			</button>

			<div class="text-center">

				Don't have an account?
				<a href="/register">Register</a>

			</div>

		</form>

	</div>

</div>


@endsection

@section('extra-js')

@endsection