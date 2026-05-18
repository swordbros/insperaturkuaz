<?php namespace Swordbros\ThemeExtender\Components;

use Cache;
use Cms\Classes\ComponentModuleBase;
use Site;
use Tailor\Models\GlobalRecord;
use Tailor\Classes\ComponentVariable;
use Tailor\Models\EntryRecord;

/**
 * CacheMenu Component
 *
 * @link https://docs.octobercms.com/3.x/extend/cms-components.html
 */
class CacheMenu extends ComponentModuleBase
{
    const BLUEPRINT_HANDLE = 'Site\Menus';
    const PARTIALS = [
        'components/top-menu', // cachedTopNav
        'components/aside-menu', // cachedSideNav
    ];

    public function componentDetails()
    {
        return [
            'name' => 'Cached Menu',
            'description' => 'Caches rendered menu partials'
        ];
    }

    public function defineProperties()
    {
        return [
            'handle' => [
                'title' => 'Handle',
                'type' => 'dropdown',
                'showExternalParam' => false
            ],
            'identifier' => [
                'title' => 'Identifier',
                'type' => 'string',
                'showExternalParam' => false
            ],
            'value' => [
                'title' => 'Value',
                'type' => 'string',
                'showExternalParam' => false
            ]
        ];
    }

    /**
     * makePrimaryAccessor returns the PHP object variable for the Twig view layer.
     */
    public function makePrimaryAccessor()
    {
        return new ComponentVariable($this);
    }

    /**
     * getPrimaryRecord
     */
    public function getPrimaryRecord()
    {
        $query = $this->getPrimaryRecordQuery();
        return $query->first();
    }

    /**
     * getPrimaryRecordQuery
     */
    public function getPrimaryRecordQuery()
    {
        $handle = $this->property('handle', self::BLUEPRINT_HANDLE);
        $identifier = $this->property('identifier', 'slug');
        $value = $this->property('value', 'main-menu');

        $model = EntryRecord::inSection($handle)->applyVisibleFrontend()->with('items');

        if ($identifier && $value) {
            $model = $model->where($identifier, $value);
        }

        return $model;
    }

    public function onRun(): void
    {
        $this->page['cachedTopNav'] = $this->getCachedPartial('components/top-menu');
        $this->page['cachedSideNav'] = $this->getCachedPartial('components/aside-menu');
    }

    /**
     * Get cached partial HTML
     */
    public function getCachedPartial(string $partialName): string
    {
        $siteId = Site::getActiveSite()->id;
        $locale = Site::getSiteCodeFromContext() ?: \App::getLocale();
        $handle = $this->property('handle', self::BLUEPRINT_HANDLE);

        $cacheKey = $this->generateCacheKey($siteId, $locale, $handle, $partialName);

        return Cache::rememberForever($cacheKey, function () use ($partialName) {
            return $this->renderPartialHtml($partialName);
        });
    }

    /**
     * Render a partial with menu data loaded
     */
    protected function renderPartialHtml(string $partialName): string
    {
        // Get the menu record via getPrimaryRecord (like GlobalComponent does)
        $mainMenu = $this->getPrimaryRecord();

        if ($mainMenu) {
            if (method_exists($mainMenu, 'getRelation') && $mainMenu->relationLoaded('items')) {
            } elseif (method_exists($mainMenu, 'load')) {
                $mainMenu->load('items');
            }

            if (!isset($mainMenu->items) && method_exists($mainMenu, 'getItemsAttribute')) {
                $mainMenu->items;
            }
        }

        $vars = [
            'mainMenu' => $mainMenu,
        ];

        return $this->renderPartial($partialName, $vars);
    }

    /**
     * Load mainMenu Tailor section data
     *
     * @return GlobalRecord|null
     */
    protected function loadMainMenu()
    {
        try {
            // Load the main-menu record from Site\Menus blueprint
            // The layout uses: [section mainMenu] handle = "Site\Menus" identifier = "slug" value = "main-menu"
            $mainMenu = GlobalRecord::inSection(self::BLUEPRINT_HANDLE)
                ->where('slug', 'main-menu')
                ->first();

            // If not found, try without slug filter (in case there's only one record)
            if (!$mainMenu) {
                $mainMenu = GlobalRecord::inSection(self::BLUEPRINT_HANDLE)->first();
            }

            return $mainMenu;
        } catch (\Exception $e) {
            // If section doesn't exist or error occurs, return null
            return null;
        }
    }

    /**
     * Generate cache key
     *
     * @param int|string $siteId
     * @param string $locale
     * @param string $handle
     * @param string $partialName
     * @return string
     */
    public static function generateCacheKey($siteId, string $locale, string $handle, string $partialName): string
    {
        // Normalize partial name (replace slashes with underscores for cache key)
        $normalizedPartial = str_replace('/', '_', $partialName);

        return sprintf(
            'menu_cache_%s_%s_%s_%s',
            $siteId,
            $locale,
            str_replace('\\', '_', $handle),
            $normalizedPartial
        );
    }

    /**
     * Flush cache for a specific blueprint handle
     *
     * @param string $blueprintHandle
     * @return void
     */
    public static function flushMenuCache(string $blueprintHandle): void
    {
        if ($blueprintHandle !== self::BLUEPRINT_HANDLE) {
            return;
        }

        $sites = Site::listEnabled();
        $locales = [];

        foreach ($sites as $site) {
            $locale = $site->locale ?? $site->code ?? 'de';
            if (!in_array($locale, $locales)) {
                $locales[] = $locale;
            }
        }

        foreach ($sites as $site) {
            $siteId = $site->id;
            foreach ($locales as $locale) {
                foreach (self::PARTIALS as $partial) {
                    $cacheKey = self::generateCacheKey($siteId, $locale, $blueprintHandle, $partial);
                    Cache::forget($cacheKey);
                }
            }
        }
    }
}
