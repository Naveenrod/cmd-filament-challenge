<x-mail::message>
# New Quote Request

A new quote request has been submitted.

**Customer Details:**
- **Name:** {{ $quote->name }}
- **Email:** {{ $quote->email }}
- **Phone:** {{ $quote->phone }}
- **Address:** {{ $quote->address }}

**Service Details:**
- **Service:** {{ $quote->service->label() }}
- **Booking Date:** {{ $quote->booking_date->format('F j, Y \a\t g:i A') }}
- **Duration:** {{ $quote->duration }} hours
- **Estimated Price:** {{ $quote->formatted_estimated_price }}

@if($quote->notes)
**Additional Notes:**
{{ $quote->notes }}
@endif

<x-mail::button :url="route('filament.admin.resources.quotes.view', $quote)">
View Quote
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>