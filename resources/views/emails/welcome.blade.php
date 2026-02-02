@component('mail::message')
# Welcome to Botswana Services
#
<h1>Dev Test</h1>
The body of your message.

@component('mail::button', ['url' => ''])
Button Text
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent