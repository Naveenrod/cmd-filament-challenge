Overview
A Laravel 12 application built with Filament and the TALL stack (Tailwind, Alpine, Livewire, Laravel) that manages service quotes from request to completion.

What's Implemented

Core Requirements

Service Types:
Enum-based service types (Cleaning, Maintenance, Inspections) with defined hourly rates
Quote Workflow: Complete status management (Pending → Approved/Rejected → Scheduled → Invoiced)
Public Quote Form: Livewire-powered form for customer quote requests
Staff Admin Panel: Full Filament resource with CRUD operations

Email Notifications:
Customer confirmation on submission
Staff notification for new quotes
Customer notifications for approval/rejection

Search & Filters: Multi-field search and comprehensive filtering
Automated Pricing: Automatic price calculation with manual override capability
Calendar View: Bonus feature showing scheduled quotes by date
