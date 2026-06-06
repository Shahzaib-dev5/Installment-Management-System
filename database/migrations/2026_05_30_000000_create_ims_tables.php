<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('module')->index();
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('phone')->nullable()->after('email');
            $table->string('cnic', 20)->nullable()->index()->after('phone');
            $table->text('address')->nullable()->after('cnic');
            $table->string('status')->default('active')->index()->after('address');
            $table->text('two_factor_secret')->nullable()->after('remember_token');
            $table->timestamp('last_login_at')->nullable()->after('two_factor_secret');
            $table->string('last_login_ip')->nullable()->after('last_login_at');
            $table->softDeletes();
        });

        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('IMS Finance');
            $table->string('logo_path')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->text('invoice_footer')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->json('integrations')->nullable();
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->index();
            $table->string('name');
            $table->string('brand')->nullable()->index();
            $table->string('model')->nullable();
            $table->string('imei_number')->nullable()->unique();
            $table->string('engine_number')->nullable()->unique();
            $table->string('chassis_number')->nullable()->unique();
            $table->string('registration_number')->nullable()->unique();
            $table->string('color')->nullable();
            $table->unsignedInteger('cc')->nullable();
            $table->decimal('purchase_price', 14, 2)->default(0);
            $table->decimal('sale_price', 14, 2)->default(0);
            $table->unsignedInteger('stock_quantity')->default(1);
            $table->unsignedInteger('low_stock_threshold')->default(1);
            $table->string('status')->default('available')->index();
            $table->string('warranty')->nullable();
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->json('additional_details')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['type', 'status']);
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('caption')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('cnic', 20)->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('mobile_number', 30);
            $table->string('alternate_number', 30)->nullable();
            $table->string('email')->nullable();
            $table->text('complete_address');
            $table->string('city')->index();
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 14, 2)->nullable();
            $table->string('employer_name')->nullable();
            $table->string('status')->default('active')->index();
            $table->json('documents')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('guarantors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('cnic', 20)->index();
            $table->string('phone_number', 30);
            $table->text('address');
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 14, 2)->nullable();
            $table->json('documents')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('salesmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('cnic', 20)->unique();
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('recovery_officers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('cnic', 20)->unique();
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->json('assigned_areas')->nullable();
            $table->string('status')->default('active')->index();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('salesman_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recovery_officer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('agreement_number')->unique();
            $table->string('contract_number')->unique();
            $table->date('sale_date')->index();
            $table->decimal('product_price', 14, 2);
            $table->decimal('down_payment', 14, 2)->default(0);
            $table->decimal('remaining_balance', 14, 2);
            $table->string('installment_type')->index();
            $table->decimal('installment_amount', 14, 2);
            $table->unsignedInteger('number_of_installments');
            $table->date('first_due_date');
            $table->unsignedTinyInteger('due_day')->nullable();
            $table->boolean('fine_enabled')->default(false);
            $table->string('fine_type')->nullable();
            $table->decimal('fine_value', 10, 2)->default(0);
            $table->unsignedInteger('grace_period_days')->default(0);
            $table->string('status')->default('active')->index();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 14, 2);
            $table->decimal('total_price', 14, 2);
            $table->timestamps();
        });

        Schema::create('installment_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->decimal('total_amount', 14, 2);
            $table->decimal('down_payment', 14, 2)->default(0);
            $table->decimal('financed_amount', 14, 2);
            $table->decimal('installment_amount', 14, 2);
            $table->unsignedInteger('number_of_installments');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->json('fine_settings')->nullable();
            $table->timestamps();
        });

        Schema::create('installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('installment_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('sequence_number');
            $table->date('due_date')->index();
            $table->decimal('amount', 14, 2);
            $table->decimal('fine', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('fine_paid', 14, 2)->default(0);
            $table->date('paid_at')->nullable();
            $table->string('status')->default('unpaid')->index();
            $table->timestamps();
            $table->unique(['sale_id', 'sequence_number']);
        });

        Schema::create('recoveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained();
            $table->foreignId('installment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('recovery_officer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('receipt_number')->unique();
            $table->decimal('amount_received', 14, 2);
            $table->decimal('fine_collected', 14, 2)->default(0);
            $table->date('recovery_date')->index();
            $table->string('payment_method')->default('cash');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->string('invoice_number')->unique();
            $table->date('invoice_date');
            $table->decimal('total_amount', 14, 2);
            $table->string('pdf_path')->nullable();
            $table->string('qr_payload')->nullable();
            $table->string('barcode_value')->nullable();
            $table->string('status')->default('issued')->index();
            $table->timestamps();
        });

        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('installment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel')->index();
            $table->string('type')->index();
            $table->text('message');
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->timestamp('sent_at')->nullable();
            $table->string('status')->default('pending')->index();
            $table->json('response')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('type')->default('info')->index();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action')->index();
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->boolean('successful')->default(true);
            $table->timestamp('logged_in_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_histories');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('recoveries');
        Schema::dropIfExists('installments');
        Schema::dropIfExists('installment_plans');
        Schema::dropIfExists('sale_items');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('recovery_officers');
        Schema::dropIfExists('salesmen');
        Schema::dropIfExists('guarantors');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('company_settings');
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn([
                'phone',
                'cnic',
                'address',
                'status',
                'two_factor_secret',
                'last_login_at',
                'last_login_ip',
            ]);
        });
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
