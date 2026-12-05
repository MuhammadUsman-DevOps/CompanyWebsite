<?php

/*
|--------------------------------------------------------------------------
| Example automations by industry
|--------------------------------------------------------------------------
| Shown on the homepage (tabs), each industry page, and /automations.
| Edit freely. Keys:
|   when     – the trigger
|   do       – the steps that run (2–3 is ideal)
|   tools    – tools involved (keep to ones we can actually connect)
|   replaces – the manual work it removes
| 'page' links an industry to its landing page route slug, if it has one.
*/

return [

    'field-service' => [
        'name' => 'Field service',
        'page' => 'field-service',
        'items' => [
            [
                'title' => 'Site visit to quote in minutes',
                'when' => 'Surveyor submits the site visit form on their phone',
                'do' => ['Price the job from your rate card', 'Send a branded PDF quote with an accept button', 'Chase unanswered quotes after 3 and 7 days'],
                'tools' => ['Job app', 'Email', 'WhatsApp'],
                'replaces' => 'Pricing quotes by hand in the evening',
            ],
            [
                'title' => 'Accepted quote books the crew',
                'when' => 'Customer accepts a quote online',
                'do' => ['Create the job and pick the first free crew slot', 'Send the customer a booking confirmation', 'Add the job to the crew\'s phone with site notes'],
                'tools' => ['Scheduler', 'Email', 'Mobile app'],
                'replaces' => 'Phone tag to book the work in',
            ],
            [
                'title' => 'Finished job becomes an invoice',
                'when' => 'Crew marks the job complete and the customer signs',
                'do' => ['Raise the invoice in Xero from the quote lines', 'Send it with before and after photos', 'Remind politely if unpaid after 7 days'],
                'tools' => ['Xero', 'Email', 'Stripe'],
                'replaces' => 'Invoices going out a week late',
            ],
            [
                'title' => 'Review request at the right moment',
                'when' => 'An invoice is paid in full',
                'do' => ['Wait one day', 'Send a Google review request by text', 'Flag any reply under 4 stars to the owner'],
                'tools' => ['Xero', 'SMS', 'Google Business'],
                'replaces' => 'Forgetting to ask for reviews',
            ],
        ],
    ],

    'logistics' => [
        'name' => 'Logistics and fleet',
        'page' => 'logistics',
        'items' => [
            [
                'title' => 'Any booking, one queue',
                'when' => 'A booking arrives by email, WhatsApp or web form',
                'do' => ['Read the pickup, drop-off, time and passengers', 'Create the booking and check driver availability', 'Confirm to the customer with the price'],
                'tools' => ['Email', 'WhatsApp', 'Dispatch board'],
                'replaces' => 'Copying bookings into a spreadsheet',
            ],
            [
                'title' => 'Compliance dates never missed',
                'when' => 'An MOT, service or insurance date is 30 days away',
                'do' => ['Book the garage slot', 'Block the vehicle on the dispatch board', 'Remind the fleet manager at 30, 14 and 3 days'],
                'tools' => ['Fleet records', 'Calendar', 'Email'],
                'replaces' => 'Finding out at the roadside',
            ],
            [
                'title' => 'Proof of delivery to invoice',
                'when' => 'Driver captures a signature and photo on delivery',
                'do' => ['Attach the proof to the job', 'Email the customer a delivery note', 'Add the job to this week\'s invoice run'],
                'tools' => ['Driver app', 'Email', 'QuickBooks'],
                'replaces' => 'Chasing paper delivery notes',
            ],
            [
                'title' => 'Driver pay without the weekend',
                'when' => 'The pay period closes',
                'do' => ['Total trips, waiting time and commissions per driver', 'Send each driver a statement to approve', 'Export approved pay to your payroll tool'],
                'tools' => ['Dispatch data', 'Email', 'Payroll'],
                'replaces' => 'Adding up driver pay by hand',
            ],
        ],
    ],

    'commerce' => [
        'name' => 'Commerce and manufacturing',
        'page' => 'commerce',
        'items' => [
            [
                'title' => 'Order straight to production',
                'when' => 'An order is paid on Shopify, a marketplace or in the showroom',
                'do' => ['Create a job card with the product specs', 'Queue it at the right production stage', 'Order materials that drop below the reorder level'],
                'tools' => ['Shopify', 'Production board', 'Suppliers'],
                'replaces' => 'Production finding out about orders late',
            ],
            [
                'title' => 'Custom orders without mistakes',
                'when' => 'A customer requests a made-to-order product',
                'do' => ['Collect size, finish and photos in a form', 'Send a spec sheet for the customer to approve', 'Release to the workshop only after approval'],
                'tools' => ['Web form', 'Email', 'Workshop board'],
                'replaces' => 'Specs lost in chat threads',
            ],
            [
                'title' => '"Where is my order?" answered for you',
                'when' => 'An order moves to the next stage',
                'do' => ['Send the customer an update by email or WhatsApp', 'Share the courier tracking link once dispatched', 'Ask for a review after delivery'],
                'tools' => ['Order hub', 'WhatsApp', 'Courier'],
                'replaces' => 'Customers phoning for updates',
            ],
            [
                'title' => 'Supplier invoices posted by AI',
                'when' => 'A supplier invoice lands in the accounts inbox',
                'do' => ['Read supplier, lines, VAT and total', 'Match it to the purchase order', 'Post to Xero, or send to a person if unsure'],
                'tools' => ['Email', 'AI extraction', 'Xero'],
                'replaces' => 'Typing invoices into the accounts',
            ],
        ],
    ],

    'property' => [
        'name' => 'Property management',
        'page' => null,
        'items' => [
            [
                'title' => 'Maintenance requests triaged',
                'when' => 'A tenant reports a repair with photos',
                'do' => ['Sort by urgency and trade', 'Send the job to the right contractor', 'Update the tenant at every step'],
                'tools' => ['Tenant form', 'WhatsApp', 'Contractor portal'],
                'replaces' => 'Repairs managed by phone and email',
            ],
            [
                'title' => 'Compliance certificates tracked',
                'when' => 'A gas safety, EICR or EPC date approaches',
                'do' => ['Book the inspection with the tenant', 'Store the new certificate on the property record', 'Alert the landlord if anything fails'],
                'tools' => ['Property records', 'Calendar', 'Email'],
                'replaces' => 'Expiry dates in a spreadsheet',
            ],
            [
                'title' => 'Rent arrears followed up',
                'when' => 'Rent is not received by the due date',
                'do' => ['Send a friendly reminder on day 1', 'Escalate on day 7 with the balance', 'Flag to the property manager on day 14'],
                'tools' => ['Bank feed', 'Email', 'SMS'],
                'replaces' => 'Chasing arrears manually',
            ],
            [
                'title' => 'Landlord statements built monthly',
                'when' => 'The month closes',
                'do' => ['Collect rent, fees and repair costs per property', 'Build a PDF statement for each landlord', 'Email it and log it in the accounts'],
                'tools' => ['Accounts', 'PDF', 'Email'],
                'replaces' => 'A day of statement prep every month',
            ],
        ],
    ],

    'professional-services' => [
        'name' => 'Professional services',
        'page' => null,
        'items' => [
            [
                'title' => 'New client onboarding',
                'when' => 'A proposal is signed',
                'do' => ['Create the client in the CRM and accounts', 'Send the welcome pack and document request list', 'Set up the project and first tasks'],
                'tools' => ['E-signature', 'HubSpot', 'Xero'],
                'replaces' => 'Setting up every client by hand',
            ],
            [
                'title' => 'Documents collected, not chased',
                'when' => 'Requested documents are still missing',
                'do' => ['Send a checklist showing what is outstanding', 'Remind every 5 days', 'Read uploaded documents and file them'],
                'tools' => ['Client portal', 'Email', 'AI extraction'],
                'replaces' => 'Endless "did you send it?" emails',
            ],
            [
                'title' => 'Time to invoice',
                'when' => 'Month end',
                'do' => ['Pull billable time per client', 'Draft invoices for review', 'Send approved invoices with payment links'],
                'tools' => ['Time tracking', 'Xero', 'Stripe'],
                'replaces' => 'Building invoices from timesheets',
            ],
            [
                'title' => 'Deadline reminders',
                'when' => 'A client filing or renewal date is 30 days away',
                'do' => ['Remind the client with what you need', 'Assign the work to the right person', 'Escalate if nothing arrives in 10 days'],
                'tools' => ['Practice records', 'Email', 'Task board'],
                'replaces' => 'Last-minute deadline scrambles',
            ],
        ],
    ],

    'hospitality' => [
        'name' => 'Restaurants',
        'page' => null,
        'items' => [
            [
                'title' => 'Every order, one pipeline',
                'when' => 'An order arrives from the website, app, QR table or till',
                'do' => ['Route it to the nearest open branch', 'Alert the kitchen until someone accepts', 'Update the customer as it is prepared and sent'],
                'tools' => ['OrderConnects', 'Kitchen display', 'WhatsApp'],
                'replaces' => 'Missed orders on tablets and chats',
            ],
            [
                'title' => 'Stock deducted by recipe',
                'when' => 'A dish is sold',
                'do' => ['Deduct each ingredient from branch stock', 'Raise a purchase order below the reorder level', 'Report food cost per branch daily'],
                'tools' => ['POS', 'Inventory', 'Suppliers'],
                'replaces' => 'Weekly stock counts and guesswork',
            ],
            [
                'title' => 'Win back lapsed customers',
                'when' => 'A regular hasn\'t ordered in 30 days',
                'do' => ['Send a personal offer by WhatsApp', 'Track whether they order again', 'Stop after one message if no response'],
                'tools' => ['Customer data', 'WhatsApp', 'Ordering site'],
                'replaces' => 'Paying aggregators to win customers back',
            ],
            [
                'title' => 'HQ report every morning',
                'when' => '08:00 every day',
                'do' => ['Compile sales, orders and prep times per branch', 'Highlight the slowest branch and top cancellations', 'Email the summary to the owners'],
                'tools' => ['POS data', 'Email'],
                'replaces' => 'Ringing branches for yesterday\'s numbers',
            ],
        ],
    ],

];
