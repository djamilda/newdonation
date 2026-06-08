<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (! Schema::hasColumn('campaigns', 'title')) {
                $table->string('title')->after('id');
            }

            if (! Schema::hasColumn('campaigns', 'description')) {
                $table->text('description')->nullable()->after('title');
            }

            if (! Schema::hasColumn('campaigns', 'target_amount')) {
                $table->decimal('target_amount', 15, 2)->default(0)->after('description');
            }

            if (! Schema::hasColumn('campaigns', 'deadline')) {
                $table->date('deadline')->nullable()->after('target_amount');
            }

            if (! Schema::hasColumn('campaigns', 'status')) {
                $table->string('status')->default('active')->after('deadline');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'name')) {
                $table->string('name')->after('id');
            }

            if (! Schema::hasColumn('categories', 'slug')) {
                $table->string('slug')->unique()->after('name');
            }
        });

        Schema::table('campaign_accounts', function (Blueprint $table) {
            if (! Schema::hasColumn('campaign_accounts', 'campaign_id')) {
                $table->foreignId('campaign_id')->after('id')->constrained()->onDelete('cascade');
            }

            if (! Schema::hasColumn('campaign_accounts', 'bank_name')) {
                $table->string('bank_name')->after('campaign_id');
            }

            if (! Schema::hasColumn('campaign_accounts', 'account_number')) {
                $table->string('account_number')->after('bank_name');
            }

            if (! Schema::hasColumn('campaign_accounts', 'account_holder')) {
                $table->string('account_holder')->after('account_number');
            }
        });

        Schema::table('donations', function (Blueprint $table) {
            if (! Schema::hasColumn('donations', 'campaign_id')) {
                $table->foreignId('campaign_id')->after('id')->constrained()->onDelete('cascade');
            }

            if (! Schema::hasColumn('donations', 'donor_name')) {
                $table->string('donor_name')->after('campaign_id');
            }

            if (! Schema::hasColumn('donations', 'donor_email')) {
                $table->string('donor_email')->after('donor_name');
            }

            if (! Schema::hasColumn('donations', 'amount')) {
                $table->decimal('amount', 15, 2)->after('donor_email');
            }

            if (! Schema::hasColumn('donations', 'message')) {
                $table->text('message')->nullable()->after('amount');
            }

            if (! Schema::hasColumn('donations', 'status')) {
                $table->string('status')->default('pending')->after('message');
            }
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            foreach (['status', 'message', 'amount', 'donor_email', 'donor_name', 'campaign_id'] as $column) {
                if (Schema::hasColumn('donations', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('campaign_accounts', function (Blueprint $table) {
            foreach (['account_holder', 'account_number', 'bank_name', 'campaign_id'] as $column) {
                if (Schema::hasColumn('campaign_accounts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            foreach (['slug', 'name'] as $column) {
                if (Schema::hasColumn('categories', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('campaigns', function (Blueprint $table) {
            foreach (['status', 'deadline', 'target_amount', 'description', 'title'] as $column) {
                if (Schema::hasColumn('campaigns', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
