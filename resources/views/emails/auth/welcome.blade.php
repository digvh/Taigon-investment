@component('mail::message')
# Welcome to Taigon Investment!

Dear {{ $user->full_name }},

Thank you for registering with Taigon Investment – your trusted IT solutions partner in Tanzania.

Your account is currently pending admin approval. You will receive a confirmation email once your account is activated.

In the meantime, feel free to browse our products and learn more about our services.

@component('mail::button', ['url' => route('home')])
Visit Our Store
@endcomponent

If you have any questions, please contact our support team.

Thanks,<br>
{{ config('app.name') }}
@endcomponent