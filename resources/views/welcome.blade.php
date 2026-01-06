@extends('layouts.app')

@section('title', 'Welcome - Spin the Wheel')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2 text-center">
            <h1 class="display-4 mb-4">Welcome to Spin the Wheel Get Love!</h1>
            <p class="lead mb-4">
                <i class="fas fa-dice"></i> Customize your wheel and start spinning to win exciting prizes!
            </p>

            <div class="mb-5">
                <a href="{{ route('spin') }}" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-circle-notch"></i> Get Started
                </a>
                <a href="#features" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-info-circle"></i> Learn More
                </a>
            </div>

            <div class="row mt-5" id="features">
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-palette fa-3x text-primary mb-3"></i>
                            <h5 class="card-title">Customizable</h5>
                            <p class="card-text">Personalize colors, sounds, and appearance to match your style</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-success mb-3"></i>
                            <h5 class="card-title">Multiple Modes</h5>
                            <p class="card-text">Choose from spin wheel, team picker, yes/no, and more</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-save fa-3x text-info mb-3"></i>
                            <h5 class="card-title">Save & Share</h5>
                            <p class="card-text">Save your wheels and share them with friends</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card {
        transition: transform 0.3s ease;
        border: none;
    }

    .card:hover {
        transform: translateY(-10px);
    }

    body.dark-theme .card {
        background: #1a1a2e;
        color: white;
        border: 1px solid #2d2d44;
    }

    body.dark-theme .card-text {
        color: #a0a0a0;
    }
</style>
@endsection
