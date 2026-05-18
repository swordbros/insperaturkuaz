<?php
namespace Swordbros\Setting\Models;
use Db;
use Model;

/**
 * Model
 */
class SwordbrosCacheModel extends Model
{
  public $table = 'swordbros_caches';

  protected $casts = [
    'data' => 'array'
  ];
  protected $fillable = [
    'code',
    'value'
  ];
  public static function getCache($key)
  {
    //echo "Getting cache for key: $key ".time()."\n";
    $row = self::where('code', $key)
      ->where('updated_at', '>=', now()->subMinutes(60))
      ->first();
    if($row){
      //echo "End cache for key: $key ".time()."\n";
      return $row->data['value'] ?? null;
    }
    //echo "End cache for key: $key ".time()."\n";
    return  null;
  }
  public static function setCache($key, $value)
  {
    if (empty($value)){
      dd($key);
    }
    $jsonData = ['value'=>$value];
    $cache = self::where('code', $key)->first();
    if ($cache){
      $cache->data = $jsonData;
      $cache->save();
    } else {
      self::create([
        'code' => $key,
        'data' => $jsonData
      ]);
    }
    return null;
  }
}
