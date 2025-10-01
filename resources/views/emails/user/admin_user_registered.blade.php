@php($u = $user)
<div style="font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial, 'Apple Color Emoji', 'Segoe UI Emoji'; background:#f6f7fb; padding:24px;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:760px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 1px 3px rgba(16,24,40,.08), 0 1px 2px rgba(16,24,40,.06);">
        <tr>
            <td style="padding:20px 24px; background:#0ea5e9; color:#fff;">
                <div style="font-size:18px; font-weight:700;">New User Registered</div>
                <div style="opacity:.9; font-size:13px;">{{ now()->format('d.m.Y H:i') }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:16px 24px;">
                <div style="font-weight:700; color:#0f172a; margin-bottom:6px;">User Details</div>
                <div style="color:#334155; font-size:14px; line-height:1.6;">
                    <div><strong>Name:</strong> {{ $u->name }}</div>
                    <div><strong>Email:</strong> {{ $u->email }}</div>
                    <div><strong>Username:</strong> {{ $u->username }}</div>
                    <div><strong>Type:</strong> {{ $u->user_type }}</div>
                    <div><strong>Active:</strong> {{ $u->is_active ? 'Yes' : 'No' }}</div>
                    <div><strong>Admin:</strong> {{ $u->is_admin ? 'Yes' : 'No' }}</div>
                    @if($u->agency_id)
                        <div><strong>Agency ID:</strong> {{ $u->agency_id }}</div>
                    @endif
                    @if($u->taxi_provider_id)
                        <div><strong>Provider ID:</strong> {{ $u->taxi_provider_id }}</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>
</div>


