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
                'phone' => '(713) 555-4925',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@recoverlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(713) 555-4925',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@recoverlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(713) 555-4925',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Recoverlane Travel Desk',
            'company_phone' => '(713) 555-4925',
            'company_email' => 'hello@recoverlane.example',
            'whatsapp' => '17135554925',
            'service_area' => 'Houston, Greater Texas & U.S. post-surgery recovery travel corridors',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'RL-BRIEF', 'category' => 'service', 'unit_cost' => 24, 'unit_price' => 440, 'stock_qty' => 999],
            ['name' => 'Aftercare Match Desk', 'sku' => 'RL-AFT', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 920, 'stock_qty' => 999],
            ['name' => 'Recovery Itinerary', 'sku' => 'RL-REC', 'category' => 'service', 'unit_cost' => 28, 'unit_price' => 360, 'stock_qty' => 999],
            ['name' => 'Companion Lodging Desk', 'sku' => 'RL-COM', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Transfer Packet Routing', 'sku' => 'RL-XFER', 'category' => 'service', 'unit_cost' => 34, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'RL-CARE', 'category' => 'supplies', 'unit_cost' => 52, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Private Concierge Add-On', 'sku' => 'RL-PRIV', 'category' => 'service', 'unit_cost' => 11, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'RL-SUP', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 210, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(713) 555-5421', 'company' => null, 'city' => 'Houston', 'state' => 'TX', 'zip' => '77056', 'address' => '2800 Post Oak Blvd'],
            ['name' => 'Evan Brooks', 'email' => 'evan@medicalcentercollective.example', 'phone' => '(713) 555-5422', 'company' => 'Medical Center Collective', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77030', 'address' => '100 Fannin St'],
            ['name' => 'Maya Quinn', 'email' => 'ops@sugarlandserve.example', 'phone' => '(713) 555-5423', 'company' => 'Sugar Land Serve Collective', 'city' => 'Sugar Land', 'state' => 'TX', 'zip' => '77479', 'address' => '200 Town Center Blvd'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(713) 555-5424', 'company' => null, 'city' => 'The Woodlands', 'state' => 'TX', 'zip' => '77380', 'address' => '222 Lake Robbins Dr'],
            ['name' => 'Avery Ng', 'email' => 'avery@recoverlanenet.example', 'phone' => '(713) 555-5425', 'company' => 'Recoverlane Network', 'city' => 'Houston', 'state' => 'TX', 'zip' => '77002', 'address' => '300 Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 440],
            ['customer' => 1, 'title' => 'Aftercare - Medical Center Collective', 'service_type' => 'aftercare', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 920],
            ['customer' => 2, 'title' => 'Recovery - Sugar Land Serve', 'service_type' => 'recovery', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 360],
            ['customer' => 3, 'title' => 'Companion - Park', 'service_type' => 'companion', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 280, 'final_amount' => 280],
            ['customer' => 4, 'title' => 'Transfer - Recoverlane Net', 'service_type' => 'transfer', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 195, 'final_amount' => 195],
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
                    'notes' => 'Seeded demo job for Recoverlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Aftercare - Medical Center Collective'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'aftercare',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Aftercare Windows on Day One',
                'excerpt' => 'A vague aftercare list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Recoverlane keeps lodging holds and kit counts on one Houston board.",
            ],
            [
                'title' => 'Recovery Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a post-surgery travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Recovery jobs attach discharge notes before deposits lock.",
            ],
            [
                'title' => 'Transfer Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Transfer jobs publish credits per trip.",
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
            ['category' => 'issues', 'title' => 'Aftercare cancelled after travel nights locked', 'body' => "Open the aftercare desk, hold travel nights, then update the match with alternate lodging."],
            ['category' => 'issues', 'title' => 'Transfer packet short mid-trip', 'body' => "Pull the transfer board, reissue packet notes, then confirm with the companion desk."],
            ['category' => 'guides', 'title' => 'First post-surgery recovery travel intake checklist', 'body' => "1. List surgery and aftercare needs.
2. Note companion preferences.
3. Share transfer windows.
4. Flag packet budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Aftercare match.
Recovery itinerary.
Companion lodging.
Transfer packet.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create recovery travel matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
