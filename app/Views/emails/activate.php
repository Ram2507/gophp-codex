<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Activate Your GoPHP Account</title>
  </head>
  <body style="margin:0;padding:0;background:#eef2f7;font-family:Arial,sans-serif;color:#0b1220;">
    <table role="presentation" style="width:100%;padding:32px 12px;background:#eef2f7;">
      <tr>
        <td align="center">
          <table role="presentation" style="width:100%;max-width:560px;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 24px 48px rgba(12,18,32,0.12);">
            <tr>
              <td style="background:linear-gradient(135deg,#0b1220,#1f5aa6);padding:24px 32px;color:#ffffff;">
                <div style="font-size:18px;font-weight:700;letter-spacing:0.4px;">GoPHP</div>
                <div style="font-size:14px;opacity:0.8;margin-top:6px;">Activate your new account</div>
              </td>
            </tr>
            <tr>
              <td style="padding:32px;">
                <h2 style="margin:0 0 12px;font-size:24px;color:#0b1220;">Welcome, <?= esc($username) ?>!</h2>
                <p style="margin:0 0 18px;color:#5b6b7c;font-size:15px;line-height:1.6;">
                  Thanks for joining GoPHP. Please confirm your email address to activate your account and unlock your dashboard.
                </p>
                <div style="text-align:center;margin:28px 0;">
                  <a href="<?= esc($activationLink) ?>" style="display:inline-block;background:#1f5aa6;color:#ffffff;text-decoration:none;padding:14px 28px;border-radius:999px;font-weight:600;">
                    Activate Account
                  </a>
                </div>
                <p style="margin:0 0 8px;color:#5b6b7c;font-size:13px;">This link will expire in 24 hours.</p>
                <p style="margin:0;color:#5b6b7c;font-size:13px;">
                  If the button does not work, copy and paste this link into your browser:
                </p>
                <p style="margin:8px 0 20px;word-break:break-all;color:#1f5aa6;font-size:13px;">
                  <?= esc($activationLink) ?>
                </p>
                <hr style="border:none;border-top:1px solid #e6eaf0;margin:20px 0;" />
                <p style="margin:0;color:#8a98a9;font-size:12px;">
                  If you did not sign up for GoPHP, you can safely ignore this email.
                </p>
              </td>
            </tr>
          </table>
          <p style="margin:16px 0 0;color:#9aa6b2;font-size:12px;">GoPHP Training & Development</p>
        </td>
      </tr>
    </table>
  </body>
</html>
