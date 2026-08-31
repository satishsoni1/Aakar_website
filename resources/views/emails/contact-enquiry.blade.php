<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;background:#f4f2ec;font-family:Arial,Helvetica,sans-serif;color:#1c1c1c">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f2ec;padding:24px 0">
    <tr><td align="center">
      <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border:1px solid #e3ddcf">
        <tr>
          <td style="background:#0B0D10;padding:20px 28px">
            <span style="color:#C8A45A;font-size:12px;letter-spacing:3px;text-transform:uppercase">Aakar Architects &amp; Consultants</span><br>
            <span style="color:#ECE7DB;font-size:18px">New website enquiry</span>
          </td>
        </tr>
        <tr>
          <td style="padding:24px 28px">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.6">
              @php
                $rows = [
                  'Name'         => $e->fullName(),
                  'Email'        => $e->email,
                  'Phone'        => $e->phone,
                  'Company'      => $e->company,
                  'Project type' => $e->project_type,
                  'Service'      => $e->service,
                  'Location'     => $e->location,
                ];
              @endphp
              @foreach ($rows as $label => $value)
                @if (filled($value))
                  <tr>
                    <td style="padding:6px 0;width:130px;color:#8a8474;vertical-align:top">{{ $label }}</td>
                    <td style="padding:6px 0">{{ $value }}</td>
                  </tr>
                @endif
              @endforeach
            </table>

            @if (filled($e->message))
              <p style="margin:20px 0 6px;color:#8a8474;font-size:14px">Message</p>
              <div style="white-space:pre-wrap;border-left:3px solid #C8A45A;padding:8px 0 8px 14px;font-size:14px;line-height:1.7">{{ $e->message }}</div>
            @endif

            <p style="margin:24px 0 0;font-size:12px;color:#9a9384">
              Received {{ $e->created_at->format('d M Y, H:i') }}
              @if ($e->ip_address) &middot; IP {{ $e->ip_address }} @endif
              &middot; Reference #{{ $e->id }}
            </p>
          </td>
        </tr>
      </table>
      <p style="margin:14px 0 0;font-size:11px;color:#9a9384">Reply directly to this email to respond to {{ $e->first_name }}.</p>
    </td></tr>
  </table>
</body>
</html>
