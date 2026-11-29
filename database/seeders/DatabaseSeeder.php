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
                'phone' => '(413) 555-0171',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@sporehavenfarms.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(413) 555-0171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'grow@sporehavenfarms.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(413) 555-0171',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sporehaven Farms',
            'company_phone' => '(413) 555-0171',
            'company_email' => 'hello@sporehavenfarms.example',
            'whatsapp' => '14135550171',
            'service_area' => 'Northampton, Amherst, Holyoke, Springfield & Pioneer Valley',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Oyster Case (5 lb)', 'sku' => 'MU-OYST-5', 'category' => 'produce', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 40],
            ['name' => 'Lion\'s Mane Case (3 lb)', 'sku' => 'MU-LM-3', 'category' => 'produce', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 25],
            ['name' => 'Shiitake Case (5 lb)', 'sku' => 'MU-SHI-5', 'category' => 'produce', 'unit_cost' => 20, 'unit_price' => 48, 'stock_qty' => 30],
            ['name' => 'Market Pound Mix', 'sku' => 'MU-MKT', 'category' => 'produce', 'unit_cost' => 6, 'unit_price' => 14, 'stock_qty' => 80],
            ['name' => 'Inoculation Day Labor', 'sku' => 'SVC-INOC', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Fruiting Block Kit', 'sku' => 'EQ-BLOCK', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 100],
            ['name' => 'Spawn Bag Pack', 'sku' => 'SUP-SPAWN', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 30, 'stock_qty' => 60],
            ['name' => 'Farm Tour Seat', 'sku' => 'SVC-TOUR', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Marcus Hale', 'email' => 'marcus@example.com', 'phone' => '(413) 555-3301', 'company' => null, 'city' => 'Northampton', 'state' => 'MA', 'zip' => '01060', 'address' => '20 Main St'],
            ['name' => 'Lena Ortiz', 'email' => 'lena@valleytable.com', 'phone' => '(413) 555-3310', 'company' => 'Valley Table', 'city' => 'Amherst', 'state' => 'MA', 'zip' => '01002', 'address' => '48 N Pleasant St'],
            ['name' => 'Jonah Pike', 'email' => 'ops@holyokemarket.org', 'phone' => '(413) 555-3399', 'company' => 'Holyoke Market', 'city' => 'Holyoke', 'state' => 'MA', 'zip' => '01040', 'address' => '310 Maple St'],
            ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'phone' => '(413) 555-3188', 'company' => null, 'city' => 'Springfield', 'state' => 'MA', 'zip' => '01103', 'address' => '1400 Main St'],
            ['name' => 'Eli Navarro', 'email' => 'eli@pioneerplates.org', 'phone' => '(413) 555-3177', 'company' => 'Pioneer Plates', 'city' => 'Easthampton', 'state' => 'MA', 'zip' => '01027', 'address' => '90 Union St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Oyster cycle — Valley Table weekly', 'service_type' => 'oyster', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 2100],
            ['customer' => 1, 'title' => 'Lion\'s mane — specialty flush', 'service_type' => 'lions_mane', 'status' => 'in_progress', 'sq_ft' => 30, 'quoted_amount' => 1860],
            ['customer' => 2, 'title' => 'Wholesale cases — Holyoke Market', 'service_type' => 'wholesale', 'status' => 'quoted', 'sq_ft' => 20, 'quoted_amount' => 960],
            ['customer' => 3, 'title' => 'Shiitake weekend market lot', 'service_type' => 'shiitake', 'status' => 'completed', 'sq_ft' => 25, 'quoted_amount' => 1200, 'final_amount' => 1180],
            ['customer' => 4, 'title' => 'Farm tour — culinary students', 'service_type' => 'tour', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 420, 'final_amount' => 410],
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
                    'notes' => 'Seeded demo job for Sporehaven ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
            ['title' => 'Wholesale pickup — Valley Table'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Inoculation day — oyster blocks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'inoculation',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Reading Flush Timing for Chefs',
                'excerpt' => 'A beautiful flush on the wrong day is waste.',
                'cover' => 'https://images.unsplash.com/photo-1615485925612-833e2f6f18d2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Sporehaven schedules fruiting against standing orders so lion's mane lands when the menu needs it.",
            ],
            [
                'title' => 'Grade Notes Buyers Actually Use',
                'excerpt' => 'Size and moisture matter more than romance photos.',
                'cover' => 'https://images.unsplash.com/photo-1606923829579-0cb981a83e2e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach grade notes to cases so line cooks know what they are receiving.",
            ],
            [
                'title' => 'Keeping Market and Wholesale Honest',
                'excerpt' => 'One inventory prevents double-selling a flush.',
                'cover' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP holds separate market pounds from restaurant cases until the stand closes.",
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
            ['category' => 'issues', 'title' => 'Wholesale case short on oyster', 'body' => "1. Check open market holds.
2. Offer lion's mane substitute if approved.
3. Reschedule next flush.
4. Adjust inventory after count."],
            ['category' => 'issues', 'title' => 'Contamination in fruiting room', 'body' => "Isolate affected blocks, log room ID on the job, sanitize tools, and delay tours until clear."],
            ['category' => 'guides', 'title' => 'Chef receiving checklist', 'body' => "1. Verify species and weight.
2. Match lot codes to invoice.
3. Store cool and dry.
4. Report quality same day."],
            ['category' => 'guides', 'title' => 'From inoculation to wholesale pickup', 'body' => "Inoculate.
Incubate.
Fruit.
Grade.
Pack.
Pickup."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add buyers.
2. Create a grow-cycle job.
3. Schedule inoculations and pickups.
4. Track blocks and spawn.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, inventory, invoices, scheduling.
Staff: packing and pickup records."],
            ['category' => 'troubleshoot', 'title' => 'Block stock zero but rooms are full', 'body' => "Return unused blocks from open jobs. Adjust after physical count. Check market holds."],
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
