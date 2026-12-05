<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('castings', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (! Schema::hasColumn('castings', 'slug')) {
                $table->string('slug')->unique()->after('id')->nullable();
            }
            if (! Schema::hasColumn('castings', 'alias')) {
                $table->json('alias')->nullable()->after('name');
            }
            if (! Schema::hasColumn('castings', 'demand')) {
                $table->unsignedTinyInteger('demand')->default(50)->after('base_value');
            }
            if (! Schema::hasColumn('castings', 'cached_trend_7d')) {
                $table->decimal('cached_trend_7d', 8, 2)->default(0);
            }
            if (! Schema::hasColumn('castings', 'cached_trend_90d')) {
                $table->decimal('cached_trend_90d', 8, 2)->default(0);
            }
            if (! Schema::hasColumn('castings', 'cached_volatility')) {
                $table->unsignedTinyInteger('cached_volatility')->default(1);
            }
            if (! Schema::hasColumn('castings', 'cached_sparkline')) {
                $table->text('cached_sparkline')->nullable();
            }
            if (! Schema::hasColumn('castings', 'value_updated_at')) {
                $table->timestamp('value_updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('castings', function (Blueprint $table) {
            $table->dropColumn(['alias', 'demand', 'cached_trend_7d', 'cached_trend_90d', 'cached_volatility', 'cached_sparkline', 'value_updated_at']);
        });
    }
};
