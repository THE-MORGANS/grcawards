<!DOCTYPE html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#1b2030;">
  <div style="max-width:600px;margin:0 auto;background:#ffffff;border-top:4px solid #16224c;padding:28px;font-size:15px;line-height:1.6;">
    <p><b>New {{ $enquiry->type }} enquiry, {{ $enquiry->eventLabel() }}</b></p>
    @foreach([
      'Name' => $enquiry->name,
      'Job title' => $enquiry->job_title,
      'Organisation' => $enquiry->organisation,
      'Country' => $enquiry->country,
      'Email' => $enquiry->email,
      'Telephone' => $enquiry->phone,
    ] + $enquiry->answers() as $label => $value)
    <p style="margin:0 0 10px;"><span style="color:#545b6e;">{{ $label }}</span><br>{!! nl2br(e($value)) !!}</p>
    @endforeach
    <p style="font-size:13px;color:#545b6e;">Reply to this email to answer {{ $enquiry->name }} directly.</p>
  </div>
</body>
</html>
