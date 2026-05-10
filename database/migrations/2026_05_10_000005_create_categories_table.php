<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Create categories table ──────────────────────────────
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('icon', 20)->nullable();      // emoji icon
            $table->text('description')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // ── 2. Seed default categories ──────────────────────────────
        $now = now();
        DB::table('categories')->insert([
            ['name' => 'Electrical', 'slug' => 'electrical', 'icon' => '⚡', 'description' => 'Electrical installations and repairs',       'active' => true, 'sort_order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Plumbing',   'slug' => 'plumbing',   'icon' => '🔧', 'description' => 'Plumbing and water systems',                'active' => true, 'sort_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cleaning',   'slug' => 'cleaning',   'icon' => '🧹', 'description' => 'Home and office cleaning services',         'active' => true, 'sort_order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Carpentry',  'slug' => 'carpentry',  'icon' => '🪚', 'description' => 'Woodwork and carpentry solutions',          'active' => true, 'sort_order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Security',   'slug' => 'security',   'icon' => '📷', 'description' => 'Home security and surveillance systems',    'active' => true, 'sort_order' => 5, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tools',      'slug' => 'tools',      'icon' => '🛠',  'description' => 'Professional tools and equipment',         'active' => true, 'sort_order' => 6, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // ── 3. Add category_id FK to products ───────────────────────
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('category')->constrained('categories')->nullOnDelete();
        });

        // ── 4. Populate category_id from existing category slugs ────
        foreach (DB::table('categories')->get() as $cat) {
            DB::table('products')->where('category', $cat->slug)->update(['category_id' => $cat->id]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');
        });
        Schema::dropIfExists('categories');
    }
};
