@php($locale = $mailLocale ?? app()->getLocale())
<div dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" style="max-width:560px;margin:0 auto;font-family:Arial,sans-serif;color:#1f2d2b;line-height:1.7;">
    <h2 style="color:#0f5f52;margin-bottom:12px;">{{ __('messages.track.otp_mail_greeting', [], $locale) }}</h2>

    <p>{{ __('messages.track.otp_mail_body', ['reference' => $reference], $locale) }}</p>

    <div style="margin:24px 0;padding:18px;border:1px dashed #b08d57;border-radius:12px;text-align:center;background:#fbf7ef;">
        <span style="font-size:32px;font-weight:700;letter-spacing:8px;color:#0f5f52;">{{ $code }}</span>
    </div>

    <p style="font-size:13px;color:#6b7a77;">{{ __('messages.track.otp_mail_footer', [], $locale) }}</p>

    <p style="font-size:12px;color:#9aa5a2;margin-top:24px;">MADAR Travel &amp; Tourism</p>
</div>
