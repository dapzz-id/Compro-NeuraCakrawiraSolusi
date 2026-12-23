<x-mail::message>
# 🎉 Congratulations, {{ $application->full_name }}!

We are thrilled to inform you that your application for the position of **{{ $career->title }}** at **{{ config('app.name') }}** has been **accepted**.

---

<x-mail::panel>
**Position:** {{ $career->title }}
**Type:** {{ $career->type }}
**Location:** {{ $career->location }}
@if($career->salary_min || $career->salary_max)
**Salary Range:** IDR {{ number_format($career->salary_min ?? 0, 0, ',', '.') }} – IDR {{ number_format($career->salary_max ?? 0, 0, ',', '.') }}
@endif
</x-mail::panel>

Our HR team will reach out to you shortly with further details regarding the next steps of the onboarding process.

Please keep an eye on your inbox, including your spam folder, for any communication from our team.

If you have any questions in the meantime, feel free to reply to this email.

<x-mail::button :url="config('app.url')" color="primary">
Visit Our Website
</x-mail::button>

Warm regards,
**{{ config('app.name') }} — HR Team**

---
*This is an automated email. If you believe you received this by mistake, please disregard it.*
</x-mail::message>
