<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// These tables already exist in the production database (created by the old PHP admin),
// so every table is guarded: a fresh database gets them, an existing one is left untouched.
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->string('key', 60)->primary();
                $table->text('value');
            });
        }

        if (! Schema::hasTable('testimonials')) {
            Schema::create('testimonials', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name', 120);
                $table->string('role', 160)->default('');
                $table->text('text');
                $table->string('avatar')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamp('created_at')->useCurrent();
            });
        }

        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->increments('id');
                $table->string('slug', 140)->unique();
                $table->string('title', 200);
                $table->string('description', 300)->default('');
                $table->string('tags', 200)->default('');
                $table->string('cover_image')->nullable();
                $table->mediumText('body_md');
                $table->mediumText('body_html');
                $table->unsignedSmallInteger('read_minutes')->default(1);
                $table->string('status', 20)->default('draft');
                $table->dateTime('published_at')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent();
                $table->index(['status', 'published_at']);
            });
        }

        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name', 150);
                $table->string('email', 190);
                $table->string('phone', 40)->default('');
                $table->string('project_type', 80)->default('');
                $table->string('budget', 80)->default('');
                $table->text('message');
                $table->string('source_page')->default('');
                $table->string('ip', 45)->default('');
                $table->string('status', 20)->default('new');
                $table->string('source', 20)->default('website');
                $table->string('external_id', 191)->nullable()->unique();
                $table->text('notes')->nullable();
                $table->unsignedInteger('updated_by')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent();
                $table->index(['ip', 'created_at']);
            });
        }

        if (! Schema::hasTable('clicks')) {
            Schema::create('clicks', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kind', 20);
                $table->string('page')->default('');
                $table->string('ip', 45)->default('');
                $table->timestamp('created_at')->useCurrent();
                $table->index(['kind', 'created_at']);
                $table->index(['ip', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        // Deliberately empty: these tables hold production content and may predate this migration.
    }
};
