<div dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" style="font-family:Tahoma,Georgia,serif;max-width:560px;margin:auto;background:#fffaf5;padding:28px;color:#1d1a1b;text-align:center">
  <h1 style="font-weight:500">{{ __('Welcome to the Maison 🌸') }}</h1>
  <p>{{ __('Here is your 10% off code for your first order:') }}</p>
  <p style="display:inline-block;border:1.5px dashed #1d1a1b;padding:8px 20px;letter-spacing:.25em">WELCOME10</p>
  <p><a href="{{ route('shop') }}" style="color:#b8924a">{{ __('Start shopping') }}</a></p>
</div>
