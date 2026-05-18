<?php
namespace Swordbros\FluentCrm\Controllers;

use Flash;
use Http;
use Redirect;
use Swordbros\Base\Controllers\BaseController;
use Swordbros\Setting\Models\SwordbrosCacheModel;

class FluentCrm extends BaseController {
    public $api_url;
    public $api_username;
    public $api_password;

    public function __construct()
    {
        $settings = \Swordbros\FluentCrm\Models\SwordbrosFluentCrmModel::instance();
        $this->api_url = $settings->get('api_url', '');
        $this->api_username = $settings->get('api_username', '');
        $this->api_password = $settings->get('api_password', '');
    }

    public function testAccount()
    {
        $response =$this->GET('/wp-json/fluent-crm/v2/subscribers', []);
        if(isset($response['data']['subscribers'])){
            return $this->success('1', 'Test işlemi başarıyla tamamlandı!');
        }
        return $this->error('1', 'Test başarısız oldu!', $response);
    }
    public function getTags()
    {
      $cahceCode = 'fluentcrm_tags';
      if ($tags = SwordbrosCacheModel::getCache($cahceCode)) {
        return  $tags;
      }

      $tags = [];
        $response =$this->GET('/wp-json/fluent-crm/v2/tags?per_page=1000', []);
        if(isset($response['http_code']) && $response['http_code'] == '200') {

            if(isset($response['data']['tags'])){
                foreach ($response['data']['tags']['data'] as $tag) {
                    $tags[$tag['slug']] = $tag;
                }
            }
          SwordbrosCacheModel::setCache($cahceCode, $tags);
        }
      return $tags;
    }
    function createTag($eventType)
    {
        $data = [
            'title' => $eventType->name ?? '',
            'slug' => $eventType->code ?? '',
            'description' => $eventType->description ?? '',
        ];
        $response = $this->POST('/wp-json/fluent-crm/v2/tags', $data);
        print_r([$eventType->code, $response]);
        if(isset($response['http_code']) && $response['http_code'] == '200') {
            return $response['data']['item'];
        }
        return [];
    }
    public function getLists()
    {
      $cahceCode = 'fluentcrm_lists';
      if ($tags = SwordbrosCacheModel::getCache($cahceCode)) {
        return  $tags;
      }

      $lists = [];
      $response =$this->GET('/wp-json/fluent-crm/v2/lists?per_page=1000', []);
      if(isset($response['http_code']) && $response['http_code'] == '200') {
        if(isset($response['data']['lists'])){
          foreach ($response['data']['lists'] as $list) {
            $lists[$list['slug']] = $list;
          }
        }
        SwordbrosCacheModel::setCache($cahceCode, $lists);
      }
      return $lists;
    }

    function createList($eventCategory)
    {
        $data = [
            'title' => $eventCategory->name ?? '',
            'slug' => $eventCategory->code ?? '',
            'description' => $eventCategory->description ?? '',
        ];
        $response = $this->POST('/wp-json/fluent-crm/v2/lists', $data);

        if(isset($response['http_code']) && $response['http_code'] == '200') {
            return $response['data']['item'];
        }
        return [];
    }

