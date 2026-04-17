@extends('master.back')

@section('content')

<div class="container-fluid">

	<!-- Page Heading -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-sm-flex align-items-center justify-content-between">
                <h3 class=" mb-0"><b>{{ __('Update Testimonial') }}</b></h3>
                <a class="btn btn-primary btn-sm" href="{{route('back.testimonial.index')}}"><i class="fas fa-chevron-left"></i> {{ __('Back') }}</a>
                </div>
        </div>
    </div>

	<!-- Form -->
	<div class="row">

		<div class="col-xl-12 col-lg-12 col-md-12">

			<div class="card o-hidden border-0 shadow-lg">
				<div class="card-body ">
					<!-- Nested Row within Card Body -->
					<div class="row justify-content-center">
						<div class="col-lg-12">
								<form class="admin-form" action="{{route('back.testimonial.update',$testimonial->id)}}" method="POST"
									enctype="multipart/form-data">

                                    @csrf

                                    @method('PUT')

									@include('alerts.alerts')

									<div class="form-group">
										<label for="name">{{ __('Name') }} *</label>
										<input type="text" name="name" class="form-control" id="name"
											placeholder="{{ __('Enter Name') }}" value="{{ $testimonial->name }}" required>
									</div>

									<div class="form-group">
										<label for="designation">{{ __('Designation') }} *</label>
										<input type="text" name="designation" class="form-control" id="designation"
											placeholder="{{ __('Enter Designation') }}" value="{{ $testimonial->designation }}" required>
									</div>

                                    <div class="form-group">
                                        <label for="rating">{{ __('Rating (1-5)') }} *</label>
                                        <select name="rating" id="rating" class="form-control" required>
                                            <option value="5" {{ $testimonial->rating == 5 ? 'selected' : '' }}>5</option>
                                            <option value="4" {{ $testimonial->rating == 4 ? 'selected' : '' }}>4</option>
                                            <option value="3" {{ $testimonial->rating == 3 ? 'selected' : '' }}>3</option>
                                            <option value="2" {{ $testimonial->rating == 2 ? 'selected' : '' }}>2</option>
                                            <option value="1" {{ $testimonial->rating == 1 ? 'selected' : '' }}>1</option>
                                        </select>
                                    </div>

									<div class="form-group">
										<label for="review">{{ __('Review') }} *</label>
										<textarea name="review" id="review" class="form-control" rows="5"
											placeholder="{{ __('Enter Review Content') }}" required>{{ $testimonial->review }}</textarea>
									</div>

									<div class="form-group">
										<label for="photo">{{ __('Set Photo') }} *</label>
										<br>
                                        <img class="admin-img" src="{{ $testimonial->photo ? asset('assets/images/'.$testimonial->photo) : asset('assets/images/placeholder.png') }}"
                                            alt="No Image Found">
                                        <br>
										<span class="mt-1">{{ __('Image Size Should Be 64 x 64 px.') }}</span>
									</div>

									<div class="form-group text-center">
											<input type="file" accept="image/*" class="upload-photo" name="photo" id="file"
												aria-label="File browser example" >
											<label for="file" class="upload-browse">
												<i class="fas fa-upload"></i> {{ __('Upload') }}
											</label>
									</div>

									<hr>
									<div class="form-group">
										<button type="submit"
											class="btn btn-secondary ">{{ __('Submit') }}</button>
									</div>

									<div>
								</form>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>

</div>

@endsection
