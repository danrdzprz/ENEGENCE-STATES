@extends('layouts.app')

@section('content')
<div class="error-container" style="text-align: center; padding: 50px;">
    <h1 style="font-size: 72px; color: #e3342f;">500</h1>
    <h2>{{ __('web.errors.500.title') }}</h2>
    
    <p class="error-message">
        {{ $message['message'] ?? __('web.errors.500.description') }}
    </p>

    <div style="margin-top: 30px;">
        <a href="{{ route('web.states.index') }}" class="link-offset-2 link-underline link-underline-opacity-0">
            <i class="bi bi-arrow-left"></i> {{ __('web.common.back') }}
        </a>
    </div>
</div>
@endsection