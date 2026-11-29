<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0273',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@runwaylink.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0273',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@runwaylink.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0273',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'RunwayLink Shuttle',
            'company_phone' => '(303) 555-0273',
            'company_email' => 'hello@runwaylink.example',
            'whatsapp' => '13035550273',
            'service_area' => 'Denver, Boulder, Aurora & Front Range to DEN',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Shared Seat DEN', 'sku' => 'SH-SEAT-1', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Private Van Transfer', 'sku' => 'PV-VAN-1', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Hotel Loop Booking', 'sku' => 'HT-LOOP-1', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Group Greeter Hour', 'sku' => 'GRP-GR-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Delay Hold Extension', 'sku' => 'DLY-HLD-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 40, 'stock_qty' => 999],
            ['name' => 'Child Seat Kit', 'sku' => 'EQ-CS-1', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Luggage Cart', 'sku' => 'EQ-LUG-1', 'category' => 'equipment', 'unit_cost' => 65, 'unit_price' => 0, 'stock_qty' => 10],
            ['name' => 'Corporate Trip Report Pack', 'sku' => 'CORP-RP-1', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 25, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Brooks', 'email' => 'helen@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Blake St'],
            ['name' => 'Marcus Wei', 'email' => 'marcus@peaklodge.example', 'phone' => '(303) 555-3310', 'company' => 'Peak Lodge Hotels', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80237', 'address' => '7800 E Belleview'],
            ['name' => 'Anita Flores', 'email' => 'ops@boulderinn.example', 'phone' => '(303) 555-3399', 'company' => 'Boulder Inn Ops', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl'],
            ['name' => 'Ryan Cole', 'email' => 'ryan@frontangevents.example', 'phone' => '(720) 555-3188', 'company' => 'Front Range Events', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '14300 E Alameda'],
            ['name' => 'Grace Kim', 'email' => 'grace@denvertx.example', 'phone' => '(303) 555-3177', 'company' => 'Denver TX Corp Travel', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80206', 'address' => '3000 E 1st Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Shared ride — Brooks to DEN', 'service_type' => 'shared', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 90],
            ['customer' => 1, 'title' => 'Hotel loop — Peak Lodge', 'service_type' => 'hotel', 'status' => 'in_progress', 'sq_ft' => 14, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Private quote — Boulder Inn', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 0],
            ['customer' => 3, 'title' => 'Group greet — Front Range Events', 'service_type' => 'group', 'status' => 'completed', 'sq_ft' => 28, 'quoted_amount' => 680, 'final_amount' => 680],
            ['customer' => 4, 'title' => 'Corporate trips — Denver TX', 'service_type' => 'corporate', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 720, 'final_amount' => 720],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for RunwayLink ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Pickup — Brooks downtown'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(5, 0),
                'ends_at' => now()->addDays(1)->setTime(6, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Loop kickoff — Peak Lodge'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(7, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Flight Boards Belong in Dispatch',
                'excerpt' => 'Fixed curb times fail when inbound slides.',
                'cover' => 'https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1200&q=80',
                'body' => "RunwayLink adjusts holds from board data before travelers panic.",
            ],
            [
                'title' => 'Shared Rides That Still Make the Gate',
                'excerpt' => 'Clustering hotels is an ops craft.',
                'cover' => 'https://images.unsplash.com/photo-1556388158-158ea5ccacbd?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish cut-offs so front desks set expectations honestly.",
            ],
            [
                'title' => 'Corporate Trip Reports Without Spreadsheet Chaos',
                'excerpt' => 'Finance wants one statement.',
                'cover' => 'https://images.unsplash.com/photo-1569154941061-e231b4725ef1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Trip logs live next to invoices in the ERP.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Flight delayed 90 minutes', 'body' => "Extend hold, notify driver, update passenger SMS, log delay on the trip."],
            ['category' => 'issues', 'title' => 'Extra luggage beyond booking', 'body' => "Confirm capacity. Offer private upsell or next loop if van is full."],
            ['category' => 'guides', 'title' => 'Traveler checklist before pickup', 'body' => "Share flight number. Confirm hotel curb. Note child seats. Pack IDs."],
            ['category' => 'guides', 'title' => 'From booking to curb', 'body' => "Book.
Flight watch.
Dispatch.
Load bags.
Drop at DEN.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers/hotels.
2. Create a trip job.
3. Schedule pickups.
4. Track vehicles and kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, fleet, invoices, scheduling.
Staff: curb notes and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Trip shows arrived but passenger missing', 'body' => "Check meet point, flight claim area, and SMS log. Mark no-show after hold window."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
