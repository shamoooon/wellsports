<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 160)->unique();
            $table->string('company', 160)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_inquiry_at')->nullable();
            $table->timestamps();
        });

        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('type', 20)->default('sample')->after('id')->index();
            $table->string('status', 20)->default('new')->after('type')->index();
            $table->foreignId('customer_id')->nullable()->after('status')->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->after('customer_id')->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->after('product_id')->constrained('users')->nullOnDelete();
            $table->string('phone', 40)->nullable()->after('email');
            $table->string('sport', 80)->nullable()->change();
            $table->text('admin_notes')->nullable();
            $table->timestamp('read_at')->nullable();
        });

        Schema::create('enquiry_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 30);
            $table->text('body')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        // Backfill customers and history from enquiries that already exist.
        $now = now();
        foreach (DB::table('enquiries')->orderBy('id')->get() as $enquiry) {
            $email = strtolower(trim($enquiry->email));
            $customer = DB::table('customers')->where('email', $email)->first();
            if (! $customer) {
                $customerId = DB::table('customers')->insertGetId([
                    'name' => $enquiry->name,
                    'email' => $email,
                    'company' => $enquiry->club,
                    'last_inquiry_at' => $enquiry->created_at,
                    'created_at' => $enquiry->created_at ?? $now,
                    'updated_at' => $now,
                ]);
            } else {
                $customerId = $customer->id;
                DB::table('customers')->where('id', $customerId)->update(['last_inquiry_at' => $enquiry->created_at]);
            }
            DB::table('enquiries')->where('id', $enquiry->id)->update(['customer_id' => $customerId]);
            DB::table('enquiry_activities')->insert([
                'enquiry_id' => $enquiry->id,
                'type' => 'created',
                'body' => 'Enquiry submitted from the website.',
                'created_at' => $enquiry->created_at ?? $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry_activities');
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('customer_id');
            $table->dropConstrainedForeignId('product_id');
            $table->dropConstrainedForeignId('assigned_to');
            $table->dropColumn(['type', 'status', 'phone', 'admin_notes', 'read_at']);
        });
        Schema::dropIfExists('customers');
    }
};
