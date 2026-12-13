<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureSchema();
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        $tables = ['site_settings', 'categories', 'users', 'products', 'reviews', 'projects', 'project_stages', 'project_materials', 'payments', 'orders', 'order_items', 'quotes', 'site_visits', 'dealer_products', 'dealer_sales', 'expenses', 'transactions', 'contact_messages'];
        foreach ($tables as $t) { if (Schema::hasTable($t)) DB::table($t)->truncate(); }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        $this->seedCategories();
        $this->seedUsers();
        $this->seedProducts();
        $this->seedProject();
        $this->seedFeaturedProjects();
        $this->seedOrders();
        $this->seedQuote();
        $this->seedDealerAssignments();
        $this->seedSiteSettings();
        $this->call(CivilRepresentativeSeeder::class);
        $this->command->info('DatabaseSeeder complete. Password for all users: 123456');
    }

    private function ensureSchema(): void
    {
        $this->createTable('site_settings', function ($t) { $t->id(); $t->string('site_name')->nullable(); $t->string('tagline')->nullable(); $t->string('logo')->nullable(); $t->string('hero_title')->nullable(); $t->text('hero_subtitle')->nullable(); $t->string('hero_image')->nullable(); $t->string('phone')->nullable(); $t->string('email')->nullable(); $t->string('address')->nullable(); $t->string('website')->nullable(); $t->string('facebook')->nullable(); $t->string('youtube')->nullable(); $t->string('whatsapp')->nullable(); $t->string('instagram')->nullable(); $t->string('linkedin')->nullable(); $t->text('footer_text')->nullable(); $t->string('copyright')->nullable(); $t->timestamps(); });
        $this->createTable('categories', function ($t) { $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->text('description')->nullable(); $t->string('icon')->nullable(); $t->timestamps(); });
        $this->createTable('users', function ($t) { $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password'); $t->string('phone')->nullable(); $t->text('address')->nullable(); $t->string('role')->default('customer'); $t->string('avatar')->nullable(); $t->string('status')->default('active'); $t->rememberToken(); $t->timestamps(); });
        $this->createTable('products', function ($t) { $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); $t->decimal('price', 12, 2)->default(0); $t->decimal('discount', 5, 2)->default(0); $t->integer('stock')->default(0); $t->string('sku')->nullable(); $t->string('image')->nullable(); $t->text('description')->nullable(); $t->boolean('is_featured')->default(false); $t->timestamps(); });
        $this->createTable('reviews', function ($t) { $t->id(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $t->string('name')->nullable(); $t->unsignedTinyInteger('rating')->default(5); $t->text('comment'); $t->timestamps(); });
        $this->createTable('projects', function ($t) { $t->id(); $t->string('title'); $t->string('slug')->unique(); $t->string('type')->default('residential'); $t->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete(); $t->foreignId('engineer_id')->nullable()->constrained('users')->nullOnDelete(); $t->string('location')->nullable(); $t->decimal('area_sqft', 12, 2)->default(0); $t->integer('floors')->default(0); $t->integer('bedrooms')->default(0); $t->integer('bathrooms')->default(0); $t->string('duration')->nullable(); $t->decimal('cost', 14, 2)->default(0); $t->text('description')->nullable(); $t->string('image')->nullable(); $t->text('gallery')->nullable(); $t->string('status')->default('planning'); $t->boolean('is_featured')->default(false); $t->timestamps(); });
        $this->createTable('project_stages', function ($t) { $t->id(); $t->foreignId('project_id')->constrained()->cascadeOnDelete(); $t->foreignId('assigned_engineer_id')->nullable()->constrained('users')->nullOnDelete(); $t->string('name'); $t->text('description')->nullable(); $t->integer('order')->default(0); $t->string('status')->default('pending'); $t->unsignedTinyInteger('progress')->default(0); $t->text('notes')->nullable(); $t->date('start_date')->nullable(); $t->date('end_date')->nullable(); $t->timestamps(); });
        $this->createTable('project_materials', function ($t) { $t->id(); $t->foreignId('project_id')->constrained()->cascadeOnDelete(); $t->string('name'); $t->decimal('quantity', 10, 2)->default(0); $t->string('unit')->nullable(); $t->decimal('cost', 12, 2)->default(0); $t->timestamps(); });
        $this->createTable('payments', function ($t) { $t->id(); $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete(); $t->decimal('amount', 14, 2)->default(0); $t->string('method')->default('cash'); $t->string('type')->default('installment'); $t->date('due_date')->nullable(); $t->date('paid_date')->nullable(); $t->string('status')->default('pending'); $t->text('notes')->nullable(); $t->timestamps(); });
        $this->createTable('orders', function ($t) { $t->id(); $t->string('order_number')->unique(); $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); $t->decimal('total', 14, 2)->default(0); $t->string('status')->default('pending'); $t->string('payment_status')->default('pending'); $t->text('shipping_address')->nullable(); $t->string('phone')->nullable(); $t->text('notes')->nullable(); $t->timestamps(); });
        $this->createTable('order_items', function ($t) { $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->string('name'); $t->decimal('price', 12, 2)->default(0); $t->integer('quantity')->default(1); $t->decimal('subtotal', 14, 2)->default(0); $t->timestamps(); });
        $this->createTable('quotes', function ($t) { $t->id(); $t->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete(); $t->string('name')->nullable(); $t->string('email'); $t->string('phone')->nullable(); $t->string('project_type')->nullable(); $t->decimal('area_sqft', 12, 2)->nullable(); $t->integer('floors')->nullable(); $t->decimal('budget', 14, 2)->nullable(); $t->string('location')->nullable(); $t->text('message'); $t->string('status')->default('pending'); $t->decimal('estimated_cost', 14, 2)->nullable(); $t->text('admin_notes')->nullable(); $t->timestamps(); });
        $this->createTable('site_visits', function ($t) { $t->id(); $t->foreignId('project_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('engineer_id')->nullable()->constrained('users')->nullOnDelete(); $t->string('site_address'); $t->date('visit_date'); $t->string('purpose'); $t->text('notes')->nullable(); $t->text('findings')->nullable(); $t->text('checklist')->nullable(); $t->text('photos')->nullable(); $t->string('status')->default('scheduled'); $t->string('completion_status')->nullable(); $t->timestamp('completed_at')->nullable(); $t->timestamps(); });
        $this->createTable('dealer_products', function ($t) { $t->id(); $t->foreignId('dealer_id')->constrained('users')->cascadeOnDelete(); $t->foreignId('product_id')->constrained()->cascadeOnDelete(); $t->decimal('commission_rate', 5, 2)->default(5); $t->timestamps(); });
        $this->createTable('dealer_sales', function ($t) { $t->id(); $t->foreignId('dealer_id')->constrained('users')->cascadeOnDelete(); $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete(); $t->integer('quantity')->default(1); $t->decimal('total', 14, 2)->default(0); $t->decimal('commission', 14, 2)->default(0); $t->string('customer_name')->nullable(); $t->string('customer_phone')->nullable(); $t->text('notes')->nullable(); $t->timestamps(); });
        $this->createTable('expenses', function ($t) { $t->id(); $t->string('title'); $t->decimal('amount', 14, 2)->default(0); $t->string('category')->nullable(); $t->date('expense_date'); $t->text('notes')->nullable(); $t->timestamps(); });
        $this->createTable('transactions', function ($t) { $t->id(); $t->string('reference')->nullable(); $t->string('type')->default('income'); $t->decimal('amount', 14, 2)->default(0); $t->string('method')->default('cash'); $t->text('description')->nullable(); $t->timestamps(); });
        $this->createTable('contact_messages', function ($t) { $t->id(); $t->string('name'); $t->string('email'); $t->string('phone')->nullable(); $t->string('subject'); $t->text('message'); $t->boolean('is_read')->default(false); $t->timestamps(); });
    }

    private function createTable(string $name, \Closure $callback): void { if (!Schema::hasTable($name)) Schema::create($name, $callback); }

    private function seedCategories(): void {
        $cats = [['Cement & Concrete','fa-solid fa-cubes','Portland cement, ready-mix concrete, and aggregates'],['Steel & Rebar','fa-solid fa-industry','TMT steel bars, rods, and structural steel'],['Bricks & Blocks','fa-solid fa-cube','Red bricks, concrete blocks, and AAC blocks'],['Tiles & Marble','fa-solid fa-table-cells','Floor tiles, wall tiles, and marble slabs'],['Paint & Finishing','fa-solid fa-paint-roller','Interior, exterior paints and primers'],['Sanitary & Plumbing','fa-solid fa-faucet','Pipes, fittings, faucets and sanitary ware'],['Electrical','fa-solid fa-bolt','Wires, switches, sockets, and fixtures']];
        foreach ($cats as $c) { DB::table('categories')->insert(['name'=>$c[0],'slug'=>Str::slug($c[0]),'description'=>$c[1],'icon'=>$c[2],'created_at'=>now(),'updated_at'=>now()]); }
    }

    private function seedUsers(): void {
        $users = [['System Administrator','admin@buildhomebd.com','admin','+8801711111111','House 12, Road 5, Dhanmondi, Dhaka'],['Project Manager','manager@buildhomebd.com','manager','+8801722222222','Banani, Dhaka'],['Rahim Uddin','customer@buildhomebd.com','customer','+8801733333333','Mirpur 10, Dhaka'],['Sadia Karim','client@buildhomebd.com','client','+8801744444444','Uttara, Dhaka'],['Eng. Tanvir Ahmed','engineer@buildhomebd.com','engineer','+8801755555555','Mohakhali, Dhaka'],['Dealer Hasan','dealer@buildhomebd.com','dealer','+8801766666666','Chattogram']];
        foreach ($users as $u) { DB::table('users')->insert(['name'=>$u[0],'email'=>$u[1],'password'=>Hash::make('123456'),'phone'=>$u[3],'address'=>$u[4],'role'=>$u[2],'status'=>'active','created_at'=>now(),'updated_at'=>now()]); }
    }

    private function seedProducts(): void {
        $products = [['Holcim Portland Cement 50kg','Cement & Concrete',480,5,1200,'CEM-HLC-50',true],['TMT 500 Grade Steel Rod 12mm','Steel & Rebar',920,0,850,'STL-TMT-12',true],['Red Clay Bricks (per piece)','Bricks & Blocks',14,10,50000,'BRK-RED-001',true],['Porcelain Floor Tile 24x24 Beige','Tiles & Marble',185,15,600,'TIL-POR-24',true],['Berger Weather Coat Exterior Paint 20L','Paint & Finishing',3200,8,90,'PNT-BRG-20',true],['PVC Pipe 4 Schedule 40 (per meter)','Sanitary & Plumbing',220,0,1500,'PLB-PVC-4',false],['Anchor White Wall Putty 5kg','Paint & Finishing',380,0,320,'PNT-ANC-5',false],['BRB Electrical Wire 2.5mm (per meter)','Electrical',45,0,8000,'ELC-BRB-25',false],['Jaquar Concealed Bath Faucet Chrome','Sanitary & Plumbing',4500,12,45,'PLB-JQR-FAU',true]];
        $prodImages = ['https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600', 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=600', 'https://images.unsplash.com/photo-1613665813446-82a78c468a1d?w=600'];
        foreach ($products as $i=>$p) { $cat=DB::table('categories')->where('name',$p[1])->first(); DB::table('products')->insert(['name'=>$p[0],'slug'=>Str::slug($p[0]).'-'.Str::random(4),'category_id'=>$cat?->id,'price'=>$p[2],'discount'=>$p[3],'stock'=>$p[4],'sku'=>$p[5],'image'=>$prodImages[$i % 3],'description'=>$p[0].' — premium quality construction material.','is_featured'=>$p[6],'created_at'=>now(),'updated_at'=>now()]); }
        $prodIds=DB::table('products')->where('is_featured',true)->pluck('id');
        $reviewers=['Imran H.','Nadia R.','Faruk A.','Shamim K.'];
        foreach ($prodIds->take(5) as $pid) { DB::table('reviews')->insert(['product_id'=>$pid,'name'=>$reviewers[array_rand($reviewers)],'rating'=>rand(4,5),'comment'=>'Excellent quality product. Delivered on time and well-packaged.','created_at'=>now()->subDays(rand(1,30)),'updated_at'=>now()->subDays(rand(1,30))]); }
    }

    private function seedProject(): void {
        $client=DB::table('users')->where('role','client')->first(); $engineer=DB::table('users')->where('role','engineer')->first();
        $projectId=DB::table('projects')->insertGetId(['title'=>'Modern 4-Storey Residential Villa','slug'=>'modern-4-storey-villa-'.Str::random(4),'type'=>'residential','client_id'=>$client->id,'engineer_id'=>$engineer->id,'location'=>'Uttara Sector 12, Dhaka','area_sqft'=>4500,'floors'=>4,'bedrooms'=>6,'bathrooms'=>5,'duration'=>'14 months','cost'=>18500000,'description'=>'A premium 4-storey residential villa featuring modern architecture.','image'=>'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800','gallery'=>json_encode(['https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800','https://images.unsplash.com/photo-1581094794329-c8112a89af12?w=600','https://images.unsplash.com/photo-1503387762-592deb58ef4e?w=600','https://images.unsplash.com/photo-1613665813446-82a78c468a1d?w=600']),'status'=>'ongoing','is_featured'=>true,'created_at'=>now()->subMonths(4),'updated_at'=>now()]);
        $stages=[['Site Survey & Layout','completed',100],['Foundation & Excavation','completed',100],['Footings & RCC Columns','completed',100],['Ground Floor Slab','completed',100],['First Floor Construction','completed',100],['Second Floor Construction','ongoing',75],['Third Floor Construction','ongoing',30],['Roofing & Waterproofing','pending',0],['Electrical & Plumbing Rough-in','pending',0],['Finishing & Handover','pending',0]];
        foreach ($stages as $i=>$s) { DB::table('project_stages')->insert(['project_id'=>$projectId,'assigned_engineer_id'=>$engineer->id,'name'=>$s[0],'description'=>$s[0].' — quality controlled.','order'=>$i+1,'status'=>$s[1],'progress'=>$s[2],'start_date'=>now()->subMonths(4)->addDays($i*10)->toDateString(),'end_date'=>now()->subMonths(4)->addDays(($i+1)*10)->toDateString(),'created_at'=>now()->subMonths(4),'updated_at'=>now()]); }
        $payments=[['Advance Payment',3700000,'paid',now()->subMonths(4)],['Foundation Milestone',2775000,'paid',now()->subMonths(3)],['Ground Floor Slab',2775000,'paid',now()->subMonths(2)],['First Floor Completion',2775000,'paid',now()->subMonth()],['Second Floor Completion',3700000,'pending',now()->addDays(15)]];
        foreach ($payments as $p) { DB::table('payments')->insert(['user_id'=>$client->id,'project_id'=>$projectId,'amount'=>$p[1],'method'=>'bank','type'=>'installment','status'=>$p[2],'due_date'=>is_object($p[3])?$p[3]->toDateString():$p[3],'paid_date'=>$p[2]==='paid'?(is_object($p[3])?$p[3]->toDateString():$p[3]):null,'notes'=>$p[0],'created_at'=>now()->subMonths(4),'updated_at'=>now()]); }
        $materials=[['Holcim Cement 50kg',1200,'bags',576000],['TMT Steel Rod 12mm',850,'pieces',782000],['Red Clay Bricks',50000,'pieces',700000],['Sand (Fine)',300,'cft',120000],['Aggregate (Coarse)',250,'cft',137500]];
        foreach ($materials as $m) { DB::table('project_materials')->insert(['project_id'=>$projectId,'name'=>$m[0],'quantity'=>$m[1],'unit'=>$m[2],'cost'=>$m[3],'created_at'=>now()->subMonths(4),'updated_at'=>now()]); }
        DB::table('reviews')->insert(['project_id'=>$projectId,'user_id'=>$client->id,'name'=>$client->name,'rating'=>5,'comment'=>'Excellent work by the BuildHome BD team.','created_at'=>now()->subDays(10),'updated_at'=>now()->subDays(10)]);
    }

    private function seedFeaturedProjects(): void {
        // Featured showcase projects (ported from the Next.js/MERN version of this platform)
        $projects = [
            ['Banani Duplex Villa','residential','completed','Banani, Dhaka',3200,3,5,6,'10 months',18500000,
                'A modern 3-storey duplex villa with rooftop garden and premium finishes.',
                'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800',
                ['https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800','https://images.unsplash.com/photo-1449844908441-8829872d2607?w=800','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800','https://images.unsplash.com/photo-1600573472550-8090b5e0745e?w=800'],
                [['Land Preparation','completed',100],['Foundation','completed',100],['Column & Beam','completed',100],['Slab & Roof','completed',100],['Brick Work','completed',100],['Plaster & Paint','completed',100],['Electrical & Plumbing','completed',100],['Tiles & Finishing','completed',100],['Handover','completed',100]],
                [['Holcim Cement 50kg',1200,'bags',576000],['BSRM 60 Grade Rebar',12,'tons',984000],['First Class Red Brick',85000,'pieces',1190000],['River Sand (Sylhet)',1500,'cft',42000],['Porcelain Tiles',3500,'sq ft',1050000],['Asian Paints',120,'liters',360000]],
                [['Rahim Uddin',5,'Excellent work! The team was professional and kept me updated throughout. As a probashi client, I could track everything remotely. Highly recommended!'],['Fatema Khan',5,'The construction quality is outstanding. The finishing work is precise and the materials used are top quality.'],['Mohammed Ali',4,'Very well managed construction site. Minimal disruption to the neighborhood. The building looks beautiful.']]],
            ['Gulshan Commercial Tower','commercial','ongoing','Gulshan 2, Dhaka',12000,6,0,0,'18 months',42000000,
                'A 6-storey modern commercial building with glass facade and underground parking.',
                'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800',
                ['https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=800','https://images.unsplash.com/photo-1497366216548-37526070297c?w=800','https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=800','https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=800'],
                [['Land Preparation','completed',100],['Foundation (Piling)','completed',100],['Structure (Ground-3rd Floor)','completed',100],['Structure (4th-6th Floor)','ongoing',60],['Glass Facade','pending',0],['MEP Installation','pending',0],['Interior Finishing','pending',0],['Handover','pending',0]],
                [['Holcim Cement 50kg',3500,'bags',1680000],['BSRM 60 Grade Rebar',45,'tons',3690000],['Ready Mix Concrete',1200,'cubic yards',4800000],['Structural Steel',25,'tons',1750000],['Glass Panels',800,'sq m',4000000],['Aluminum Sections',1200,'meters',960000]],
                [['Shafiq Ahmed',5,'The construction is progressing well and on schedule. The project management is excellent with regular updates.'],['Nazrul Islam',4,'Good execution of the design. The structural quality is impressive.']]],
            ['Uttara Family Home','residential','completed','Uttara, Dhaka',2200,2,4,3,'7 months',9500000,
                'A cozy 2-storey family home with modern amenities and garden.',
                'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800',
                ['https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=800','https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800','https://images.unsplash.com/photo-1580587771525-78b9dba3b914?w=800','https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800'],
                [['Land Preparation','completed',100],['Foundation','completed',100],['Structure','completed',100],['Walls & Roof','completed',100],['Plaster & Paint','completed',100],['Electrical & Plumbing','completed',100],['Tiles & Finishing','completed',100],['Handover','completed',100]],
                [['Shah Cement 50kg',600,'bags',276000],['BSRM Rebar 10mm',5,'tons',407500],['First Class Red Brick',45000,'pieces',630000],['River Sand',800,'cft',22400],['Porcelain Tiles',2000,'sq ft',640000],['Asian Paints',60,'liters',180000]],
                [['Karim Sheikh',5,'My dream home became reality! The team was very cooperative and the quality is excellent. Thank you BuildHome BD!'],['Salma Begum',5,'Beautiful home with great attention to detail. The kitchen and bathrooms are exactly as we wanted.'],['Tariq Aziz',4,'Well-built house with good quality materials. The design is modern and practical.']]],
        ];
        foreach ($projects as $data) {
            $pid = DB::table('projects')->insertGetId([
                'title'=>$data[0],'slug'=>Str::slug($data[0]).'-'.Str::random(4),'type'=>$data[1],'client_id'=>null,'engineer_id'=>null,
                'location'=>$data[3],'area_sqft'=>$data[4],'floors'=>$data[5],'bedrooms'=>$data[6],'bathrooms'=>$data[7],
                'duration'=>$data[8],'cost'=>$data[9],'description'=>$data[10],'image'=>$data[11],
                'gallery'=>json_encode($data[12]),'status'=>$data[2],'is_featured'=>true,
                'created_at'=>now()->subMonths(rand(2,10)),'updated_at'=>now(),
            ]);
            foreach ($data[13] as $i=>$s) {
                DB::table('project_stages')->insert(['project_id'=>$pid,'assigned_engineer_id'=>null,'name'=>$s[0],'description'=>$s[0].' — quality controlled.','order'=>$i+1,'status'=>$s[1],'progress'=>$s[2],'created_at'=>now(),'updated_at'=>now()]);
            }
            foreach ($data[14] as $m) {
                DB::table('project_materials')->insert(['project_id'=>$pid,'name'=>$m[0],'quantity'=>$m[1],'unit'=>$m[2],'cost'=>$m[3],'created_at'=>now(),'updated_at'=>now()]);
            }
            foreach ($data[15] as $r) {
                DB::table('reviews')->insert(['project_id'=>$pid,'user_id'=>null,'name'=>$r[0],'rating'=>$r[1],'comment'=>$r[2],'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }

    private function seedOrders(): void {
        $customer=DB::table('users')->where('role','customer')->first(); $client=DB::table('users')->where('role','client')->first(); $products=DB::table('products')->limit(4)->get();
        $order1Id=DB::table('orders')->insertGetId(['order_number'=>'ORD-'.strtoupper(Str::random(8)),'user_id'=>$customer->id,'total'=>($products[0]->price*10)+($products[2]->price*500),'status'=>'completed','payment_status'=>'paid','shipping_address'=>$customer->address,'phone'=>$customer->phone,'created_at'=>now()->subDays(12),'updated_at'=>now()->subDays(10)]);
        DB::table('order_items')->insert([['order_id'=>$order1Id,'product_id'=>$products[0]->id,'name'=>$products[0]->name,'price'=>$products[0]->price,'quantity'=>10,'subtotal'=>$products[0]->price*10,'created_at'=>now()->subDays(12),'updated_at'=>now()->subDays(12)],['order_id'=>$order1Id,'product_id'=>$products[2]->id,'name'=>$products[2]->name,'price'=>$products[2]->price,'quantity'=>500,'subtotal'=>$products[2]->price*500,'created_at'=>now()->subDays(12),'updated_at'=>now()->subDays(12)]]);
        $order2Id=DB::table('orders')->insertGetId(['order_number'=>'ORD-'.strtoupper(Str::random(8)),'user_id'=>$client->id,'total'=>($products[3]->price*5),'status'=>'processing','payment_status'=>'pending','shipping_address'=>$client->address,'phone'=>$client->phone,'created_at'=>now()->subDays(3),'updated_at'=>now()]);
        DB::table('order_items')->insert([['order_id'=>$order2Id,'product_id'=>$products[3]->id,'name'=>$products[3]->name,'price'=>$products[3]->price,'quantity'=>5,'subtotal'=>$products[3]->price*5,'created_at'=>now()->subDays(3),'updated_at'=>now()->subDays(3)]]);
    }

    private function seedQuote(): void {
        DB::table('quotes')->insert(['name'=>'Mohammed Arif','email'=>'arif@example.com','phone'=>'+8801790000000','project_type'=>'residential','area_sqft'=>3200,'floors'=>3,'budget'=>12000000,'location'=>'Bashundhara R/A, Dhaka','message'=>'I want to build a 3-storey residential building.','status'=>'pending','created_at'=>now()->subDays(1),'updated_at'=>now()->subDays(1)]);
    }

    private function seedDealerAssignments(): void {
        $dealer=DB::table('users')->where('role','dealer')->first(); $products=DB::table('products')->limit(3)->get();
        foreach ($products as $product) { DB::table('dealer_products')->insert(['dealer_id'=>$dealer->id,'product_id'=>$product->id,'commission_rate'=>rand(5,12),'created_at'=>now(),'updated_at'=>now()]); }
        DB::table('dealer_sales')->insert(['dealer_id'=>$dealer->id,'product_id'=>$products[0]->id,'quantity'=>50,'total'=>$products[0]->price*50,'commission'=>($products[0]->price*50*8)/100,'customer_name'=>'Local Contractor','customer_phone'=>'+8801712345678','notes'=>'Bulk purchase.','created_at'=>now()->subDays(5),'updated_at'=>now()->subDays(5)]);
    }

    private function seedSiteSettings(): void {
        DB::table('site_settings')->insert(['site_name'=>'BuildHome BD','tagline'=>'Your Trusted Construction Partner','logo'=>asset('logo.svg'),'hero_title'=>'Build Your Dream Home with BuildHome BD','hero_subtitle'=>'Premium construction materials, expert engineering, and end-to-end project management across Bangladesh.','hero_image'=>'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80','phone'=>'+880 1700-000000','email'=>'info@buildhomebd.com','address'=>'House 12, Road 5, Dhanmondi, Dhaka 1209, Bangladesh','website'=>'https://buildhomebd.com','facebook'=>'https://facebook.com/buildhomebd','youtube'=>'https://youtube.com/@buildhomebd','whatsapp'=>'+8801700000000','instagram'=>'https://instagram.com/buildhomebd','linkedin'=>'https://linkedin.com/company/buildhomebd','footer_text'=>'BuildHome BD is a leading real estate and construction platform in Bangladesh.','copyright'=>'© '.date('Y').' BuildHome BD. All rights reserved.','created_at'=>now(),'updated_at'=>now()]);
    }
}
