<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsAboutContentRequest;
use App\Http\Requests\Cms\CmsCoreValueRequest;
use App\Http\Requests\Cms\CmsEmergencyContactRequest;
use App\Http\Requests\Cms\CmsEventCategoryRequest;
use App\Http\Requests\Cms\CmsEventRequest;
use App\Http\Requests\Cms\CmsFooterSettingRequest;
use App\Http\Requests\Cms\CmsGalleryCategoryRequest;
use App\Http\Requests\Cms\CmsHeroSlideRequest;
use App\Http\Requests\Cms\CmsLeadershipMessageRequest;
use App\Http\Requests\Cms\CmsMenuRequest;
use App\Http\Requests\Cms\CmsNoticeRequest;
use App\Http\Requests\Cms\CmsPageHeaderRequest;
use App\Http\Requests\Cms\CmsQuickLinkRequest;
use App\Http\Requests\Cms\CmsSocialLinkRequest;
use App\Http\Requests\Cms\CmsStatisticRequest;
use App\Models\Cms\CmsAboutContent;
use App\Models\Cms\CmsCoreValue;
use App\Models\Cms\CmsEmergencyContact;
use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsEventCategory;
use App\Models\Cms\CmsFooterSetting;
use App\Models\Cms\CmsGalleryCategory;
use App\Models\Cms\CmsHeroSlide;
use App\Models\Cms\CmsLeadershipMessage;
use App\Models\Cms\CmsMenu;
use App\Models\Cms\CmsNotice;
use App\Models\Cms\CmsPageHeader;
use App\Models\Cms\CmsQuickLink;
use App\Models\Cms\CmsSocialLink;
use App\Models\Cms\CmsStatistic;
use App\Services\CmsCacheService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CmsResourceController extends Controller
{

        /**
     * CMS resource configuration.
     */
    protected array $resources = [
        'menus' => [
            'model' => CmsMenu::class,
            'request' => CmsMenuRequest::class,
            'title' => 'Navigation Menus',
            'files' => [],
            'columns' => [
                'title' => 'Title',
                'url' => 'URL',
                'parent_id' => 'Parent Menu',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'page-headers' => [
            'model' => CmsPageHeader::class,
            'request' => CmsPageHeaderRequest::class,
            'title' => 'Page Headers',
            'files' => [],
            'columns' => [
                'page_title' => 'Page Title',
                'subtitle' => 'Subtitle',
                'is_active' => 'Status',
            ],
        ],

        'footer' => [
            'model' => CmsFooterSetting::class,
            'request' => CmsFooterSettingRequest::class,
            'title' => 'Footer Settings',
            'files' => [],
            'columns' => [
                'title' => 'Title',
                'description' => 'Description',
                'is_active' => 'Status',
            ],
        ],

        'social-links' => [
            'model' => CmsSocialLink::class,
            'request' => CmsSocialLinkRequest::class,
            'title' => 'Social Links',
            'files' => [],
            'columns' => [
                'platform' => 'Platform',
                'url' => 'URL',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'quick-links' => [
            'model' => CmsQuickLink::class,
            'request' => CmsQuickLinkRequest::class,
            'title' => 'Quick Links',
            'files' => [],
            'columns' => [
                'title' => 'Title',
                'url' => 'URL',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'emergency-contacts' => [
            'model' => CmsEmergencyContact::class,
            'request' => CmsEmergencyContactRequest::class,
            'title' => 'Emergency Contacts',
            'files' => [],
            'columns' => [
                'name' => 'Name',
                'designation' => 'Designation',
                'phone' => 'Phone',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'hero-slides' => [
            'model' => CmsHeroSlide::class,
            'request' => CmsHeroSlideRequest::class,
            'title' => 'Hero Slides',
            'files' => ['background_image'],
            'columns' => [
                'title' => 'Title',
                'subtitle' => 'Subtitle',
                'button_text' => 'Button Text',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'about-contents' => [
            'model' => CmsAboutContent::class,
            'request' => CmsAboutContentRequest::class,
            'title' => 'About Content',
            'files' => ['image', 'cover_image'],
            'columns' => [
                'title' => 'Title',
                'subtitle' => 'Subtitle',
                'is_active' => 'Status',
            ],
        ],

        'core-values' => [
            'model' => CmsCoreValue::class,
            'request' => CmsCoreValueRequest::class,
            'title' => 'Core Values',
            'files' => ['image'],
            'columns' => [
                'title' => 'Title',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'statistics' => [
            'model' => CmsStatistic::class,
            'request' => CmsStatisticRequest::class,
            'title' => 'Statistics',
            'files' => [],
            'columns' => [
                'title' => 'Title',
                'value' => 'Value',
                'suffix' => 'Suffix',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'leadership-messages' => [
            'model' => CmsLeadershipMessage::class,
            'request' => CmsLeadershipMessageRequest::class,
            'title' => 'Leadership Messages',
            'files' => ['photo'],
            'columns' => [
                'name' => 'Name',
                'designation' => 'Designation',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'notices' => [
            'model' => CmsNotice::class,
            'request' => CmsNoticeRequest::class,
            'title' => 'Notices',
            'files' => ['featured_image', 'attachment_path'],
            'columns' => [
                'title' => 'Title',
                'notice_type' => 'Notice Type',
                'published_at' => 'Published At',
                'is_published' => 'Published',
            ],
        ],

        'event-categories' => [
            'model' => CmsEventCategory::class,
            'request' => CmsEventCategoryRequest::class,
            'title' => 'Event Categories',
            'files' => [],
            'columns' => [
                'name' => 'Name',
                'slug' => 'Slug',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],

        'events' => [
            'model' => CmsEvent::class,
            'request' => CmsEventRequest::class,
            'title' => 'Events',
            'files' => ['featured_image'],
            'columns' => [
                'title' => 'Title',
                'event_date' => 'Event Date',
                'location' => 'Location',
                'is_published' => 'Published',
            ],
        ],

        'gallery-categories' => [
            'model' => CmsGalleryCategory::class,
            'request' => CmsGalleryCategoryRequest::class,
            'title' => 'Gallery Categories',
            'files' => [],
            'columns' => [
                'name' => 'Name',
                'slug' => 'Slug',
                'sort_order' => 'Sort Order',
                'is_active' => 'Status',
            ],
        ],
    ];

    public function __construct(
        protected CmsCacheService $cache
    ) {
    }

    /**
     * Get current resource configuration with generated form fields.
     */
    protected function resource(Request $request): array
    {
        $key = $request->route('cmsResource');

        abort_unless(
            is_string($key) && isset($this->resources[$key]),
            404
        );

        $resource = $this->resources[$key];

        // Generate form fields from configured columns and file fields.
        $resource['fields'] = $this->buildFormFields($resource);

        return $resource;
    }

    /**
     * Generate form fields from resource configuration.
     */
    protected function buildFormFields(array $resource): array
    {
        $fields = [];

        foreach (($resource['columns'] ?? []) as $name => $label) {
            $type = match (true) {
                in_array($name, ['is_active', 'is_published', 'is_featured']) => 'checkbox',

                in_array($name, ['description', 'subtitle', 'content', 'message']) => 'textarea',

                in_array($name, ['published_at', 'event_date']) => 'date',

                str_contains($name, 'url') => 'url',

                in_array($name, ['sort_order', 'parent_id', 'value']) => 'number',

                default => 'text',
            };

            $fields[] = [
                'name' => $name,
                'label' => $label,
                'type' => $type,
                'required' => false,
                'wrapper' => 'col-md-6',
            ];
        }

        // Append file upload fields.
        foreach (($resource['files'] ?? []) as $name) {
            $fields[] = [
                'name' => $name,
                'label' => Str::headline($name),
                'type' => 'file',
                'required' => false,
                'accept' => str_contains($name, 'attachment')
                    ? '.pdf,.doc,.docx'
                    : 'image/*',
                'wrapper' => 'col-md-6',
            ];
        }

        return $fields;
    }

    /**
     * Get model query.
     */
    protected function modelQuery(array $resource): Builder
    {
        $model = $resource['model'];

        return $model::query();
    }

    /**
     * Get form validation data.
     */
    protected function validateRequest(
        Request $request,
        array $resource
    ): array {
        $formRequest = app($resource['request']);

        return $formRequest->validated();
    }

    /**
     * Process uploaded files.
     */
    protected function processFiles(
        Request $request,
        array $data,
        array $resource,
        ?Model $existing = null
    ): array {
        foreach ($resource['files'] as $field) {
            if (!$request->hasFile($field)) {
                unset($data[$field]);

                continue;
            }

            $file = $request->file($field);

            $directory = 'cms/' . Str::kebab(
                $resource['title']
            );

            $newPath = $file->store($directory, 'public');

            if (!$newPath) {
                throw new \RuntimeException(
                    "Unable to upload {$field}."
                );
            }

            $oldPath = $existing?->{$field};

            $data[$field] = $newPath;

            /*
             * Delete old file only after the database
             * transaction has committed.
             */
            if ($oldPath) {
                DB::afterCommit(function () use ($oldPath) {
                    Storage::disk('public')->delete($oldPath);
                });
            }
        }

        return $data;
    }

    /**
     * Get current resource route prefix.
     */
    protected function routePrefix(Request $request): string
    {
        return Str::beforeLast(
            $request->route()->getName(),
            '.'
        );
    }

    /**
     * Display resource records.
     */
    public function index(Request $request): View
    {
        $resource = $this->resource($request);

        $records = $this->modelQuery($resource)
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.cms.resources.index', [
            'records' => $records,
            'resource' => $resource,
            'title' => $resource['title'],
        ]);
    }

    /**
     * Show create form.
     */
    public function create(Request $request): View
    {
        $resource = $this->resource($request);

        return view('admin.cms.resources.create', [
            'resource' => $resource,
            'title' => $resource['title'],
        ]);
    }

    /**
     * Store new resource.
     */
    public function store(Request $request): RedirectResponse
    {
        $resource = $this->resource($request);

        $data = $this->validateRequest($request, $resource);

        $data = $this->processFiles(
            $request,
            $data,
            $resource
        );

        $model = $resource['model'];

        $created = DB::transaction(function () use ($model, $data) {
            return $model::create($data);
        });

        $this->cache->forgetForModel($created);

        return redirect()
            ->route($this->routePrefix($request) . '.index')
            ->with(
                'success',
                $resource['title'] . ' created successfully.'
            );
    }

    /**
     * Show edit form.
     */
    public function edit(
        Request $request,
        int $record
    ): View {
        $resource = $this->resource($request);

        $item = $this->modelQuery($resource)
            ->findOrFail($record);

        return view('admin.cms.resources.edit', [
            'item' => $item,
            'resource' => $resource,
            'title' => $resource['title'],
        ]);
    }

    /**
     * Update existing resource.
     */
    public function update(
        Request $request,
        int $record
    ): RedirectResponse {
        $resource = $this->resource($request);

        $item = $this->modelQuery($resource)
            ->findOrFail($record);

        $data = $this->validateRequest($request, $resource);

        $data = $this->processFiles(
            $request,
            $data,
            $resource,
            $item
        );

        DB::transaction(function () use ($item, $data) {
            $item->update($data);
        });

        $this->cache->forgetForModel($item);

        return redirect()
            ->route($this->routePrefix($request) . '.index')
            ->with(
                'success',
                $resource['title'] . ' updated successfully.'
            );
    }

    /**
     * Delete resource.
     */
    public function destroy(
        Request $request,
        int $record
    ): RedirectResponse {
        $resource = $this->resource($request);

        $item = $this->modelQuery($resource)
            ->findOrFail($record);

        $filePaths = [];

        foreach ($resource['files'] as $field) {
            $path = $item->{$field};

            if ($path) {
                $filePaths[] = $path;
            }
        }

        DB::transaction(function () use ($item) {
            $item->delete();
        });

        /*
         * Delete uploaded files after successful deletion.
         */
        foreach ($filePaths as $path) {
            Storage::disk('public')->delete($path);
        }

        $this->cache->forgetForModel($item);

        return redirect()
            ->route($this->routePrefix($request) . '.index')
            ->with(
                'success',
                $resource['title'] . ' deleted successfully.'
            );
    }
}
