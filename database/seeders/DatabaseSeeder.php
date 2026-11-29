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
                'phone' => '(512) 555-0144',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@meritspanadvisors.example'],
            [
                'name' => 'Elena Brooks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0144',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advisors@meritspanadvisors.example'],
            [
                'name' => 'Jordan Blake',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0144',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Meritspan Advisors',
            'company_phone' => '(512) 555-0144',
            'company_email' => 'hello@meritspanadvisors.example',
            'whatsapp' => '15125550144',
            'service_area' => 'Austin, Round Rock, Cedar Park & Central Texas',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Scholarship Match Audit', 'sku' => 'SCH-MATCH', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Essay Intensive Package', 'sku' => 'SCH-ESSAY', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'FAFSA/CSS Guidance', 'sku' => 'SCH-FAFSA', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Interview Prep Session', 'sku' => 'SCH-INTV', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Award Appeal Package', 'sku' => 'SCH-APPEAL', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Essay Packet Kit', 'sku' => 'KIT-ESSAY', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Deadline Calendar Print', 'sku' => 'SUP-CAL', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 80],
            ['name' => 'Family Strategy Session', 'sku' => 'SCH-FAM', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Nguyen', 'email' => 'ava.nguyen@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '400 W 2nd St'],
            ['name' => 'Marcus Reed', 'email' => 'marcus@roundrockfamilies.org', 'phone' => '(512) 555-3310', 'company' => 'Round Rock Families Collective', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '201 E Main St'],
            ['name' => 'Priya Shah', 'email' => 'ops@cedarparkstem.org', 'phone' => '(512) 555-3399', 'company' => 'Cedar Park STEM Network', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '450 Cypress Creek Rd'],
            ['name' => 'Liam Ortega', 'email' => 'liam.ortega@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1800 S Lamar Blvd'],
            ['name' => 'Nora Patel', 'email' => 'nora@austinprepacademy.example', 'phone' => '(512) 555-3177', 'company' => 'Austin Prep Academy', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78759', 'address' => '11600 Metric Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Match audit — Ava Nguyen', 'service_type' => 'match', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 240],
            ['customer' => 1, 'title' => 'Essay intensive — Reed', 'service_type' => 'essay', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'FAFSA guidance — Cedar Park', 'service_type' => 'fafsa', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 3, 'title' => 'Interview prep — Liam Ortega', 'service_type' => 'interview', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 160, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'Family strategy — Austin Prep', 'service_type' => 'family', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 280, 'final_amount' => 280],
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
                    'notes' => 'Seeded demo job for Meritspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Match audit — Ava Nguyen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Essay intensive — Marcus Reed'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'essay',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Build a Scholarship Match List That Is Actually Finishable',
                'excerpt' => 'Prioritize fit over volume.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Meritspan ranks awards by eligibility, effort, and deadline reality.',
            ],
            [
                'title' => 'Essay Drafts: From Story Dump to Submission',
                'excerpt' => 'Structure beats perfectionism.',
                'cover' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'body' => 'We coach outlines first so revisions stay focused.',
            ],
            [
                'title' => 'When Families Should Start Award Appeals',
                'excerpt' => 'Timing and documentation matter.',
                'cover' => 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80',
                'body' => 'Appeals work best with competing offers and clear need notes.',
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
            ['category' => 'issues', 'title' => 'Missed a scholarship deadline', 'body' => "1. Check if late submissions are accepted.
2. Move that award to next cycle.
3. Update the Meritspan calendar.
4. Book a match refresh."],
            ['category' => 'issues', 'title' => 'Essay stuck in revision loops', 'body' => "Limit reviewers, return to the outline, and schedule an intensive block."],
            ['category' => 'guides', 'title' => 'Prep for a scholarship match audit', 'body' => "1. Gather GPA and activities.
2. List target schools.
3. Note financial need flags.
4. Bring prior award attempts."],
            ['category' => 'guides', 'title' => 'From match list to first submission', 'body' => "Audit.
Essay draft.
Proof.
Submit.
Log outcome.
Invoice closed."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add student families.
2. Create advising cases.
3. Schedule consults.
4. Track essay packets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Family cannot find portal notes', 'body' => "Resend the case summary email and confirm the correct student record."],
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