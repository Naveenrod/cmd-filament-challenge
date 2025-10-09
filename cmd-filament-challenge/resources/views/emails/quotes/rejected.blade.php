<x-mail::message>
# Quote Request Update

Hi {{ $quote->name }},

Thank you for your interest in our {{ $quote->service->label() }} service.

Unfortunately, we're unable to proceed with your quote request at this time.

**Reason:**
{{ $quote->rejection_reason }}

If you have any questions or would like to discuss alternative options, please don't hesitate to reach out.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>