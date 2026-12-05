<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Product;

/**
 * Pages for the niche-focused site (Nov–Dec 2026 rebuild).
 * Industry page copy lives here so all three pages share one template.
 */
class SiteController extends Controller
{
    private function industries(): array
    {
        $offerItems = [
            'We map how work moves from enquiry to invoice in your business',
            'A written plan of what to automate, ordered by payback',
            'One working automation built and handed over, yours to keep',
            'Sprint fee credited against a full build if you go ahead',
        ];

        return [
            'field-service' => [
                'name' => 'Field service and trades',
                'seo_title' => 'Field Service Software for UK Trades | Devlints',
                'seo_description' => 'Job management, quoting and crew scheduling software for UK tree care, landscaping, facilities and cleaning firms, from a team that runs one for a UK operator.',
                'headline' => 'Every job, crew and quote in one system.',
                'subhead' => 'Operations software for UK tree care, landscaping, facilities and cleaning businesses that have outgrown spreadsheets and off-the-shelf job apps.',
                'mock' => 'field',
                'pains_title' => 'Sound familiar?',
                'pains' => [
                    ['Slow quotes', 'Quoting takes an evening', 'Prices live in a spreadsheet only one person understands, so quotes go out days after the site visit.', 'rate-card quoting that sends a branded PDF in minutes.'],
                    ['Lost paperwork', 'Crews work from WhatsApp', 'Job details arrive in a group chat, and half the photos and sign-offs never reach the office.', 'mobile job sheets with photos, risk assessments and sign-off.'],
                    ['Re-typing', 'Five tools that don\'t talk', 'A job app, an accounting tool, a calendar and two spreadsheets, with someone copying between them.', 'one system, connected to Xero or QuickBooks.'],
                    ['Late cash', 'Invoices go out a week late', 'Nobody confirms the job is finished, so the invoice waits and so does the money.', 'a finished job raises the invoice automatically.'],
                ],
                'build_title' => 'What we build for field service businesses',
                'build_intro' => 'Each piece can stand alone or plug into the tools you already use.',
                'features' => [
                    ['quote', 'Quoting', 'Rate cards, your pricing rules and branded PDF quotes customers accept online.'],
                    ['calendar', 'Crew scheduling', 'Crews, vehicles and equipment on one board the office and the field both see.'],
                    ['mobile', 'Mobile job sheets', 'Site notes, photos, risk assessments and customer signatures on any phone.'],
                    ['invoice', 'Job to invoice', 'A completed job becomes an invoice in Xero or QuickBooks, with no re-typing.'],
                    ['bell', 'Customer updates', 'Booking confirmations, "on our way" texts and review requests sent for you.'],
                    ['chart', 'Owner dashboard', 'Jobs booked, revenue per crew and quotes waiting for an answer, live.'],
                ],
                'proof_label' => 'Case study',
                'proof_title' => 'A UK tree-care business has run on our platform for four years.',
                'proof_text' => 'Enquiries, rate-card quotes, crew scheduling, job sheets and invoicing in one system, built and maintained by the same team since day one. Client name withheld under NDA; reference call available.',
                'facts' => [['4 yrs', 'in daily production'], ['1', 'system instead of five'], ['Same', 'team since day one']],
                'case_route' => 'work.tree_care',
                'offer_name' => 'Field Service Operations Sprint',
                'offer_price' => '£1,950',
                'offer_items' => $offerItems,
                'faq' => [
                    ['Why not just use Jobber or ServiceM8?', 'Use them if they fit. We build when they don\'t, or connect them to the rest of your tools so you stop re-typing data.'],
                    ['You\'re not in our office. How does that work day to day?', 'We overlap with UK working hours every weekday, demo progress on a call every two weeks, and you own all code and data from day one.'],
                    ['What does a full build cost?', 'It depends on scope. The sprint gives you a fixed quote before you commit to anything larger.'],
                    ['Can you take over software someone else built?', 'Yes. We start with a code review so you know what you have before we change anything.'],
                ],
                'lead_title' => 'Tell us how jobs move through your business today.',
            ],

            'logistics' => [
                'name' => 'Logistics and fleet',
                'seo_title' => 'Fleet & Dispatch Software for UK Operators | Devlints',
                'seo_description' => 'Custom booking, dispatch, driver and fleet management software for UK transport, chauffeur and delivery operators.',
                'headline' => 'Bookings, drivers and vehicles on one screen.',
                'subhead' => 'Dispatch, fleet and driver-pay software for UK transport, chauffeur and delivery operators, built around how your dispatchers already work.',
                'mock' => 'fleet',
                'pains_title' => 'Sound familiar?',
                'pains' => [
                    ['Scattered bookings', 'Bookings arrive in five places', 'Phone, WhatsApp, email and a web form, with someone copying each one into a spreadsheet.', 'one booking inbox for every channel.'],
                    ['Missed maintenance', 'You find out at the roadside', 'MOTs, services and insurance renewals live in someone\'s calendar, until they don\'t.', 'vehicle records with automatic reminders.'],
                    ['Manual pay', 'Driver pay takes a weekend', 'Trips, waiting time and commissions are added up by hand at the end of every month.', 'trip-by-trip pay calculated as you go.'],
                    ['Receipt backlog', 'Fuel and toll receipts pile up', 'Paper receipts wait in a drawer until someone has a free afternoon to type them in.', 'AI that reads receipts from a photo.'],
                ],
                'build_title' => 'What we build for fleet operators',
                'build_intro' => 'Built around your fleet size, your pricing and the way your dispatchers already work.',
                'features' => [
                    ['chat', 'Booking intake', 'Web, WhatsApp, email and account customers into one booking queue.'],
                    ['route', 'Live dispatch', 'Assign drivers, track status and see every trip on one board and map.'],
                    ['truck', 'Vehicle compliance', 'MOT, service, insurance and permit dates with reminders before they lapse.'],
                    ['users', 'Driver app', 'Jobs, navigation, proof of delivery and timesheets on the driver\'s phone.'],
                    ['invoice', 'Driver pay and invoicing', 'Trips, waiting time and commissions calculated automatically.'],
                    ['doc', 'Receipt capture', 'Fuel, tolls and parking read from photos and posted to your accounts.'],
                ],
                'proof_label' => 'Why us for logistics',
                'proof_title' => 'Dispatch and scheduling are problems we already run in production.',
                'proof_text' => 'We built and run OrderConnects, which routes orders to branches and assigns delivery drivers with live tracking. Our longest-running client platform schedules crews and equipment every day. The same building blocks go into every fleet project.',
                'facts' => [['4 yrs', 'running a scheduling platform'], ['Live', 'driver dispatch in OrderConnects'], ['Own AI', 'for receipts and invoices']],
                'case_route' => null,
                'offer_name' => 'Fleet Operations Sprint',
                'offer_price' => '£1,950',
                'offer_items' => $offerItems,
                'faq' => [
                    ['Can it connect to our vehicle trackers?', 'Usually, yes. Most trackers offer an API; we check yours during the sprint.'],
                    ['Do drivers need a special phone?', 'No. The driver app works on ordinary Android and iPhone handsets.'],
                    ['What does a full build cost?', 'It depends on fleet size and scope. The sprint gives you a fixed quote before you commit.'],
                    ['Who owns the software?', 'You do. All code and data are yours from day one.'],
                ],
                'lead_title' => 'Tell us how a booking becomes a paid trip today.',
            ],

            'commerce' => [
                'name' => 'Commerce and manufacturing',
                'seo_title' => 'Order & Production Software for Product Brands | Devlints',
                'seo_description' => 'Custom software connecting online orders, production, stock and delivery for UK brands that sell online and make their own product.',
                'headline' => 'From online order to workshop to doorstep.',
                'subhead' => 'The systems behind brands that sell online and make their own product: orders, production, stock and delivery connected end to end.',
                'mock' => 'commerce',
                'pains_title' => 'Sound familiar?',
                'pains' => [
                    ['Many channels', 'Orders come from everywhere', 'Your website, marketplaces and showroom each keep their own list, and production finds out late.', 'one order hub for every channel.'],
                    ['Unknown stock', 'Stock is a guess', 'Nobody knows true stock or materials until someone walks the warehouse.', 'live stock and materials tracking.'],
                    ['Custom orders', 'Made-to-order goes wrong', 'Specs live in chat threads, so the wrong colour or size gets made.', 'structured custom orders with approvals.'],
                    ['Support load', '"Where is my order?"', 'Customers chase updates, and each answer takes three phone calls.', 'automatic status updates by email and WhatsApp.'],
                ],
                'build_title' => 'What we build for product brands',
                'build_intro' => 'Connected to your store (Shopify, WooCommerce or custom) and your accounting tool.',
                'features' => [
                    ['layers', 'Order hub', 'Web, marketplace and showroom orders in one queue with one set of statuses.'],
                    ['factory', 'Production queues', 'Job cards and production stages generated from each order.'],
                    ['box', 'Stock and materials', 'Live stock across store, warehouse and workshop, with reorder alerts.'],
                    ['quote', 'Custom orders', 'Specs, approvals and photos captured in a form, not a chat thread.'],
                    ['bell', 'Customer updates', 'Order confirmed, in production, dispatched: sent automatically.'],
                    ['doc', 'Supplier invoices', 'Supplier invoices and delivery notes read by AI and posted to your accounts.'],
                ],
                'proof_label' => 'Why us for commerce',
                'proof_title' => 'We build the storefront and everything after the order.',
                'proof_text' => 'We built and run OrderConnects, an ordering platform where every channel feeds one pipeline, with stock deducted by recipe and live reporting. We also run our own consumer products with paying users, so we know both sides of a sale.',
                'facts' => [['1', 'pipeline for every sales channel'], ['Own', 'products with paying users'], ['AI', 'for supplier invoices']],
                'case_route' => null,
                'offer_name' => 'Order-to-Delivery Sprint',
                'offer_price' => '£1,950',
                'offer_items' => $offerItems,
                'faq' => [
                    ['Do we have to leave Shopify?', 'No. We usually keep your store and build the operations layer behind it.'],
                    ['Can you handle made-to-order products?', 'Yes. Custom specs, approvals and production tracking are a common part of our builds.'],
                    ['What does a full build cost?', 'It depends on scope. The sprint gives you a fixed quote before you commit.'],
                    ['Who owns the software?', 'You do. All code and data are yours from day one.'],
                ],
                'lead_title' => 'Tell us what happens after someone clicks "buy".',
            ],
        ];
    }

    public function industry(string $slug)
    {
        $all = $this->industries();
        abort_unless(isset($all[$slug]), 404);

        return view('site.industry', ['page' => $all[$slug], 'slug' => $slug]);
    }

    public function services()
    {
        return view('site.services');
    }

    public function work()
    {
        // Case studies managed in the admin panel (Filament > Case Studies)
        $caseStudies = CaseStudy::latest()->get();

        return view('site.work', compact('caseStudies'));
    }

    public function treeCare()
    {
        return view('site.case_tree_care');
    }

    public function automations()
    {
        return view('site.automations');
    }

    public function dedicatedTeam()
    {
        return view('site.dedicated_team');
    }

    /** Version A of the homepage (Nov 2026), kept for comparison. */
    public function homeA()
    {
        return view('site.home', ['products' => self::featuredProducts()]);
    }

    /** Version B of the homepage, for comparison. */
    public function homeB()
    {
        return view('site.home_b', ['products' => self::featuredProducts()]);
    }

    /** Version C of the homepage (now the live homepage). */
    public function homeC()
    {
        return view('site.home_c');
    }

    public static function featuredProducts()
    {
        return Product::where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->orderBy('order', 'asc')
            ->get();
    }
}
