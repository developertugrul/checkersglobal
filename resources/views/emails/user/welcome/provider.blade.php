<div style="font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial, 'Apple Color Emoji', 'Segoe UI Emoji'; background:#f6f7fb; padding:24px;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:640px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 1px 3px rgba(16,24,40,.08), 0 1px 2px rgba(16,24,40,.06);">
        <tr>
            <td style="padding:24px; background:#22c55e; color:#fff;">
                <div style="font-size:18px; font-weight:700;">{{ config('app.name') }}</div>
                <div style="opacity:.9; font-size:14px;">{{ __('mail.welcome.tagline') }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:28px 24px 20px 24px;">
                <div style="font-size:20px; font-weight:700; color:#0f172a;">{{ __('mail.welcome.title.provider', ['name' => $name]) }}</div>
                <p style="margin:12px 0 0 0; color:#334155; font-size:14px; line-height:1.6;">{{ __('mail.welcome.body.provider.1') }}</p>
                <p style="margin:8px 0 0 0; color:#334155; font-size:14px; line-height:1.6;">{{ __('mail.welcome.body.provider.2') }}</p>

                <div style="margin-top:20px;">
                    <a href="{{ url('/provider') }}" style="display:inline-block; background:#22c55e; color:#fff; text-decoration:none; font-weight:600; padding:10px 16px; border-radius:9999px;">{{ __('mail.welcome.actions.go_dashboard') }}</a>
                </div>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 24px 24px 24px; color:#64748b; font-size:12px;">
                {{ __('mail.welcome.footer') }}
            </td>
        </tr>
    </table>
</div>


