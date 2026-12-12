
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Navigation Menus
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_menus', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->string('route_name', 150)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('parent_id')->nullable();
            $table->unsignedBigInteger('parent_menu_id')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->timestamps();

            $table->foreign('parent_menu_id')
                ->references('id')
                ->on('cms_menus')
                ->nullOnDelete();

            $table->index(['is_active', 'is_visible', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 2. Dynamic Page Headers
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_page_headers', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 50)->unique();
            $table->string('breadcrumb', 150)->nullable();
            $table->string('title', 200)->nullable();
            $table->text('subtitle')->nullable();
            $table->string('background_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Footer Settings
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_footer_settings', function (Blueprint $table) {
            $table->id();
            $table->string('association_name', 200)->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('address', 500)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('copyright_text', 500)->nullable();
            $table->string('map_embed_url', 1000)->nullable();
            $table->boolean('show_social_links')->default(true);
            $table->boolean('show_quick_links')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 4. Footer Social Links
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform', 50);
            $table->string('label', 100)->nullable();
            $table->string('url', 500);
            $table->string('icon', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 5. Footer Quick Links
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_quick_links', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->string('route_name', 150)->nullable();
            $table->string('url', 500)->nullable();
            $table->boolean('open_in_new_tab')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 6. Emergency Contacts
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('contact_number', 50);
            $table->string('alternative_number', 50)->nullable();
            $table->string('description', 500)->nullable();
            $table->string('icon', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 7. Homepage Hero Slides
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title', 250);
            $table->text('subtitle')->nullable();

            $table->string('background_image')->nullable();
            $table->string('background_style', 100)->nullable();
            $table->string('background_color', 50)->nullable();

            $table->string('primary_button_text', 100)->nullable();
            $table->string('primary_button_url', 500)->nullable();
            $table->boolean('primary_button_new_tab')->default(false);

            $table->string('secondary_button_text', 100)->nullable();
            $table->string('secondary_button_url', 500)->nullable();
            $table->boolean('secondary_button_new_tab')->default(false);

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 8. About / Association History
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_about_contents', function (Blueprint $table) {
            $table->id();

            $table->string('section_key', 100)->unique();

            $table->string('title', 250)->nullable();
            $table->string('subtitle', 500)->nullable();

            $table->longText('content')->nullable();
            $table->longText('short_description')->nullable();

            $table->string('image')->nullable();
            $table->string('cover_image')->nullable();

            $table->longText('mission')->nullable();
            $table->longText('vision')->nullable();

            $table->unsignedInteger('excerpt_length')->default(250);

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | 9. Association Core Values
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_core_values', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 10. Homepage Statistics
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_statistics', function (Blueprint $table) {
            $table->id();
            $table->string('label', 150);
            $table->string('value', 100);
            $table->string('suffix', 30)->nullable();
            $table->string('icon', 100)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 11. Leadership Messages
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_leadership_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('position', ['president','general_secretary',
            ]);

            $table->string('person_name', 200);
            $table->string('designation', 150)->nullable();
            $table->string('photo')->nullable();

            $table->string('title', 250)->nullable();
            $table->longText('message');

            $table->date('effective_from')->nullable();
            $table->date('effective_until')->nullable();

            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['position', 'is_active']);
            $table->index(['position', 'effective_from']);
        });

        /*
        |--------------------------------------------------------------------------
        | 12. Committee Terms
        |--------------------------------------------------------------------------
        */

        Schema::create('committee_terms', function (Blueprint $table) {
            $table->id();

            $table->unsignedSmallInteger('start_year');
            $table->unsignedSmallInteger('end_year');

            $table->string('term_label', 20)->unique();

            $table->text('description')->nullable();

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->boolean('is_current')->default(false);
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['is_current', 'is_active']);
            $table->index(['start_year', 'end_year']);
        });

        /*
        |--------------------------------------------------------------------------
        | 13. Dynamic Committee Designations
        |--------------------------------------------------------------------------
        */

        Schema::create('committee_designations', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->string('slug', 180)->unique();

            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_president')->default(false);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
            $table->index('is_president');
        });

        /*
        |--------------------------------------------------------------------------
        | 14. Committee Members
        |--------------------------------------------------------------------------
        |
        | Each row represents one member's designation within a term.
        | A member can have multiple designations if required.
        |
        */

        Schema::create('committee_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('committee_term_id')
                ->constrained('committee_terms')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('designation_id')
                ->constrained('committee_designations')
                ->restrictOnDelete();

            $table->unsignedInteger('sort_order')->default(0);

            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['committee_term_id', 'user_id', 'designation_id'],
                'committee_member_assignment_unique'
            );

            $table->index(
                ['committee_term_id', 'sort_order'],
                'committee_member_display_order_index'
            );

            $table->index('user_id');
            $table->index('designation_id');
        });

        /*
        |--------------------------------------------------------------------------
        | 15. Notices
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_notices', function (Blueprint $table) {
            $table->id();

            $table->string('title', 250);
            $table->string('slug', 280)->unique();

            $table->longText('content')->nullable();

            $table->string('featured_image')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();

            $table->date('published_at')->nullable();
            $table->date('expires_at')->nullable();

            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['is_active', 'published_at']);
            $table->index(['is_pinned', 'published_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | 16. Event Categories
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_event_categories', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->string('slug', 180)->unique();

            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 17. Events
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('cms_event_categories')
                ->nullOnDelete();

            $table->string('title', 250);
            $table->string('slug', 280)->unique();

            $table->longText('description')->nullable();

            $table->string('featured_image')->nullable();

            $table->string('venue', 250)->nullable();

            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();

            $table->boolean('registration_enabled')->default(false);
            $table->decimal('registration_fee', 10, 2)->default(0);

            $table->unsignedInteger('registration_limit')->nullable();
            $table->dateTime('registration_deadline')->nullable();

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['is_active', 'starts_at']);
            $table->index(['category_id', 'starts_at']);
        });

        /*
        |--------------------------------------------------------------------------
        | 18. Event Registrations
        |--------------------------------------------------------------------------
        */

    Schema::create('cms_event_registrations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('event_id')->constrained('cms_events')->cascadeOnDelete();
        $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        $table->string('registration_no', 30)->unique();
        $table->string('token', 64)->nullable()->unique();
        $table->decimal('fee_amount', 10, 2)->default(0);
        $table->string('status', 30)->default('pending');
        $table->text('remarks')->nullable();
        $table->text('rejection_reason')->nullable();
        $table->dateTime('registered_at')->nullable();
        $table->timestamp('confirmed_at')->nullable();
        $table->timestamps();

        $table->unique(['event_id', 'user_id'],'event_registrations_event_user_unique');

        // Performance indexes
        $table->index(['event_id', 'status']);
        $table->index('registration_no');
    });

        /*
        |--------------------------------------------------------------------------
        | 19. Gallery Categories
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_gallery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['is_active', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 20. Gallery Items
        |--------------------------------------------------------------------------
        |
        | One gallery item represents an album/event.
        | Multiple photographs belong to each item.
        |
        */

        Schema::create('cms_gallery_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('cms_gallery_categories')
                ->nullOnDelete();

            $table->string('title', 250);
            $table->string('slug', 280)->unique();

            $table->text('description')->nullable();

            $table->date('event_date')->nullable();

            $table->string('cover_image')->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
            $table->index(['category_id', 'event_date']);
        });

        /*
        |--------------------------------------------------------------------------
        | 21. Gallery Photos
        |--------------------------------------------------------------------------
        */

        Schema::create('cms_gallery_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gallery_item_id')
                ->constrained('cms_gallery_items')
                ->cascadeOnDelete();

            $table->string('image_path', 500);

            $table->string('alt_text', 250)->nullable();
            $table->string('caption', 500)->nullable();

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['gallery_item_id', 'sort_order']);
        });

        /*
        |--------------------------------------------------------------------------
        | 22. Articles
        |--------------------------------------------------------------------------
        |
        | Workflow:
        | draft -> pending_review -> published
        | draft -> pending_review -> rejected
        |
        */

        Schema::create('cms_articles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('author_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title', 250);
            $table->string('slug', 280)->unique();

            $table->string('excerpt', 1000)->nullable();

            $table->longText('content');

            $table->string('featured_image')->nullable();

            $table->enum('status', [
                'draft',
                'pending_review',
                'published',
                'rejected',
            ])->default('draft');

            $table->text('rejection_note')->nullable();

            $table->dateTime('submitted_at')->nullable();
            $table->dateTime('reviewed_at')->nullable();
            $table->dateTime('published_at')->nullable();

            $table->boolean('allow_comments')->default(false);
            $table->boolean('is_featured')->default(false);

            $table->unsignedInteger('view_count')->default(0);

            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['author_id', 'status']);
            $table->index(['is_featured', 'published_at']);
            $table->index('reviewed_by');
        });
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Drop Tables In Reverse Dependency Order
        |--------------------------------------------------------------------------
        */

        Schema::dropIfExists('cms_articles');

        Schema::dropIfExists('cms_gallery_photos');
        Schema::dropIfExists('cms_gallery_items');
        Schema::dropIfExists('cms_gallery_categories');

        Schema::dropIfExists('cms_event_registrations');
        Schema::dropIfExists('cms_events');
        Schema::dropIfExists('cms_event_categories');

        Schema::dropIfExists('cms_notices');

        Schema::dropIfExists('committee_members');
        Schema::dropIfExists('committee_designations');
        Schema::dropIfExists('committee_terms');

        Schema::dropIfExists('cms_leadership_messages');

        Schema::dropIfExists('cms_statistics');
        Schema::dropIfExists('cms_core_values');
        Schema::dropIfExists('cms_about_contents');
        Schema::dropIfExists('cms_hero_slides');

        Schema::dropIfExists('cms_emergency_contacts');
        Schema::dropIfExists('cms_quick_links');
        Schema::dropIfExists('cms_social_links');
        Schema::dropIfExists('cms_footer_settings');

        Schema::dropIfExists('cms_page_headers');
        Schema::dropIfExists('cms_menus');
    }
};
