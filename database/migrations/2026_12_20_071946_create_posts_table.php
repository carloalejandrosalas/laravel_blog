<?php

use App\Models\Post;
use App\Models\User;
use App\PostStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'user_id')->constrained()->onDelete('cascade');
            $table->string('image_url', 255);
            $table->string('title', 255);
            $table->text('content');
            $table->string('slug', 255)->unique();
            $table->json('tags')->default('[]');
            $table->enum('status', [PostStatusEnum::DRAFT, PostStatusEnum::PUBLISHED, PostStatusEnum::ARCHIVED]);
            $table->string('sample_description', 255);
            $table->boolean('editors_pick')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->uuid('visitor_key')->unique();
            $table->dateTime('expires_at');
            $table->timestamps();
        });

        Schema::create('saved_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'user_id')->constrained()->onDelete('cascade');
            $table->foreignIdFor(Post::class, 'post_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['post_id', 'user_id']);
        });

        Schema::create('visitors_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class, 'user_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('visitor_key')->nullable();
            $table->foreignIdFor(Post::class, 'post_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['post_id', 'user_id']);
            $table->unique(['post_id', 'visitor_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_posts');
        Schema::dropIfExists('visitors_posts');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('visitors');
        Schema::dropIfExists('posts');
    }
};
