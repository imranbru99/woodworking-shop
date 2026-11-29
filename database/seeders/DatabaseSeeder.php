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
                'phone' => '(828) 555-0673',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@millbench.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0673',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@millbench.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0673',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Millbench Woodworks',
            'company_phone' => '(828) 555-0673',
            'company_email' => 'hello@millbench.example',
            'whatsapp' => '18285550673',
            'service_area' => 'Asheville, Western NC mountains & regional residential/commercial clients',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Cabinet Linear Foot', 'sku' => 'MB-CAB-LF', 'category' => 'service', 'unit_cost' => 95.0, 'unit_price' => 280.0, 'stock_qty' => 999],
            ['name' => 'Furniture Piece', 'sku' => 'MB-FURN', 'category' => 'product', 'unit_cost' => 320.0, 'unit_price' => 1200.0, 'stock_qty' => 15],
            ['name' => 'Built-In Section', 'sku' => 'MB-BI', 'category' => 'service', 'unit_cost' => 400.0, 'unit_price' => 1450.0, 'stock_qty' => 999],
            ['name' => 'Door / Millwork Unit', 'sku' => 'MB-DOOR', 'category' => 'product', 'unit_cost' => 180.0, 'unit_price' => 620.0, 'stock_qty' => 25],
            ['name' => 'Finish Sample Board', 'sku' => 'MB-SAMP', 'category' => 'service', 'unit_cost' => 25.0, 'unit_price' => 75.0, 'stock_qty' => 999],
            ['name' => 'Install Day Crew', 'sku' => 'MB-INST', 'category' => 'service', 'unit_cost' => 450.0, 'unit_price' => 950.0, 'stock_qty' => 999],
            ['name' => 'White Oak Bundle', 'sku' => 'LUM-WO', 'category' => 'inventory', 'unit_cost' => 220.0, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Finish Oil Kit', 'sku' => 'FIN-OIL', 'category' => 'inventory', 'unit_cost' => 28.0, 'unit_price' => 0, 'stock_qty' => 45],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lila Monroe', 'email' => 'lila@example.com', 'phone' => '(828) 555-9401', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '40 N Market St'],
            ['name' => 'Jake Rivera', 'email' => 'jake@blueridgehomes.co', 'phone' => '(828) 555-9410', 'company' => 'Blue Ridge Homes', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '200 Sweeten Creek Rd'],
            ['name' => 'Helen Cho', 'email' => 'ops@mountainlodge.co', 'phone' => '(828) 555-9499', 'company' => 'Mountain Lodge Co', 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 W State St'],
            ['name' => 'Tom Ellis', 'email' => 'tom.ellis@example.com', 'phone' => '(828) 555-9488', 'company' => null, 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28739', 'address' => '300 N Main St'],
            ['name' => 'Priya Desai', 'email' => 'priya@westavldesign.co', 'phone' => '(828) 555-9477', 'company' => 'West AVL Design', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '800 Haywood Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Kitchen cabinets — Monroe', 'service_type' => 'cabinetry', 'status' => 'scheduled', 'sq_ft' => 28, 'quoted_amount' => 7840],
            ['customer' => 1, 'title' => 'Built-in wall — Blue Ridge', 'service_type' => 'builtin', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Lodge millwork — Mountain Lodge', 'service_type' => 'millwork', 'status' => 'quoted', 'sq_ft' => 16, 'quoted_amount' => 9920],
            ['customer' => 3, 'title' => 'Dining table — Ellis', 'service_type' => 'furniture', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 1200, 'final_amount' => 1200],
            ['customer' => 4, 'title' => 'Install package — West AVL', 'service_type' => 'install', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 1900, 'final_amount' => 1900],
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
                    'notes' => 'Seeded demo job for Millbench ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Design consult — Monroe'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'cabinetry',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Site measure — Blue Ridge'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'builtin',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Shop Drawings Before First Cut',
                'excerpt' => 'Field guesses waste expensive lumber.',
                'cover' => 'https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Millbench locks drawings and deposits before panels leave the rack.",
            ],
            [
                'title' => 'Finish Boards Clients Can Approve',
                'excerpt' => 'Phone photos lie about color.',
                'cover' => 'https://images.unsplash.com/photo-1565193566173-7a0ee3dbe261?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log stain and oil samples so production matches the approved board.",
            ],
            [
                'title' => 'Install Windows That Hold',
                'excerpt' => 'Vague weeks break GC schedules.',
                'cover' => 'https://images.unsplash.com/photo-1622147681246-984faef9c3b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Install appointments store access notes and crew size in ERP.",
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
            ['category' => 'issues', 'title' => 'Finish color off from sample board', 'body' => "1. Pull finish recipe.
2. Compare oil lot.
3. Recoat or remake.
4. Log variance on ticket."],
            ['category' => 'issues', 'title' => 'Field dim mismatch on built-in', 'body' => "Hold panels, remeasure on site, and revise shop ticket before recut."],
            ['category' => 'guides', 'title' => 'From consult to install', 'body' => "1. Design consult.
2. Shop drawings.
3. Deposit.
4. Mill/finish.
5. QC.
6. Install and punch list."],
            ['category' => 'guides', 'title' => 'Cabinetry kickoff checklist', 'body' => "Appliance specs.
Hardware board.
Finish sample.
Site access.
Deposit invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a build/job.
3. Schedule consults and installs.
4. Track lumber and finish kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: builds, inventory, invoices, scheduling.
Staff: bench and install updates."],
            ['category' => 'troubleshoot', 'title' => 'Lumber stock zero but rack has boards', 'body' => "Adjust after receiving. Link open tickets to reserved bundles. Recount weekly."],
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
