<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfqs', function (Blueprint $table) {
            $table->id();
            $table->string('rfq_number')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // lifecycle: submitted -> under_review -> quoted -> approved/rejected -> expired -> converted
            $table->string('status')->default('submitted');
            // multi-level approval state: pending -> approved / rejected
            $table->string('approval_status')->default('pending');
            $table->text('notes')->nullable();
            $table->decimal('quoted_total', 14, 2)->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamp('quoted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('rfq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedInteger('quantity');
            $table->decimal('target_price', 14, 2)->nullable(); // customer's expected price
            $table->decimal('quoted_price', 14, 2)->nullable(); // admin's offered price
            $table->timestamps();
        });

        // Multi-level approval workflow
        Schema::create('rfq_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_id')->constrained()->cascadeOnDelete();
            $table->foreignId('approver_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedTinyInteger('level')->default(1);
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->text('comment')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfq_approvals');
        Schema::dropIfExists('rfq_items');
        Schema::dropIfExists('rfqs');
    }
};
