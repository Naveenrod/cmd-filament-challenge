<x-mail::message>
# Quote Request Received

Hi {{ $quote->name }},

Thank you for requesting a quote for our {{ $quote->service->label() }} service.

**Quote Details:**
- **Service:** {{ $quote->service->label() }}
- **Preferred Date:** {{ $quote->booking_date->format('F j, Y \a\t g:i A') }}
- **Duration:** {{ $quote->duration }} hours
- **Location:** {{ $quote->address }}

We've received your request and our team will review it shortly. You'll receive an email from us within 24-48 hours with your quote.

If you have any questions in the meantime, please don't hesitate to reach out.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>