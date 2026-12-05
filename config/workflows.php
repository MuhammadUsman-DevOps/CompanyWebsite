<?php

/*
|--------------------------------------------------------------------------
| Featured workflow per industry
|--------------------------------------------------------------------------
| Drawn as a 3-lane canvas: customer (c), the client's own system built by
| Devlints (s), and their team & tools (t). Keys match config/automations.php.
|
|   nodes:  id, lane (c|s|t), col (1-7), app (icon key: partials/c_app_tile), name, sub, kind (trigger|if)
|   edges:  [from, to, optional 'Yes'|'No']   (the run follows Yes)
|   screen: the record in their system that fills in as the workflow runs.
|           events: [node id, text, meta]  -> appears when that node runs
|   phone:  small inset of what the customer sees. messages: at (node id), from (us|them), text
*/

return [

    'field-service' => [
        'title' => 'Enquiry to paid job',
        'summary' => 'From the first enquiry to the invoice in Xero, every step lands in one job record your office and crews share. The customer just gets quick, clear updates.',
        'lanes' => ['c' => 'Customer', 's' => 'Your system', 't' => 'Crews and tools'],
        'nodes' => [
            ['id' => 'a', 'lane' => 'c', 'col' => 1, 'app' => 'form', 'name' => 'Website enquiry', 'sub' => 'Crown lift, 3 trees', 'kind' => 'trigger'],
            ['id' => 'b', 'lane' => 's', 'col' => 2, 'app' => 'db', 'name' => 'Customer + job created', 'sub' => 'No retyping'],
            ['id' => 'c', 'lane' => 't', 'col' => 3, 'app' => 'phone', 'name' => 'Site survey', 'sub' => 'Photos, notes, risks'],
            ['id' => 'd', 'lane' => 's', 'col' => 4, 'app' => 'calc', 'name' => 'Quote from rate card', 'sub' => '£1,240 inc. VAT'],
            ['id' => 'e', 'lane' => 'c', 'col' => 5, 'app' => 'whatsapp', 'name' => 'Accepts quote', 'sub' => 'One-tap link'],
            ['id' => 'f', 'lane' => 's', 'col' => 6, 'app' => 'calendar', 'name' => 'Crew scheduled', 'sub' => 'Crew A · Thu 08:00'],
            ['id' => 'g', 'lane' => 't', 'col' => 6, 'app' => 'phone', 'name' => 'Crew job sheet', 'sub' => 'Signed on site'],
            ['id' => 'h', 'lane' => 's', 'col' => 7, 'app' => 'invoice', 'name' => 'Invoice raised', 'sub' => 'Pay link sent'],
            ['id' => 'i', 'lane' => 't', 'col' => 7, 'app' => 'xero', 'name' => 'Synced to Xero', 'sub' => 'Reconciled on payment'],
        ],
        'edges' => [['a', 'b'], ['b', 'c'], ['c', 'd'], ['d', 'e'], ['e', 'f'], ['f', 'g'], ['g', 'h'], ['h', 'i']],
        'screen' => [
            'app' => 'Acme Tree Care',
            'nav' => ['Dashboard', 'Jobs', 'Customers', 'Schedule', 'Quotes', 'Invoices', 'Team'],
            'active' => 'Jobs',
            'record' => 'Job #J-4812',
            'title' => 'Crown lift, 3 beech trees',
            'status' => 'Invoiced',
            'person' => ['Sarah Collins', ['14 Elm Road, Guildford', '07700 900123', 'Customer since 2024']],
            'facts' => [['Quote', '£1,240 · accepted'], ['Crew', 'Crew A (Tom, Ravi)'], ['Booked', 'Thu 08:00'], ['Invoice', 'INV-1043']],
            'events' => [
                ['a', 'Enquiry received from website', '09:12'],
                ['b', 'Customer and job created', '09:12'],
                ['c', 'Survey done · 6 photos, risk check', 'Tom · 11:40'],
                ['d', 'Quote Q-2291 sent · £1,240', '11:52'],
                ['e', 'Quote accepted by customer', '13:05'],
                ['f', 'Scheduled · Crew A, Thu 08:00', '13:05'],
                ['g', 'Job completed and signed off', 'Thu 14:20'],
                ['h', 'Invoice INV-1043 sent with pay link', 'Thu 14:21'],
                ['i', 'Synced to Xero', 'Thu 14:21'],
            ],
        ],
        'phone' => [
            'contact' => 'Acme Tree Care',
            'messages' => [
                ['at' => 'd', 'from' => 'us', 'text' => 'Hi Sarah, here\'s your quote: £1,240 inc. VAT.', 'button' => 'View and accept'],
                ['at' => 'e', 'from' => 'them', 'text' => 'Accepted 👍'],
                ['at' => 'f', 'from' => 'us', 'text' => 'Booked for Thursday 08:00 with Crew A.'],
            ],
        ],
    ],

    'logistics' => [
        'title' => 'Booking to billed trip',
        'summary' => 'Bookings from any channel become one record with the customer, driver, vehicle and price attached. Dispatch, drivers and accounts all work from it.',
        'lanes' => ['c' => 'Customer', 's' => 'Your system', 't' => 'Drivers and tools'],
        'nodes' => [
            ['id' => 'a', 'lane' => 'c', 'col' => 1, 'app' => 'email', 'name' => 'Booking request', 'sub' => 'Email, WhatsApp, web', 'kind' => 'trigger'],
            ['id' => 'b', 'lane' => 's', 'col' => 2, 'app' => 'ai', 'name' => 'Booking created', 'sub' => 'Details read by AI'],
            ['id' => 'c', 'lane' => 's', 'col' => 3, 'app' => 'if', 'name' => 'Driver free?', 'sub' => 'Checks the board', 'kind' => 'if'],
            ['id' => 'd', 'lane' => 't', 'col' => 3, 'app' => 'bell', 'name' => 'Dispatcher alerted', 'sub' => 'Only if no one is free'],
            ['id' => 'e', 'lane' => 's', 'col' => 4, 'app' => 'route', 'name' => 'Driver assigned', 'sub' => 'James · LV71 KDN'],
            ['id' => 'f', 'lane' => 'c', 'col' => 5, 'app' => 'sms', 'name' => 'Confirmation', 'sub' => 'Driver, car, time'],
            ['id' => 'g', 'lane' => 't', 'col' => 5, 'app' => 'phone', 'name' => 'Driver app', 'sub' => 'Job + navigation'],
            ['id' => 'h', 'lane' => 's', 'col' => 6, 'app' => 'db', 'name' => 'Trip closed', 'sub' => 'Proof of delivery'],
            ['id' => 'i', 'lane' => 't', 'col' => 7, 'app' => 'xero', 'name' => 'Invoice run', 'sub' => 'QuickBooks / Xero'],
        ],
        'edges' => [['a', 'b'], ['b', 'c'], ['c', 'e', 'Yes'], ['c', 'd', 'No'], ['e', 'f'], ['e', 'g'], ['g', 'h'], ['h', 'i']],
        'screen' => [
            'app' => 'Northway Transport',
            'nav' => ['Dashboard', 'Bookings', 'Dispatch', 'Customers', 'Drivers', 'Vehicles', 'Billing'],
            'active' => 'Bookings',
            'record' => 'Booking #T-9920',
            'title' => 'Heathrow T5 → Canary Wharf',
            'status' => 'Completed',
            'person' => ['Rachel Moore', ['Hartwell Legal · account customer', '020 7946 0321', '38 trips this year']],
            'facts' => [['Pickup', 'Thu 14:30, T5 arrivals'], ['Driver', 'James (D14)'], ['Vehicle', 'E-Class · LV71 KDN'], ['Price', '£86 · on account']],
            'events' => [
                ['a', 'Booking email received', '10:02'],
                ['b', 'Booking created · 2 passengers, flight BA117', '10:02'],
                ['c', 'Availability checked · 3 drivers free', '10:02'],
                ['e', 'Assigned to James (D14)', '10:03'],
                ['f', 'Confirmation sent to Rachel', '10:03'],
                ['g', 'Driver accepted the job', '10:05'],
                ['h', 'Delivered · signature captured', 'Thu 15:41'],
                ['i', 'Added to monthly invoice', 'Thu 15:41'],
            ],
        ],
        'phone' => [
            'contact' => 'Northway Transport',
            'messages' => [
                ['at' => 'a', 'from' => 'them', 'text' => 'Car from Heathrow T5 to Canary Wharf, Thu, landing 14:10. 2 people.'],
                ['at' => 'f', 'from' => 'us', 'text' => 'Confirmed: Thu 14:30, driver James, silver E-Class LV71 KDN.', 'button' => 'Track driver'],
            ],
        ],
    ],

    'commerce' => [
        'title' => 'Paid order to delivered product',
        'summary' => 'Every order, from any channel, becomes one record that drives the workshop, the stock and the customer updates, so everyone sees the same status.',
        'lanes' => ['c' => 'Customer', 's' => 'Your system', 't' => 'Workshop and tools'],
        'nodes' => [
            ['id' => 'a', 'lane' => 'c', 'col' => 1, 'app' => 'shop', 'name' => 'Order paid', 'sub' => 'Shopify · £1,480', 'kind' => 'trigger'],
            ['id' => 'b', 'lane' => 's', 'col' => 2, 'app' => 'db', 'name' => 'Order + customer', 'sub' => 'Every channel, one list'],
            ['id' => 'c', 'lane' => 's', 'col' => 3, 'app' => 'if', 'name' => 'Oak in stock?', 'sub' => 'vs reorder level', 'kind' => 'if'],
            ['id' => 'd', 'lane' => 't', 'col' => 3, 'app' => 'truck', 'name' => 'Purchase order', 'sub' => 'Only if stock is low'],
            ['id' => 'e', 'lane' => 's', 'col' => 4, 'app' => 'box', 'name' => 'Materials reserved', 'sub' => '2.4m³ oak'],
            ['id' => 'f', 'lane' => 't', 'col' => 5, 'app' => 'factory', 'name' => 'Workshop board', 'sub' => 'Job card + stages'],
            ['id' => 'g', 'lane' => 'c', 'col' => 5, 'app' => 'whatsapp', 'name' => 'Progress update', 'sub' => '"In production"'],
            ['id' => 'h', 'lane' => 's', 'col' => 6, 'app' => 'route', 'name' => 'Dispatch booked', 'sub' => 'Courier + tracking'],
            ['id' => 'i', 'lane' => 'c', 'col' => 7, 'app' => 'sms', 'name' => 'Delivered', 'sub' => 'Review request'],
        ],
        'edges' => [['a', 'b'], ['b', 'c'], ['c', 'e', 'Yes'], ['c', 'd', 'No'], ['e', 'f'], ['e', 'g'], ['f', 'h'], ['h', 'i']],
        'screen' => [
            'app' => 'Oak & Iron',
            'nav' => ['Dashboard', 'Orders', 'Production', 'Stock', 'Customers', 'Suppliers', 'Reports'],
            'active' => 'Orders',
            'record' => 'Order #O-3306',
            'title' => 'Sideboard, solid oak · 180 cm',
            'status' => 'Delivered',
            'person' => ['Emma Hughes', ['Bristol BS8', '07700 900456', '2nd order']],
            'facts' => [['Channel', 'Shopify'], ['Value', '£1,480 · paid'], ['Materials', '2.4m³ oak reserved'], ['Due', 'Fri 18 Dec']],
            'events' => [
                ['a', 'Order paid on Shopify', 'Mon 09:31'],
                ['b', 'Order and customer created', 'Mon 09:31'],
                ['c', 'Stock checked · oak available', 'Mon 09:31'],
                ['e', 'Materials reserved', 'Mon 09:31'],
                ['f', 'Job card on workshop board · Cutting', 'Mon 09:32'],
                ['g', 'Customer told: in production', 'Mon 09:32'],
                ['h', 'Dispatch booked · DPD tracking', 'Thu 16:10'],
                ['i', 'Delivered · review requested', 'Fri 11:05'],
            ],
        ],
        'phone' => [
            'contact' => 'Oak & Iron',
            'messages' => [
                ['at' => 'g', 'from' => 'us', 'text' => 'Your oak sideboard is now in production. We\'ll update you at each stage.'],
                ['at' => 'h', 'from' => 'us', 'text' => 'It\'s on its way! Arriving Friday.', 'button' => 'Track delivery'],
            ],
        ],
    ],

    'property' => [
        'title' => 'Repair request to landlord statement',
        'summary' => 'A tenant\'s repair report becomes a ticket on the property record. Contractors, tenants and landlords all get updates, and the cost lands on the right statement.',
        'lanes' => ['c' => 'Tenant and landlord', 's' => 'Your system', 't' => 'Contractors and tools'],
        'nodes' => [
            ['id' => 'a', 'lane' => 'c', 'col' => 1, 'app' => 'form', 'name' => 'Repair reported', 'sub' => 'Photos attached', 'kind' => 'trigger'],
            ['id' => 'b', 'lane' => 's', 'col' => 2, 'app' => 'db', 'name' => 'Ticket on property', 'sub' => 'Flat 3, 14 Harbour St'],
            ['id' => 'c', 'lane' => 's', 'col' => 3, 'app' => 'ai', 'name' => 'Triage', 'sub' => 'Urgent · plumbing'],
            ['id' => 'd', 'lane' => 't', 'col' => 4, 'app' => 'user', 'name' => 'Contractor accepts', 'sub' => 'Contractor portal'],
            ['id' => 'e', 'lane' => 's', 'col' => 5, 'app' => 'calendar', 'name' => 'Visit booked', 'sub' => 'Wed 10:00–12:00'],
            ['id' => 'f', 'lane' => 'c', 'col' => 5, 'app' => 'whatsapp', 'name' => 'Tenant updated', 'sub' => 'Every step'],
            ['id' => 'g', 'lane' => 't', 'col' => 6, 'app' => 'doc', 'name' => 'Job done + invoice', 'sub' => 'Uploaded by contractor'],
            ['id' => 'h', 'lane' => 's', 'col' => 7, 'app' => 'chart', 'name' => 'Cost on statement', 'sub' => 'Landlord account'],
            ['id' => 'i', 'lane' => 'c', 'col' => 7, 'app' => 'email', 'name' => 'Landlord notified', 'sub' => 'With photos'],
        ],
        'edges' => [['a', 'b'], ['b', 'c'], ['c', 'd'], ['d', 'e'], ['e', 'f'], ['e', 'g'], ['g', 'h'], ['h', 'i']],
        'screen' => [
            'app' => 'Harbour Lettings',
            'nav' => ['Dashboard', 'Properties', 'Tenants', 'Maintenance', 'Contractors', 'Landlords', 'Compliance'],
            'active' => 'Maintenance',
            'record' => 'Ticket #M-0217',
            'title' => 'Leaking boiler · Flat 3, 14 Harbour St',
            'status' => 'Resolved',
            'person' => ['Priya Shah', ['Tenant since Mar 2025', '07700 900789', 'Landlord: John Ellis']],
            'facts' => [['Priority', 'Urgent'], ['Trade', 'Plumbing'], ['Contractor', 'FlowRight Plumbing'], ['Cost', '£185 · to landlord']],
            'events' => [
                ['a', 'Reported by tenant · 2 photos', 'Tue 18:40'],
                ['b', 'Ticket created on Flat 3', 'Tue 18:40'],
                ['c', 'Triaged: urgent, plumbing', 'Tue 18:40'],
                ['d', 'FlowRight Plumbing accepted', 'Tue 19:05'],
                ['e', 'Visit booked · Wed 10:00–12:00', 'Tue 19:05'],
                ['f', 'Tenant updated by WhatsApp', 'Tue 19:05'],
                ['g', 'Fixed · invoice £185 uploaded', 'Wed 11:30'],
                ['h', 'Cost added to landlord statement', 'Wed 11:31'],
                ['i', 'Landlord notified with photos', 'Wed 11:31'],
            ],
        ],
        'phone' => [
            'contact' => 'Harbour Lettings',
            'messages' => [
                ['at' => 'a', 'from' => 'them', 'text' => 'The boiler is leaking under the kitchen cupboard.'],
                ['at' => 'f', 'from' => 'us', 'text' => 'Thanks Priya. A plumber is booked for Wed 10:00–12:00.'],
            ],
        ],
    ],

    'professional-services' => [
        'title' => 'Client documents to a finished file',
        'summary' => 'Documents clients send are filed on their record, read by AI and posted to the books. Your team sees exactly what\'s missing for each client, without chasing by email.',
        'lanes' => ['c' => 'Client', 's' => 'Your system', 't' => 'Team and tools'],
        'nodes' => [
            ['id' => 'a', 'lane' => 'c', 'col' => 1, 'app' => 'upload', 'name' => 'Documents uploaded', 'sub' => 'Client portal', 'kind' => 'trigger'],
            ['id' => 'b', 'lane' => 's', 'col' => 2, 'app' => 'db', 'name' => 'Filed to client', 'sub' => 'Collins & Co · 2026/27'],
            ['id' => 'c', 'lane' => 's', 'col' => 3, 'app' => 'ai', 'name' => 'AI reads each file', 'sub' => 'Supplier, VAT, totals'],
            ['id' => 'd', 'lane' => 's', 'col' => 4, 'app' => 'if', 'name' => 'Confidence ≥ 95%?', 'sub' => 'Per field', 'kind' => 'if'],
            ['id' => 'e', 'lane' => 't', 'col' => 4, 'app' => 'user', 'name' => 'Human review', 'sub' => 'Only if unsure'],
            ['id' => 'f', 'lane' => 't', 'col' => 5, 'app' => 'xero', 'name' => 'Posted to Xero', 'sub' => 'Coded + attached'],
            ['id' => 'g', 'lane' => 's', 'col' => 6, 'app' => 'calendar', 'name' => 'Checklist updated', 'sub' => '6 of 8 received'],
            ['id' => 'h', 'lane' => 'c', 'col' => 7, 'app' => 'email', 'name' => 'Client receipt', 'sub' => 'Plus what\'s missing'],
        ],
        'edges' => [['a', 'b'], ['b', 'c'], ['c', 'd'], ['d', 'f', 'Yes'], ['d', 'e', 'No'], ['f', 'g'], ['g', 'h']],
        'screen' => [
            'app' => 'Brightline Accountants',
            'nav' => ['Dashboard', 'Clients', 'Documents', 'Deadlines', 'Tasks', 'Billing', 'Team'],
            'active' => 'Clients',
            'record' => 'Client file',
            'title' => 'Collins & Co Ltd · Year end 2026',
            'status' => '6 of 8 docs',
            'person' => ['Mark Collins', ['Director', '07700 900321', 'Client since 2022']],
            'facts' => [['Manager', 'Aisha Khan'], ['Deadline', '31 Jan 2027'], ['Missing', 'Oct bank statement'], ['Missing', 'Nov payroll report']],
            'events' => [
                ['a', '3 documents uploaded by Mark', '08:14'],
                ['b', 'Filed to Collins & Co · 2026/27', '08:14'],
                ['c', 'Read: 2 invoices, 1 receipt', '08:15'],
                ['d', 'All fields above 95% confidence', '08:15'],
                ['f', 'Posted to Xero with attachments', '08:15'],
                ['g', 'Checklist: 6 of 8 received', '08:15'],
                ['h', 'Receipt sent · 2 items still missing', '08:16'],
            ],
        ],
        'phone' => [
            'contact' => 'Brightline Accountants',
            'messages' => [
                ['at' => 'h', 'from' => 'us', 'text' => 'Thanks Mark, we\'ve got 3 documents. Still needed: Oct bank statement, Nov payroll.', 'button' => 'Upload the rest'],
            ],
        ],
    ],

    'hospitality' => [
        'title' => 'Order to kitchen to HQ',
        'summary' => 'Orders from every channel land in one system that alerts the right branch, runs the kitchen and delivery, and updates sales and stock for HQ.',
        'lanes' => ['c' => 'Customer', 's' => 'Your system', 't' => 'Branch and tools'],
        'nodes' => [
            ['id' => 'a', 'lane' => 'c', 'col' => 1, 'app' => 'shop', 'name' => 'Order placed', 'sub' => 'Web, app, QR, till', 'kind' => 'trigger'],
            ['id' => 'b', 'lane' => 's', 'col' => 2, 'app' => 'db', 'name' => 'Order + customer', 'sub' => '14th order'],
            ['id' => 'c', 'lane' => 's', 'col' => 3, 'app' => 'route', 'name' => 'Routed to branch', 'sub' => 'Nearest open'],
            ['id' => 'd', 'lane' => 't', 'col' => 4, 'app' => 'ticket', 'name' => 'Kitchen alert', 'sub' => 'Rings until accepted'],
            ['id' => 'e', 'lane' => 's', 'col' => 5, 'app' => 'clock', 'name' => 'Prep timer', 'sub' => 'Status tracked'],
            ['id' => 'f', 'lane' => 'c', 'col' => 5, 'app' => 'whatsapp', 'name' => 'Live updates', 'sub' => 'Preparing → on the way'],
            ['id' => 'g', 'lane' => 't', 'col' => 6, 'app' => 'truck', 'name' => 'Rider assigned', 'sub' => 'Live tracking'],
            ['id' => 'h', 'lane' => 's', 'col' => 7, 'app' => 'box', 'name' => 'Sales + stock', 'sub' => 'Deducted by recipe'],
            ['id' => 'i', 'lane' => 't', 'col' => 7, 'app' => 'chart', 'name' => 'HQ dashboard', 'sub' => 'Every branch'],
        ],
        'edges' => [['a', 'b'], ['b', 'c'], ['c', 'd'], ['d', 'e'], ['e', 'f'], ['e', 'g'], ['g', 'h'], ['h', 'i']],
        'screen' => [
            'app' => 'Bite Street HQ',
            'nav' => ['Dashboard', 'Orders', 'Kitchen', 'Delivery', 'Menu', 'Stock', 'Branches'],
            'active' => 'Orders',
            'record' => 'Order #BS-21285',
            'title' => 'Delivery · Manchester Northern Quarter',
            'status' => 'Delivered',
            'person' => ['Ali Raza', ['14 orders · last 3 days ago', '07700 900654', 'Prefers WhatsApp updates']],
            'facts' => [['Items', '2× Zinger, Fries, 2× Mint'], ['Total', '£34.60 · paid'], ['Prep', '12m 40s'], ['Rider', 'Kamran']],
            'events' => [
                ['a', 'Order placed on the app', '19:02'],
                ['b', 'Matched to Ali Raza · 14th order', '19:02'],
                ['c', 'Routed to Northern Quarter', '19:02'],
                ['d', 'Accepted by kitchen', '19:03'],
                ['e', 'Ready · prep 12m 40s', '19:15'],
                ['f', 'Customer updated: on the way', '19:16'],
                ['g', 'Rider Kamran · delivered', '19:31'],
                ['h', 'Sales logged · stock deducted', '19:31'],
                ['i', 'Included in HQ report', '19:31'],
            ],
        ],
        'phone' => [
            'contact' => 'Bite Street',
            'messages' => [
                ['at' => 'd', 'from' => 'us', 'text' => 'Order received! The kitchen is on it.'],
                ['at' => 'f', 'from' => 'us', 'text' => 'Your order is on the way with Kamran.', 'button' => 'Track rider'],
            ],
        ],
    ],

];
