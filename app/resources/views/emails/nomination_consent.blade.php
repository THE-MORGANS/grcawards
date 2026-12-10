<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f6f4ee;font-family:Arial,Helvetica,sans-serif;color:#1c2541;">
  <div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:10px;padding:32px;font-size:15px;line-height:1.6;">
    <p>Hello,</p>
    <p>{{ $submission->nominator_name }} has nominated <b>{{ $submission->nominee_name }}</b> for the
      <b>{{ $submission->award->name }}</b> award, in the {{ $regionLabel }} edition of the
      {{ $submission->awardProgram->year }} GRC &amp; Financial Crime Prevention Awards.</p>
    <p>We need your consent before the nomination can be assessed. Use the link below to accept or decline.</p>
    <p style="margin:28px 0;"><a href="{{ $consentUrl }}" style="background:#c9a24b;color:#0f1a3d;text-decoration:none;font-weight:bold;padding:13px 26px;border-radius:30px;display:inline-block;">Review the nomination</a></p>
    <p style="font-size:13px;color:#666666;">If the button doesn't work, copy this address into your browser:<br>
      <span style="word-break:break-all;">{{ $consentUrl }}</span></p>
    <p style="font-size:13px;color:#666666;">If you weren't expecting this, you can ignore this email and the nomination won't go ahead.</p>
  </div>
</body>
</html>
