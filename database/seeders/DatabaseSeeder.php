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
                'phone' => '(602) 555-0255',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@inkmarkidentity.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0255',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@inkmarkidentity.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0255',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Inkmark Identity',
            'company_phone' => '(602) 555-0255',
            'company_email' => 'hello@inkmarkidentity.example',
            'whatsapp' => '16025550255',
            'service_area' => 'Phoenix, Scottsdale, Mesa, Tempe & East Valley',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Live Scan Visit', 'sku' => 'FP-LIVE', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Ink FD-258 Card Set', 'sku' => 'FP-INK', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 40, 'stock_qty' => 999],
            ['name' => 'Mobile Onsite Half-Day', 'sku' => 'FP-MOB', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Licensing Packet Review', 'sku' => 'FP-PKT', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Rejection Reprint Visit', 'sku' => 'FP-REP', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Employer Bulk Desk Wave', 'sku' => 'FP-BULK', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Ink Card Stock Pack', 'sku' => 'SUP-CARD', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Portable Scanner Day Kit', 'sku' => 'EQ-SCAN', 'category' => 'equipment', 'unit_cost' => 20, 'unit_price' => 60, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Quinn', 'email' => 'riley@example.com', 'phone' => '(602) 555-3401', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2400 E Camelback Rd'],
            ['name' => 'Morgan Ellis', 'email' => 'morgan@scottsdalenursing.example', 'phone' => '(480) 555-3410', 'company' => 'Scottsdale Nursing Cohort', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7301 E Indian School'],
            ['name' => 'Hector Diaz', 'email' => 'ops@mesaschools.org', 'phone' => '(480) 555-3499', 'company' => 'Mesa Schools HR', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '63 E Main St'],
            ['name' => 'Grace Kim', 'email' => 'grace.kim@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '200 E 5th St'],
            ['name' => 'Omar Hassan', 'email' => 'omar@valleyhire.example', 'phone' => '(602) 555-3177', 'company' => 'Valley Hire Group', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '1 N Central Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Live Scan — Riley Quinn', 'service_type' => 'livescan', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 45],
            ['customer' => 1, 'title' => 'Bulk desk — Scottsdale Nursing', 'service_type' => 'bulk', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 150],
            ['customer' => 2, 'title' => 'Mobile onsite — Mesa Schools', 'service_type' => 'mobile', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 450],
            ['customer' => 3, 'title' => 'Ink cards — Grace Kim', 'service_type' => 'ink', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 80, 'final_amount' => 80],
            ['customer' => 4, 'title' => 'Reprint — Valley Hire Group', 'service_type' => 'reprint', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 105, 'final_amount' => 105],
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
                    'notes' => 'Seeded demo job for Inkmark ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Live Scan — Riley Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'livescan',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Packet review — Scottsdale Nursing'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'packet',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why ORI Codes Belong on the Visit Card',
                'excerpt' => 'Routing mistakes waste weeks.',
                'cover' => 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Inkmark stores agency codes with the Phoenix appointment so submissions go to the right board.",
            ],
            [
                'title' => 'Ink Quality Checks Before You Leave',
                'excerpt' => 'Rejects should be rare.',
                'cover' => 'https://images.unsplash.com/photo-1633265486064-086b219458ec?auto=format&fit=crop&w=1200&q=80',
                'body' => "Technicians review rolled prints before clients walk out.",
            ],
            [
                'title' => 'Mobile Days Employers Can Forecast',
                'excerpt' => 'Headcount drives the kit list.',
                'cover' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Onsite jobs track stations and invoices by wave.",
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
            ['category' => 'issues', 'title' => 'Agency rejected card for light ridges', 'body' => "1. Open the original visit.
2. Book a reprint.
3. Adjust ink pressure notes.
4. Attach rejection letter to the job."],
            ['category' => 'issues', 'title' => 'Missing ORI on Live Scan order', 'body' => "Pause submission, confirm agency code with the client, update the visit, then resubmit."],
            ['category' => 'guides', 'title' => 'What to bring to fingerprinting', 'body' => "1. Government photo ID.
2. Agency forms / ORI.
3. Payment method.
4. Any prior rejection letter if reprinting."],
            ['category' => 'guides', 'title' => 'From appointment to submission receipt', 'body' => "Book.
Packet check.
Capture.
Quality review.
Submit.
Receipt on file.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create visit jobs.
3. Schedule appointments.
4. Track card stock.
5. Invoice visits.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: capture notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Ink card stock shows zero', 'body' => "Check open visits holding packs. Return unused stock. Reorder FD-258 packs if under threshold."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
