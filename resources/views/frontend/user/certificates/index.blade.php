@extends('frontend.user.layouts.app')

@section('content')
<div class="container py-5">
    <h2>My Certificates</h2>

    @if($certificates->isEmpty())
        <p>You have no certificates yet.</p>
    @else
        <div class="row mt-4">
            @foreach($certificates as $certificate)
                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5>{{ $certificate->course->title }}</h5>
                            <p>Issued on: {{ $certificate->issued_at->format('F j, Y') }}</p>
                            <a href="{{ route('user.certificates.download', $certificate->id) }}" class="btn btn-primary btn-sm">
                                Download
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
