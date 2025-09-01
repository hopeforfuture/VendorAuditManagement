<!DOCTYPE html>
<html>
  <head>
    <title>Welcome Message</title>
  </head>
  <body>
    <p>
      Hi {{ $name }},
    </p>
    <h3>Password reset successfully!</h3><br>
    <p>Thanks and Regards,</p>
    <p>{{ config('app.name') }}</p>
  </body>
</html>