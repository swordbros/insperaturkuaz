<?php

namespace Swordbros\Event\Models;

use Carbon\Carbon;
use Db;
use Model;
use October\Rain\Database\Traits\Sluggable;
use Swordbros\Base\Controllers\Amele;
use Swordbros\Base\models\BaseModel;
use Swordbros\Booking\Models\BookingModel;
use System\Models\File;

/**
 * Model
 */
class EventModel extends BaseModel
{
    use \October\Rain\Database\Traits\Validation;
    use Sluggable;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'swordbros_event_events';
    public $searchable = ['title'];
    public $translateClass = EventTranslateModel::class;
    protected $fillable = [
        'group_key',
        'event_zone_id',
        'event_category_id',
        'event_type_id',
        'title',
        'start',
        'end',
        'audience',
        'booking_url',
        'short',
        'description',
        'color',
        'price',
        'currency',
        'capacity',
        'rating',
        'seo_url',
        'status',
        'deleted_at',
        'created_at',
        'updated_at',
        'thumb'
    ];
    protected $slugs = [
        'seo_url' => 'title', // 'slug' alanı, 'title' alanına dayalı olarak oluşturulacak
    ];
    /**
     * @var array rules for validation.
     */
    public $rules = [
        'title' => ['required'],
        'event_zone_id' => ['required'],
        'event_category_id' => ['required'],
        'event_type_id' => ['required'],
        'start' => ['required'],
        'end' => ['required'],
        'capacity' => ['required', 'numeric', 'min:0'],
    ];

    public $thumbSizes = [
        'mobile' => [
            '1x' => [426, 312],
            '2x' => [426 * 2, 312 * 2],
        ],
        'desktop' => [
            '1x' => [456, 334],
            '2x' => [456 * 2, 334 * 2],
        ]
    ];

    public $belongsTo = [
        'event_zone' => EventZoneModel::class,
        'event_category' => EventCategoryModel::class,
        'event_type' => EventTypeModel::class,
    ];

    public $hasOne = [
        'tagged_event' => [
            'Swordbros\Event\Models\EventTagModel',
            'key' => 'event_id',
        ],
    ];

    public $attachOne = [
        'thumb' => 'System\Models\File',
        'manuel' => 'System\Models\File',
    ];

    public $attachMany = [
        'images' => 'System\Models\File',
    ];
  public function groupedEvents()
  {

    return EventModel::where('group_key', $this->group_key)
      ->whereNotNull('group_key')     // null olmayanları al
      ->where('group_key', '!=', '')  // boş olmayanları al
      ->where('id', '<>', $this->id)  // kendisini hariç tut
      ->get();
  }
    public function getAudienceOptions()
    {
        $result = [];
        foreach (Amele::getAudiences() as $item) {
            $result[$item['code']] = [trans('event.audience.' . $item['code'])];
        }
        return $result;
    }
    public function getEventCategoryIdOptions($value, $formData)
    {
        $result = [];
        $event_type_id = isset($formData['event_type_id']) ? $formData['event_type_id'] : false;
        if ($event_type_id) {
            $eventCategories = EventCategoryModel::where(['event_type_id' => $event_type_id])->get();
        } else {
            $eventCategories = [];
        }
        foreach ($eventCategories as $item) {
            $result[$item->id] = [$item->name, $item->description];
        }
        return $result;
    }
    public function getEventTypeIdOptions()
    {
        $result = [];
        foreach (EventTypeModel::all() as $item) {
            Amele::localize_row($item);
            $result[$item->id] = [$item->name, $item->description];
        }
        return $result;
    }
    public function getEventZoneIdOptions()
    {
        $result = [];
        foreach (EventZoneModel::all() as $item) {
            $result[$item->id] = [$item->name, $item->description];
        }
        return $result;
    }

    public function getThumbs() : array
    {
        $thumbs = [];
        $file = $this->thumb;
        $baseSettings = ['mode' => 'crop', 'quality' => 90];

        if (!$file) {
            return [];
        }

        foreach ($this->thumbSizes as $breakpointName => $breakpointSizes) {
            foreach ($breakpointSizes as $key => $value) {
                $thumbs[$breakpointName][$key]['jpg'] = $file->getThumb($value[0], $value[1], [...$baseSettings, 'extension' => 'jpg']);
                $thumbs[$breakpointName][$key]['webp'] = $file->getThumb($value[0], $value[1], [...$baseSettings, 'extension' => 'webp']);
            }
        }

        return $thumbs;
    }

    public function isValid()
    {
        $errors = [];

        /*if(!$this->zoneIsAvailable()){
            $errors[] = 'Seçilen tarihlerde seçtiğiniz alan kullanılamaz';
        }*/
        return $errors;
    }

    public function isPaid(): bool
    {
        return (bool) $this->price;
    }

