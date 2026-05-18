<?php

namespace Swordbros\Event\Components;

use Media\Classes\MediaLibrary;
use Response;
use Swordbros\Booking\Models\BookingModel;
use Swordbros\Base\Controllers\Amele;
use Swordbros\Event\Models\EventModel;
use System;
use Backend;
use Carbon\Carbon;
use Cms\Classes\ComponentBase;
use Illuminate\Support\Collection;
use Swordbros\Event\Models\EventTagModel;
use Swordbros\Event\Models\EventZoneModel;
use System\Models\File;

/**
 * BackendLink component
 */
class EventList extends ComponentBase
{
    public $events = [];
    public $futureEvents = [];
    public $pastEvents = [];
    public $vars = [];

    public function componentDetails()
    {
        return [
            'name' => 'Swordbros Events List',
            'description' => 'Show Swordbros Events.'
        ];
    }

    public function defineProperties()
    {
        return [
            'featuredTag' => [
                'title' => 'Featured tag',
                'type' => 'dropdown',
                'emptyOption' => '---',
                'options' => self::getFeaturedTags()
            ],
            'venue' => [
                'title' => 'By venue',
                'type' => 'dropdown',
                'emptyOption' => '---',
                'options' => self::getVenues()
            ],
            'venues' => [
                'title' => 'By multiple venues',
                'type' => 'checkboxlist',
                'emptyOption' => '---',
                'options' => self::getVenues()
            ],
            'count' => [
                'title' => 'Max items',
                'description' => 'The most amount of items allowed, set 0 for unlimited',
                'default' => 0,
                'type' => 'string',
                'validation' => [
                    'regex' => [
                        'message' => 'The Max Items property can contain only numeric symbols.',
                        'pattern' => '^[0-9]+$'
                    ]
                ]
            ]
        ];
    }

    public function onRun()
    {
        $this->setPropertiesFromOfflineBox();

        $count = (int) $this->property('count');
        $limit = $count > 0 ? $count : 20;
        $this->page['limit'] = $limit;

        $futureEvents = $this->getFutureEvents($limit);
        $pastEvents = $this->getPastEvents($limit);

        $this->page['futureEvents'] = $this->futureEvents = $futureEvents;
        $this->page['pastEvents'] = $this->pastEvents = $pastEvents;

        // Keep combined list for backward compatibility (as simple array)
        $this->page['events'] = $this->events = $futureEvents
            ->concat($pastEvents)
            ->values()
            ->all();
    }

    /**
     * Build base query with common filters
     */
    private function buildQuery()
    {
        $query = EventModel::published()
            ->with(['event_zone', 'event_category', 'event_type', 'thumb']);

        if ($featuredTag = $this->property('featuredTag')) {
            $query->whereHas('tagged_event', function ($q) use ($featuredTag) {
                $q->whereTag($featuredTag);
            });
        }

        if ($venueId = $this->property('venue')) {
            $query->filtered(['venues' => [$venueId]]);
        }

        if ($venueIds = $this->property('venues')) {
            $query->filtered(['venues' => $venueIds]);
        }

        return $query;
    }

    /**
     * Get future events with limit
     */
    public function getFutureEvents(int $limit): Collection
    {
        $now = Carbon::now()->subHours(3); // Match isFuture() logic

        return $this->buildQuery()
            ->where('end', '>=', $now)
            ->orderBy('start', 'asc')
            ->limit($limit)
            ->get()
            ->map(fn(EventModel $event) => $this->mapEvent($event));
    }

    /**
     * Get past events with limit
     */
    public function getPastEvents(int $limit): Collection
    {
        $now = Carbon::now()->subHours(3); // Match isFuture() logic

        return $this->buildQuery()
            ->where('end', '<', $now)
            ->orderBy('start', 'desc') // Most recent past events first
            ->limit($limit)
            ->get()
            ->map(fn(EventModel $event) => $this->mapEvent($event));
    }

    /**
     * Map event model to array (extracted to avoid duplication)
     */
    private function mapEvent(EventModel $event): array
    {
        $startDate = $event->start instanceof Carbon
            ? $event->start
            : Carbon::parse($event->start);
        $endDate = $event->end instanceof Carbon
            ? $event->end
            : Carbon::parse($event->end);

        $path = $event->thumb?->getThumb(546, 402, ['mode' => 'crop']);

        return [
            'title'      => $event->title,
            'url'        => $event->url,
            'thumb'      => $path ?: 'https://place-hold.it/546x400',
            'thumbs'     => $event->getThumbs(),
            'start'      => $startDate,
            'startDate'  => $startDate->format('d.m'),
            'endDate'    => $startDate->format('d.m') === $endDate->format('d.m') ? null : $endDate->format('d.m'),
            'year'       => $startDate->format('Y'),
            'time'       => $startDate->format('H:i'),
            'color'      => $event->event_type?->color ?? '#cccccc',
            'venue'      => $event->event_zone?->name ?? '',
            'type'       => $event->event_type?->name ?? '',
            'category'   => $event->event_category?->name ?? '',
            'short'      => $event->short,
            'isFuture'   => $event->isFuture(),
        ];
    }

    /**
     * Get all events (future + past) - kept for backward compatibility
     */
    public function getEvents(): Collection
    {
        $count = (int) $this->property('count');
        $limit = $count > 0 ? $count : 20;

        return $this->getFutureEvents($limit)->merge($this->getPastEvents($limit));
    }

    public function setPropertiesFromOfflineBox(): void
    {
        if (!$this->methodExists('getBoxesBox')) {
            return;
        }

        $boxesBox = $this->getBoxesBox();
        if ($boxesBox->featured_tag) {
            $this->setProperty('featuredTag', $boxesBox->featured_tag);
        }
        if ($boxesBox->venues) {
            $this->setProperty('venues', $boxesBox->venues);
        }
        if ($boxesBox->count) {
            $this->setProperty('count', $boxesBox->count);
        }
    }

    public static function getFeaturedTags(): array
    {
        $tagOptions = (new EventTagModel)->getTagOptions();

        return array_map(fn($tag) => $tag[0], $tagOptions);
    }

    public static function getVenues(): array
    {
        return EventZoneModel::lists('name', 'id');
    }

    /**
     * TODO obsolete?
     */
    function onLoadJsonItems()
    {
        $page = input('page', 1);

        return EventModel::where(['status' => 1])->paginate(2, $page);
    }
}
