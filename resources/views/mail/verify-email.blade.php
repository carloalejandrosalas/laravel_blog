<x-mail::message>
# Welcome to Laravel Blog

Please click the button below to verify your email address and continue with the registration process.

<x-mail::button :url="$url">
Verify your email
</x-mail::button>

If you did not create an account, no further action is required.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