    public $customMessages = [];
    public function beforeValidate()
    {
        if (empty($this->start) || empty($this->end)) {
            return false;
        }
        $this->rules['end'] = ['required', 'date', 'after_or_equal:start'];
        $this->customMessages['end.after_or_equal'] =  e(__('event.validate.after_or_equal:start'));// bu yazım doğru çalışıyor
        $zoneEvent = $this->zoneIsAvailable();

        if (!$zoneEvent->isEmpty()) {
            $zone = EventZoneModel::find($this->event_zone_id);
            if (empty($zone)) {
                $this->rules['event_zone_id'] = ['numeric', 'not_in:' . $this->event_zone_id];
                $this->customMessages['event_zone_id.not_in'] = 'Lütfen geçerli bir etkinlik alanı seçiniz.';
            } else {
                if ($zone->maxevent <= $zoneEvent->count()) {
                    $this->rules['event_zone_id'] = ['numeric', 'not_in:' . $this->event_zone_id];
                    if ($zoneEvent->count() == 1) {
                        $this->customMessages['event_zone_id.not_in'] = 'Lütfen geçerli bir etkinlik alanı seçiniz. Bu tarihte etkinlik alanında "' . $zoneEvent[0]->title . '"  etkinliği var.';
                    } else {
                        $this->customMessages['event_zone_id.not_in'] = 'Lütfen geçerli bir etkinlik alanı seçiniz. Bu tarihte etkinlik alanında belirlenen sayıdan fazla etkinlik var. Belirlenen sayı: ' . $zone->maxevent . ' etkinlik.';
                    }
                }
            }
        }
        if (!$this->hasCapasity()) {
            $eventBookingCount = $this->getEventBookingCount();
            $this->rules['capacity'] = ['numeric', 'min:' . $eventBookingCount];
            $this->customMessages['capacity.min'] = 'Geçerli rezervasyon sayısından daha az kapasite tanımladınız. Kapasite Minimum ' . $eventBookingCount . ' olmalıdır';
        }
    }
    public function zoneIsAvailable()
    {

        $eventModel = Db::table('swordbros_event_events');
        $eventModel->where([
            ['id', '!=', $this->id],
            ['event_zone_id', '=', $this->event_zone_id],
            ['start', '<', $this->end],
            ['end', '>', $this->start],
        ]);
        return $eventModel->get();
    }
    public function hasCapasity()
    {
        if (empty($this->capacity)) {
            return true;
        }
        if ($this->capacity > $this->getEventBookingCount()) {
            return true;
        }
        return false;
    }
    public function getEventBookingCount()
    {
        return intval(BookingModel::where(['event_id' => $this->id])->count());
    }

    public function getUrlAttribute(): string
    {
        return Amele::event_url($this);
    }

    public function getMetaTitleAttribute(): string
    {
        return Amele::get_swordbros_meta($this->id, 'event.meta_title', true);
    }

    public function getMetaDescriptionAttribute(): string
    {
        return Amele::get_swordbros_meta($this->id, 'event.meta_description', true);
    }

    public function scopePublished($query)
    {
        $query->whereStatus(1);
    }

    public function scopeFuture($query)
    {
        $query->where('end', '>=', Carbon::now());
    }

    public function scopeByMonth($query, string $date)
    {
        if (empty($date)) {
            $year = date('Y');
            $month = date('m');
        } else {
            [$year, $month] = explode('-', $date);
        }
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $endOfMonth = (clone $startOfMonth)->endOfMonth()->endOfDay();

        return $query
            ->where('start', '<=', $endOfMonth) // Başlangıç, bu ayın sonuna kadar olmuş olmalı
            ->where('end', '>=', $startOfMonth); // Bitiş, bu ayın başından sonra olmalı
    }

    public function scopeFiltered($query, array $params)
    {
        if ($this->isParamSet($params, 'date') && $this->isParamSet($params, 'dateEnd')) {
            $query->whereDate('start', '<=', $params['dateEnd'])
                ->whereDate('end', '>=', $params['date']);
        } elseif ($this->isParamSet($params, 'date')) {
            $query->whereDate('start', '=', $params['date']);
        } elseif ($this->isParamSet($params, 'month')) {
            $query->byMonth($params['month']);
        }

        if (isset($params['queryString'])) {
            $needle = '%' . $params['queryString'] . '%';
            $query->where(fn($q) =>
                $q->where('title', 'like', $needle)
                    ->orWhere('short', 'like', $needle)
                    ->orWhere('description', 'like', $needle)
                    ->orWhereHas('event_type', fn($q2) => $q2->where('name', 'like', $needle))
                    ->orWhereHas('event_zone', fn($q2) => $q2->where('name', 'like', $needle))
                    ->orWhereHas('event_category', fn($q2) => $q2->where('name', 'like', $needle))
            );
        }

        $query->where(fn($q) => [
            isset($params['types'])      ? $q->whereIn('event_type_id', $params['types'])         : null,
            isset($params['venues'])     ? $q->whereIn('event_zone_id', $params['venues'])        : null,
            isset($params['categories']) ? $q->whereIn('event_category_id', $params['categories']): null,
            isset($params['audiences'])  ? $q->whereIn('audience', $params['audiences'])          : null,
        ]);
    }

    public function isFuture(): bool
    {
        if (Carbon::parse($this->end)->gt(Carbon::now()->subHours(3))) {
            return true;
        }
        return false;
    }

    private function isParamSet(array $params, string $name): bool
    {
        if (isset($params[$name]) && !empty($params[$name])) {
            return true;
        }
        return false;
    }

}
