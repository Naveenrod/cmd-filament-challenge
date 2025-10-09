<x-mail::message>
# Your Quote Has Been Approved

Hi {{ $quote->name }},

Great news! We've reviewed your quote request and we're ready to move forward.

**Quote Details:**
- **Service:** {{ $quote->service->label() }}
- **Scheduled Date:** {{ $quote->booking_date->format('F j, Y \a\t g:i A') }}
- **Duration:** {{ $quote->duration }} hours
- **Total Price:** {{ $quote->formatted_final_price }}

We'll be in touch shortly to confirm the final details and schedule your service.

If you have any questions, please reply to this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>