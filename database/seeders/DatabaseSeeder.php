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
                'phone' => '(404) 555-0168',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@reelforge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(404) 555-0168',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'production@reelforge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(404) 555-0168',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Reelforge Media',
            'company_phone' => '(404) 555-0168',
            'company_email' => 'hello@reelforge.example',
            'whatsapp' => '14045550168',
            'service_area' => 'Atlanta, Decatur, Marietta & Metro Atlanta',
            'tax_rate' => '8.90',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Shoot Day Crew (3)', 'sku' => 'VD-CREW-3', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 3600, 'stock_qty' => 25],
            ['name' => 'Cinema Camera Kit Day', 'sku' => 'VD-CAM-DAY', 'category' => 'gear', 'unit_cost' => 250, 'unit_price' => 550, 'stock_qty' => 10],
            ['name' => 'Wireless Lav Pair', 'sku' => 'VD-LAV-2', 'category' => 'gear', 'unit_cost' => 45, 'unit_price' => 110, 'stock_qty' => 20],
            ['name' => 'Drone Package Day', 'sku' => 'VD-DRONE', 'category' => 'gear', 'unit_cost' => 200, 'unit_price' => 450, 'stock_qty' => 8],
            ['name' => 'Edit Hour Bundle', 'sku' => 'VD-EDIT-HR', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 60],
            ['name' => 'Color Grade Pass', 'sku' => 'VD-COLOR', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 850, 'stock_qty' => 30],
            ['name' => 'Social Cutdown Pack', 'sku' => 'VD-SOCIAL', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 750, 'stock_qty' => 40],
            ['name' => 'Brand Film Package', 'sku' => 'VD-BRAND', 'category' => 'service', 'unit_cost' => 4500, 'unit_price' => 9800, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Hale', 'email' => 'jordan@peachtreeops.example', 'phone' => '(404) 555-3301', 'company' => 'Peachtree Ops Co', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30308', 'address' => '675 Ponce de Leon Ave'],
            ['name' => 'Priya Das', 'email' => 'priya@decaturlabs.example', 'phone' => '(404) 555-3310', 'company' => 'Decatur Labs', 'city' => 'Decatur', 'state' => 'GA', 'zip' => '30030', 'address' => '100 Clairemont Ave'],
            ['name' => 'Marcus Webb', 'email' => 'marcus@mariettamfg.example', 'phone' => '(770) 555-3399', 'company' => 'Marietta Mfg', 'city' => 'Marietta', 'state' => 'GA', 'zip' => '30060', 'address' => '500 Powder Springs St'],
            ['name' => 'Nina Ortiz', 'email' => 'nina.ortiz@example.com', 'phone' => '(404) 555-3388', 'company' => null, 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30318', 'address' => '900 Howell Mill Rd'],
            ['name' => 'Sam Okonkwo', 'email' => 'sam@buckheadfin.example', 'phone' => '(404) 555-3377', 'company' => 'Buckhead Finance', 'city' => 'Atlanta', 'state' => 'GA', 'zip' => '30305', 'address' => '3340 Peachtree Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brand film — Peachtree Ops', 'service_type' => 'brand', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 9800],
            ['customer' => 1, 'title' => 'Corporate explainer — Decatur Labs', 'service_type' => 'corporate', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 6400],
            ['customer' => 2, 'title' => 'Event coverage — Marietta Mfg', 'service_type' => 'event', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Doc short — Ortiz', 'service_type' => 'doc', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 7200, 'final_amount' => 7000],
            ['customer' => 4, 'title' => 'Edit retainer — Buckhead Finance', 'service_type' => 'edit', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 2400, 'final_amount' => 2400],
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
                    'notes' => 'Seeded demo job for Reelforge ERP.',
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
            ['title' => 'Storyboard review — Peachtree'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Shoot day — Decatur Labs'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'shoot',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Shot Lists That Survive Call Time',
                'excerpt' => 'Write audio notes too.',
                'cover' => 'https://images.unsplash.com/photo-1574717024653-61fd2cf4d44d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Reelforge locks shot lists and lav placements before trucks leave so crews are not improvising.",
            ],
            [
                'title' => 'Edit Rounds Without Folder Chaos',
                'excerpt' => 'One project card, many cuts.',
                'cover' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rough cuts and notes live on the engagement so stakeholders stop hunting email attachments.",
            ],
            [
                'title' => 'Event Coverage Load-In Windows',
                'excerpt' => 'Publish power and audio early.',
                'cover' => 'https://images.unsplash.com/photo-1536240478700-b869070f9279?auto=format&fit=crop&w=1200&q=80',
                'body' => "Event jobs share load-in times with venues before doors open.",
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
            ['category' => 'issues', 'title' => 'Client adds locations mid-production', 'body' => "1. Log a change order.
2. Re-estimate shoot days.
3. Adjust crew and gear.
4. Confirm before locking the calendar."],
            ['category' => 'issues', 'title' => 'Rough cut feedback scattered across email', 'body' => "Move notes onto the project card, consolidate one revision pass, then schedule the next cut."],
            ['category' => 'guides', 'title' => 'Prep for a brand film shoot', 'body' => "1. Share brand guidelines.
2. Approve storyboard.
3. Confirm talent releases.
4. Lock locations."],
            ['category' => 'guides', 'title' => 'From quote to final delivery', 'body' => "Quote.
Scout.
Shoot.
Rough cut.
Notes.
Final.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a production.
3. Schedule shoot days.
4. Track camera kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: productions, inventory, invoices, scheduling.
Staff: shoot notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Camera kit inventory shows zero', 'body' => "Return kits on completed shoots. Adjust after count. Check open productions holding gear."],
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
