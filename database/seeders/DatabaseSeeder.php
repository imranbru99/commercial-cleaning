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
                'phone' => '(404) 555-0514',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@brightspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0514',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'dispatch@brightspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0514',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Brightspan Commercial Clean',
            'company_phone' => '(404) 555-0514',
            'company_email' => 'hello@brightspan.example',
            'whatsapp' => '14045550514',
            'service_area' => 'Atlanta, Buckhead, Midtown, Decatur & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Night Janitorial Route', 'sku' => 'CC-NIGHT', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Day Porter Shift', 'sku' => 'CC-PORT', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Medical Suite Clean', 'sku' => 'CC-MED', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 650, 'stock_qty' => 999],
            ['name' => 'Floor Care Event', 'sku' => 'CC-FLOOR', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Post-Construction Clean', 'sku' => 'CC-POST', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Paper Towel Case', 'sku' => 'SUP-PAPER', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Disinfectant Gallon', 'sku' => 'SUP-DIS', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Microfiber Bundle', 'sku' => 'SUP-MF', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 45],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Renee Brooks', 'email' => 'renee@peachtreeops.example', 'phone' => '(404) 555-4401', 'company' => 'Peachtree Ops', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30303', 'address' => '191 Peachtree St'],
            ['name' => 'Dev Patel', 'email' => 'dev@midtownsuites.example', 'phone' => '(404) 555-4410', 'company' => 'Midtown Suites', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '100 10th St'],
            ['name' => 'Clara Hughes', 'email' => 'ops@buckheadmed.example', 'phone' => '(404) 555-4499', 'company' => 'Buckhead Med', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30326', 'address' => '3340 Peachtree Rd'],
            ['name' => 'Sam Ortiz', 'email' => 'sam.ortiz@example.com', 'phone' => '(404) 555-4188', 'company' => null, 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '200 E Ponce de Leon'],
            ['name' => 'Nina Cho', 'email' => 'nina@retailcorridor.example', 'phone' => '(404) 555-4177', 'company' => 'Retail Corridor LLC', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30305', 'address' => '3500 Peachtree Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Night route — Peachtree Ops', 'service_type' => 'night', 'status' => 'scheduled', 'sq_ft' => 45000, 'quoted_amount' => 1800],
            ['customer' => 1, 'title' => 'Day porter — Midtown Suites', 'service_type' => 'porter', 'status' => 'in_progress', 'sq_ft' => 22000, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Medical suite — Buckhead Med', 'service_type' => 'medical', 'status' => 'quoted', 'sq_ft' => 8500, 'quoted_amount' => 650],
            ['customer' => 3, 'title' => 'Floor care — Retail Corridor', 'service_type' => 'floor', 'status' => 'completed', 'sq_ft' => 12000, 'quoted_amount' => 980, 'final_amount' => 960],
            ['customer' => 4, 'title' => 'Post-construction — Ortiz Decatur', 'service_type' => 'post_const', 'status' => 'invoiced', 'sq_ft' => 18000, 'quoted_amount' => 2400, 'final_amount' => 2350],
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
                    'notes' => 'Seeded demo job for Brightspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.90/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.90/100), 2) : 0,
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
            ['title' => 'Night kickoff — Peachtree Ops'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'night',
                'starts_at' => now()->addDays(1)->setTime(20, 0),
                'ends_at' => now()->addDays(1)->setTime(23, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Floor care — Retail Corridor'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'floor',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Zone Checklists Beat Vague Night Reports',
                'excerpt' => 'If it is not checked, it did not happen.',
                'cover' => 'https://images.unsplash.com/photo-1497366811353-94c9e4c1e0c6?auto=format&fit=crop&w=1200&q=80',
                'body' => "Brightspan ties restroom and kitchen zones to Atlanta contracts so audits are simple.",
            ],
            [
                'title' => 'Supply Stockouts Are a Scheduling Problem',
                'excerpt' => 'Running out of paper is not random.',
                'cover' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track consumables against open sites.",
            ],
            [
                'title' => 'Post-Construction Cleans Need Dust Plans',
                'excerpt' => 'Fine dust hides until move-in day.',
                'cover' => 'https://images.unsplash.com/photo-1628177142898-93e36e4e3a50?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scoped HEPA attention keeps occupancy timelines intact.",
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
            ['category' => 'issues', 'title' => 'Restroom missed on night route', 'body' => "1. Review checklist.
2. Re-dispatch crew.
3. Photo confirm.
4. Note corrective action."],
            ['category' => 'issues', 'title' => 'Paper towels out mid-week', 'body' => "Adjust supply par levels. Restock. Update inventory."],
            ['category' => 'guides', 'title' => 'How to request a commercial site walk', 'body' => "1. Share address and hours.
2. Note sensitive areas.
3. List current pain points.
4. Book walk."],
            ['category' => 'guides', 'title' => 'From proposal to first night', 'body' => "Walk.
Scope.
Proposal.
Kickoff.
Checklist.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add facility clients.
2. Create a site/route job.
3. Schedule crews.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: sites, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Disinfectant inventory low', 'body' => "Reorder gallons. Adjust after delivery. Hold stock against open routes."],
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
