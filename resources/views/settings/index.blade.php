@extends('layouts.app')

@section('content')
<div class="widget-card shadow-sm ">
    <h4 class="widget-title mb-3">
        <i class="fa-solid fa-gear me-2"></i>{{ __('messages.settings') }}
    </h4>

    <form method="POST" action="{{ route('settings.update') }}" >
        @csrf
        {{-- @method('PUT') --}}

        <!-- Language Selector -->
        <div class="mb-3">
            <label for="language" class="form-label">{{ __('messages.language') }}</label>
            <select name="language" id="language" onchange="this.form.submit()" class="form-select">
                <option value="en" {{ session()->get('locale') == 'en' ? 'selected' : '' }}>
                    {{ __('messages.english') }}
                
                </option>
                <option value="kh" {{ session()->get('locale') == 'kh' ? 'selected' : '' }}>
                    {{ __('messages.khmer') }}
                </option>
            </select>
        </div>

        <!-- Email (readonly) -->
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('messages.account_email') }}</label>
            <input type="email" id="email" name="email" class="form-control widget-input"
                   value="{{ $user->email ?? '' }}" disabled>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('messages.change_password') }}</label>
            <input type="password" id="password" name="password" class="form-control widget-input"
                   placeholder="{{ __('messages.new_password') }}">
        </div>

        <button type="submit" class="btn btn-primary btnInput mt-2">
            <i class="fa-solid fa-save me-2"></i>{{ __('messages.save_settings') }}
        </button>
    </form>
</div>
@endsection