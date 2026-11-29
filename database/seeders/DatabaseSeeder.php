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
                'phone' => '(608) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oakmeresenior.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(608) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'admissions@oakmeresenior.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(608) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakmere Senior Living',
            'company_phone' => '(608) 555-0194',
            'company_email' => 'hello@oakmeresenior.example',
            'whatsapp' => '16085550194',
            'service_area' => 'Madison, Middleton, Fitchburg, Sun Prairie & Dane County',
            'tax_rate' => '5.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Community Tour', 'sku' => 'SC-TOUR', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Assisted Living Day Rate', 'sku' => 'SC-AL', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Memory Support Day Rate', 'sku' => 'SC-MEM', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 225, 'stock_qty' => 999],
            ['name' => 'Incontinence Supply Pack', 'sku' => 'SUP-INC', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Activity Supply Kit', 'sku' => 'SUP-ACT', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Respite Week Package', 'sku' => 'SC-RSP', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1290, 'stock_qty' => 999],
            ['name' => 'Wheelchair / Transport (day)', 'sku' => 'EQ-WC', 'category' => 'equipment', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 10],
            ['name' => 'Care Assessment Visit', 'sku' => 'SC-ASS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@example.com', 'phone' => '(608) 555-3301', 'company' => null, 'city' => 'Madison', 'state' => 'WI', 'zip' => '53705', 'address' => '4500 Sheboygan Ave'],
            ['name' => 'Robert Hale', 'email' => 'robert@middletonfam.com', 'phone' => '(608) 555-3310', 'company' => 'Hale Family Trust', 'city' => 'Middleton', 'state' => 'WI', 'zip' => '53562', 'address' => '7500 Hubbard Ave'],
            ['name' => 'Grace Kim', 'email' => 'ops@fitchburgcare.org', 'phone' => '(608) 555-3399', 'company' => 'Fitchburg Care Circle', 'city' => 'Fitchburg', 'state' => 'WI', 'zip' => '53711', 'address' => '5520 Lacy Rd'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(608) 555-3188', 'company' => null, 'city' => 'Sun Prairie', 'state' => 'WI', 'zip' => '53590', 'address' => '300 E Main St'],
            ['name' => 'Linda Ng', 'email' => 'linda@oakandpine.org', 'phone' => '(608) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Madison', 'state' => 'WI', 'zip' => '53703', 'address' => '100 State St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Assisted living move-in — Park', 'service_type' => 'assisted', 'status' => 'scheduled', 'sq_ft' => 30, 'quoted_amount' => 5550],
            ['customer' => 1, 'title' => 'Memory support assessment — Hale', 'service_type' => 'memory', 'status' => 'in_progress', 'sq_ft' => 14, 'quoted_amount' => 3150],
            ['customer' => 2, 'title' => 'Respite week — Fitchburg Care', 'service_type' => 'respite', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 1290],
            ['customer' => 3, 'title' => 'Community tour + assessment', 'service_type' => 'tour', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 125, 'final_amount' => 125],
            ['customer' => 4, 'title' => 'Family conference — Ortiz', 'service_type' => 'family', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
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
                    'notes' => 'Seeded demo job for Oakmere ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.50/100), 2) : 0,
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
            ['title' => 'Tour — Park family'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Care conference — Hale Trust'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'family',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Good Assisted Living Tour Actually Covers',
                'excerpt' => 'Ask about routines, not just dining rooms.',
                'cover' => 'https://images.unsplash.com/photo-1581579438747-1dc8d17bbce4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Oakmere tours walk through care levels, staffing rhythms, and how families get updates.",
            ],
            [
                'title' => 'Memory Support Is About Cues, Not Just Locks',
                'excerpt' => 'Security without purpose is not care.',
                'cover' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our memory neighborhood focuses on familiar routines and calm transitions documented for every shift.",
            ],
            [
                'title' => 'Respite Stays Work Best With a Return Plan',
                'excerpt' => 'Short-term care needs an exit path.',
                'cover' => 'https://images.unsplash.com/photo-1576765608535-5f04d1e3f289?auto=format&fit=crop&w=1200&q=80',
                'body' => "We write return-home notes so respite is relief — not an accidental permanent move.",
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
            ['category' => 'issues', 'title' => 'Family unsure about care level', 'body' => "1. Schedule assessment.
2. Review ADL notes.
3. Compare assisted vs memory.
4. Hold a family conference."],
            ['category' => 'issues', 'title' => 'Respite extended unexpectedly', 'body' => "Update stay end date. Reassess care needs. Align billing with the new window."],
            ['category' => 'guides', 'title' => 'Prep for a community tour', 'body' => "1. List current medications.
2. Note mobility needs.
3. Bring decision-makers.
4. Prepare budget questions."],
            ['category' => 'guides', 'title' => 'From tour to move-in', 'body' => "Tour.
Assessment.
Care plan.
Paperwork.
Move-in.
First family update."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add family contacts.
2. Create a residency job.
3. Schedule tours.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: residencies, inventory, invoices, scheduling.
Staff: care-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Supply stock zero before weekend', 'body' => "Confirm vendor delivery. Adjust inventory. Hold packs against open residencies."],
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
