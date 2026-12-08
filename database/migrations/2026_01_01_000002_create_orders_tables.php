<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('order_no')->unique();
            $t->string('payment_ref')->nullable()->index();
            $t->string('method')->default('pickup');          // pickup | delivery
            $t->text('address')->nullable();
            $t->unsignedInteger('subtotal');
            $t->unsignedInteger('delivery_fee')->default(0);
            $t->unsignedInteger('total');
            $t->string('status')->default('pending');         // pending|processing|ready|done|cancelled
            $t->string('snap_token')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->cascadeOnDelete(); // null = masih di keranjang
            $t->string('original_name');
            $t->string('path');
            $t->unsignedInteger('pages')->default(1);
            $t->string('size')->default('A4');
            $t->boolean('color')->default(false);
            $t->unsignedTinyInteger('sides')->default(1);
            $t->unsignedInteger('copies')->default(1);
            $t->string('bind')->default('none');
            $t->boolean('lam')->default(false);
            $t->unsignedInteger('price')->default(0);
            $t->boolean('configured')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('order_items'); Schema::dropIfExists('orders'); }
};
