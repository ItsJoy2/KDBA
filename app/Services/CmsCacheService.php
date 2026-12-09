<?php

namespace App\Services;

use App\Models\Cms\CmsAboutContent;
use App\Models\Cms\CmsArticle;
use App\Models\Cms\CmsCoreValue;
use App\Models\Cms\CmsEmergencyContact;
use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsEventCategory;
use App\Models\Cms\CmsEventRegistration;
use App\Models\Cms\CmsFooterSetting;
use App\Models\Cms\CmsGalleryCategory;
use App\Models\Cms\CmsGalleryItem;
use App\Models\Cms\CmsGalleryPhoto;
use App\Models\Cms\CmsHeroSlide;
use App\Models\Cms\CmsLeadershipMessage;
use App\Models\Cms\CmsMenu;
use App\Models\Cms\CmsNotice;
use App\Models\Cms\CmsPageHeader;
use App\Models\Cms\CmsQuickLink;
use App\Models\Cms\CmsSocialLink;
use App\Models\Cms\CmsStatistic;
use App\Models\Cms\CommitteeDesignation;
use App\Models\Cms\CommitteeMember;
use App\Models\Cms\CommitteeTerm;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class CmsCacheService
{

    public const TTL = 3600;

    public const HOME_TTL = 1800;

    public const LONG_TTL = 86400;


    public const MENUS = 'cms.public.menus';

    public const PAGE_HEADERS = 'cms.public.page_headers';

    public const FOOTER = 'cms.public.footer';

    public const SOCIAL_LINKS = 'cms.public.social_links';

    public const QUICK_LINKS = 'cms.public.quick_links';

    public const EMERGENCY_CONTACTS = 'cms.public.emergency_contacts';

    public const HERO_SLIDES = 'cms.public.hero_slides';

    public const ABOUT = 'cms.public.about';

    public const CORE_VALUES = 'cms.public.core_values';

    public const STATISTICS = 'cms.public.statistics';

    public const LEADERSHIP_MESSAGES = 'cms.public.leadership_messages';

    public const CURRENT_COMMITTEE = 'cms.public.current_committee';

    public const COMMITTEE_ARCHIVE = 'cms.public.committee_archive';

    public const COMMITTEE_DESIGNATIONS = 'cms.public.committee_designations';

    public const NOTICES = 'cms.public.notices';

    public const EVENT_CATEGORIES = 'cms.public.event_categories';

    public const EVENTS = 'cms.public.events';

    public const GALLERY_CATEGORIES = 'cms.public.gallery_categories';

    public const GALLERY = 'cms.public.gallery';

    public const ARTICLES = 'cms.public.articles';

    /*
    |--------------------------------------------------------------------------
    | Remember Public Data
    |--------------------------------------------------------------------------
    */

    public function remember(
        string $key,
        Closure $callback,
        ?int $seconds = null
    ): mixed {
        return Cache::remember(
            $key,
            $seconds ?? self::TTL,
            $callback
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Convenience Cache Methods
    |--------------------------------------------------------------------------
    */

    public function rememberMenus(Closure $callback): mixed
    {
        return $this->remember(
            self::MENUS,
            $callback,
            self::LONG_TTL
        );
    }

    public function rememberPageHeaders(Closure $callback): mixed
    {
        return $this->remember(
            self::PAGE_HEADERS,
            $callback,
            self::LONG_TTL
        );
    }

    public function rememberFooter(Closure $callback): mixed
    {
        return $this->remember(
            self::FOOTER,
            $callback,
            self::LONG_TTL
        );
    }

    public function rememberHomepage(Closure $callback): mixed
    {
        return $this->remember(
            self::HERO_SLIDES,
            $callback,
            self::HOME_TTL
        );
    }

    public function rememberAbout(Closure $callback): mixed
    {
        return $this->remember(
            self::ABOUT,
            $callback,
            self::LONG_TTL
        );
    }

    public function rememberCurrentCommittee(Closure $callback): mixed
    {
        return $this->remember(
            self::CURRENT_COMMITTEE,
            $callback,
            self::TTL
        );
    }

    public function rememberCommitteeArchive(Closure $callback): mixed
    {
        return $this->remember(
            self::COMMITTEE_ARCHIVE,
            $callback,
            self::LONG_TTL
        );
    }

    public function rememberNotices(Closure $callback): mixed
    {
        return $this->remember(
            self::NOTICES,
            $callback,
            self::TTL
        );
    }

    public function rememberEvents(Closure $callback): mixed
    {
        return $this->remember(
            self::EVENTS,
            $callback,
            self::TTL
        );
    }

    public function rememberGallery(Closure $callback): mixed
    {
        return $this->remember(
            self::GALLERY,
            $callback,
            self::TTL
        );
    }

    public function rememberArticles(Closure $callback): mixed
    {
        return $this->remember(
            self::ARTICLES,
            $callback,
            self::TTL
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Invalidate Cache For A Specific Model
    |--------------------------------------------------------------------------
    */

    public function forgetForModel(Model $model): void
    {
        $map = [
            CmsMenu::class => [
                self::MENUS,
            ],

            CmsPageHeader::class => [
                self::PAGE_HEADERS,
            ],

            CmsFooterSetting::class => [
                self::FOOTER,
            ],

            CmsSocialLink::class => [
                self::SOCIAL_LINKS,
            ],

            CmsQuickLink::class => [
                self::QUICK_LINKS,
            ],

            CmsEmergencyContact::class => [
                self::EMERGENCY_CONTACTS,
            ],

            CmsHeroSlide::class => [
                self::HERO_SLIDES,
            ],

            CmsAboutContent::class => [
                self::ABOUT,
            ],

            CmsCoreValue::class => [
                self::CORE_VALUES,
            ],

            CmsStatistic::class => [
                self::STATISTICS,
            ],

            CmsLeadershipMessage::class => [
                self::LEADERSHIP_MESSAGES,
            ],

            CommitteeTerm::class => [
                self::CURRENT_COMMITTEE,
                self::COMMITTEE_ARCHIVE,
            ],

            CommitteeDesignation::class => [
                self::COMMITTEE_DESIGNATIONS,
                self::CURRENT_COMMITTEE,
                self::COMMITTEE_ARCHIVE,
            ],

            CommitteeMember::class => [
                self::CURRENT_COMMITTEE,
                self::COMMITTEE_ARCHIVE,
            ],

            CmsNotice::class => [
                self::NOTICES,
            ],

            CmsEventCategory::class => [
                self::EVENT_CATEGORIES,
                self::EVENTS,
            ],

            CmsEvent::class => [
                self::EVENTS,
            ],

            CmsEventRegistration::class => [
                self::EVENTS,
            ],

            CmsGalleryCategory::class => [
                self::GALLERY_CATEGORIES,
                self::GALLERY,
            ],

            CmsGalleryItem::class => [
                self::GALLERY,
            ],

            CmsGalleryPhoto::class => [
                self::GALLERY,
            ],

            CmsArticle::class => [
                self::ARTICLES,
            ],
        ];

        $keys = $map[$model::class] ?? [];

        $this->forgetKeys($keys);
    }

    /*
    |--------------------------------------------------------------------------
    | Invalidate Multiple Cache Keys
    |--------------------------------------------------------------------------
    */

    public function forgetKeys(array $keys): void
    {
        foreach (array_unique($keys) as $key) {
            Cache::forget($key);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Invalidate Homepage
    |--------------------------------------------------------------------------
    */

    public function forgetHomepage(): void
    {
        $this->forgetKeys([
            self::HERO_SLIDES,
            self::ABOUT,
            self::CORE_VALUES,
            self::STATISTICS,
            self::LEADERSHIP_MESSAGES,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Invalidate Committee
    |--------------------------------------------------------------------------
    */

    public function forgetCommittee(): void
    {
        $this->forgetKeys([
            self::CURRENT_COMMITTEE,
            self::COMMITTEE_ARCHIVE,
            self::COMMITTEE_DESIGNATIONS,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Invalidate Footer
    |--------------------------------------------------------------------------
    */

    public function forgetFooter(): void
    {
        $this->forgetKeys([
            self::FOOTER,
            self::SOCIAL_LINKS,
            self::QUICK_LINKS,
            self::EMERGENCY_CONTACTS,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Invalidate All Public CMS Data
    |--------------------------------------------------------------------------
    */

    public function forgetAll(): void
    {
        $this->forgetKeys([
            self::MENUS,
            self::PAGE_HEADERS,
            self::FOOTER,
            self::SOCIAL_LINKS,
            self::QUICK_LINKS,
            self::EMERGENCY_CONTACTS,
            self::HERO_SLIDES,
            self::ABOUT,
            self::CORE_VALUES,
            self::STATISTICS,
            self::LEADERSHIP_MESSAGES,
            self::CURRENT_COMMITTEE,
            self::COMMITTEE_ARCHIVE,
            self::COMMITTEE_DESIGNATIONS,
            self::NOTICES,
            self::EVENT_CATEGORIES,
            self::EVENTS,
            self::GALLERY_CATEGORIES,
            self::GALLERY,
            self::ARTICLES,
        ]);
    }
}