    public function getUser($email){
        $response =$this->GET('/wp-json/fluent-crm/v2/subscribers/0?get_by_email='.$email, []);
        if(isset($response['http_code']) && $response['http_code'] == '200') {
            return $this->success('1', 'Kullanıcı bilgileri!', $response['data']['subscriber']);
        }
        if(isset($response['http_code']) && $response['http_code'] == '422'){
            $message = $this->getErrorMessage($response);
        } else{
            $message = 'Webservis Hatası!';
        }
        return $this->error('0', $message, $response);

    }
    public function updateUser($user, $crmUserId)
    {
        return $this->exportUser($user, $crmUserId);
    }
    public function exportUser($user, $crmUserId=false)
    {
        $data = [
            'email' => $user->email,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'phone' => $user->phone,
            'status' => $user->crm_status ?? 'subscribed',
            'source' => 'swordbros'
        ];
        foreach ($user->lists as $listId) {
            $data['lists'][] = $listId;
        }
        foreach ($user->tags as $tagId) {
            $data['tags'][] = $tagId;
        }
        foreach ($user->custom_values as $custom_key => $custom_value) {
            $data['custom_values'][$custom_key] = $custom_value;
        }

        if($crmUserId){
            $response = $this->PUT('/wp-json/fluent-crm/v2/subscribers/'.$crmUserId, $data);
         } else{
            $response = $this->POST('/wp-json/fluent-crm/v2/subscribers', $data);
        }
        if(isset($response['http_code']) ) {
          if($response['http_code'] == '200'){
            if($crmUserId){
              $message = 'Kullanıcı başarıyla güncellendi!';
            } else {
              $message = 'Kullanıcı başarıyla eklendi!';
            }
            return $this->success('1', $message, $response['data']);
          }
          $message = $this->getErrorMessage($response);
          if ($message) {
            return $this->error('0', $message, $response);
          }

          return $this->error('0', json_encode($response, JSON_PRETTY_PRINT));
        }
        return $this->error('0', 'Kullanıcı eklenemedi! Response:'.json_encode($response, JSON_PRETTY_PRINT), $response);
    }
    private function getErrorMessage($response)
    {
        $messages = [];
        if (isset($response['data']['message'])) {
          $messages[] = $response['data']['message'];
        }
        foreach ($response['data'] as $key => $error) {
            if (is_array($error)) {
                foreach ($error as $e) {
                    $messages[] = $e;
                }
            } else {
                $messages[] = $error;
            }
        }
        return implode("\r\n", $messages);
    }
    private function getEndpointUrl($endpoint)
    {
        $this->api_url = rtrim($this->api_url, '/') . '/';
        $endpoint = ltrim($endpoint, '/');
        return $this->api_url . $endpoint;
    }
    private function GET($endpoint, $data)
    {
        $response = Http::withBasicAuth($this->api_username, $this->api_password)
            ->get( $this->getEndpointUrl($endpoint));
        $response_data['data'] = $response->json();
        $response_data['http_code'] = $response->status();
        return $response_data;
    }
    private function POST($endpoint, $data)
    {
        $response = Http::withBasicAuth($this->api_username, $this->api_password)
            ->post( $this->getEndpointUrl($endpoint), $data);
        $response_data['data'] = $response->json();
        $response_data['http_code'] = $response->status();
        return $response_data;
    }
    private function PUT($endpoint, $data)
    {
        $response = Http::withBasicAuth($this->api_username, $this->api_password)
            ->put( $this->getEndpointUrl($endpoint), $data);
        $response_data['data'] = $response->json();
        $response_data['http_code'] = $response->status();
        return $response_data;
    }
    private function success($status, $message = '', $data = []){
        return $this->result($status, $message, 'success',$data);
    }
    private function error($status, $message = '', $data = []){
        return $this->result($status, $message, 'danger',$data);
    }
    private function result($status, $message = '', $class='info', $data = [])
    {
        return [
            'status' => $status,
            'class' => $class,
            'message' => $message,
            'data' => $data
        ];
    }
    private static function getCacheFileContent($filePath, $ttl = 3600) {
      if (file_exists($filePath)) {
        $lastModified = filemtime($filePath);
        if ((time() - $lastModified) < $ttl) {
          return json_decode(file_get_contents($filePath), 1) ;
        }
      }
      return false;
    }
  private static function saveResultToJsonFile($filePath, $data)
  {
    $directory = dirname($filePath);
    if (!is_dir($directory)) {
      mkdir($directory, 0777, true);
    }

    // Diziyi JSON’a dönüştür ve kaydet
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if (file_put_contents($filePath, $json) === false) {
      return false; // Kaydetme başarısız
    }

    return $filePath; // Kaydedilen dosya yolu
  }
}
