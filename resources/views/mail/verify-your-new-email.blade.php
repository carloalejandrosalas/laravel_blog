<x-mail::message>
# Email Verification

Please verify your new email address by clicking the button below.

<x-mail::button :url="$url">
Verify Email Address
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
