<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width"></head>
<body style="margin:0;background:#f4f4f5;font-family:Arial,Helvetica,sans-serif;color:#18181b">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:28px 12px">
    <tr><td align="center">
      <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#fff;border-radius:10px;overflow:hidden">
        <tr><td style="background:#750505;padding:18px 28px;color:#fff;font-size:18px;font-weight:bold;letter-spacing:.04em;text-transform:uppercase">{{ config('wellsports.brand.name') }}</td></tr>
        <tr><td style="padding:28px;font-size:15px;line-height:1.6">@yield('body')</td></tr>
        <tr><td style="padding:16px 28px;border-top:1px solid #eee;font-size:12px;color:#71717a">{{ config('wellsports.brand.legal_entity') }} · {{ config('wellsports.brand.phone') }} · {{ config('wellsports.brand.email') }}</td></tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
