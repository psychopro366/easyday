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
		@if($errors->any())
		<div class="alert alert-warning alert-dismissible fade show" role="alert">
			@foreach($errors->all() as $error)
			<strong>{{$error}}</strong>
			@endforeach 
			<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@enderror
		<form method="POST" action="{{ route('password.email') }}">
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

			<button type="submit" class="btn btn-primary w-100 mb-3">
				Send Reset Link
			</button>


		</form>

	</div>

</div>


@endsection

@section('extra-js')

@endsection