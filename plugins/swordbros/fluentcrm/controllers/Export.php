<?php
namespace Swordbros\FluentCrm\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Db;
use Flash;
use Response;
use Swordbros\Booking\models\BookingRequestModel;
use Swordbros\Event\Controllers\EventType;
use Swordbros\Event\Models\EventCategoryModel;
use Swordbros\Event\Models\EventModel;
use Swordbros\Event\Models\EventTypeModel;
use BlakeJones\MagicForms\Models\Record;
class Export extends Controller {

    public $listConfig = 'config_list.yaml';
    public $listLimit = 15;
    public $timestamp = 0;
    public function __construct()
    {
        parent::__construct();
        BackendMenu::setContext('Swordbros.Event', 'main-menu-item', 'side-menu-item9');
        $this->addCss('/plugins/swordbros/event/assets/css/swordbros.event.css');
        $this->addJs('/plugins/swordbros/event/assets/js/swordbros.event.js');
    }
    public function exportLists(){
        $FluentCrm  = new FluentCrm();
        $lists = $FluentCrm->getLists();
        $this->checkLists($lists);
        return Response::json([
            'status' => '1',
            'message' => 'Lists exported successfully.',
            'data' => $lists
        ]);
    }
    public function exportTags(){
        $FluentCrm  = new FluentCrm();
        $tags = $FluentCrm->getTags();
        $this->checkTags($tags);
        return Response::json([
            'status' => '1',
            'message' => 'Tags exported successfully.',
            'data' => $tags
        ]);
    }
    public function onExportUser(){
        $email = request()->get('email', false);
        if(empty($email)){
            Flash::error('Email is required.');
            return;
        }
        $messages = $this->postUsers(0, ['email' => $email]);
        Flash::success(implode(', ', $messages));
    }
    public function exportUser(){
        $email = request()->get('email', false);
        if(empty($email)){
            return Response::json([
                'status' => '0',
                'message' => 'Email is required.'
            ]);
        }
        $messages = $this->postUsers(0, ['email' => $email]);
        return Response::json( $messages);
    }
    public function exportUsers()
    {
        $offset = request()->get('offset', false);
        if ($offset === false) {
            $offset = $this->getStoredOffset('users');
        } else {
            $offset = (int)$offset;
        }
      $this->postUsers($offset, null);
      $messages[] = 'Offset: '.$offset.' - Next: '.($offset+$this->listLimit). ' - Limit: '.$this->listLimit.' users';
        return Response::json( $messages);
    }
    public function exportNewsletters()
    {
        $offset = request()->get('offset', false);
        if ($offset === false) {
            $offset = $this->getStoredOffset('newsletters');
        } else {
            $offset = (int)$offset;
        }
        $users = [];

        Record::where(['group' => 'newsletter'])
            ->offset($offset)
            ->limit($this->listLimit)
            ->get()
            ->each(function ($record) use (&$users) {
                $record->form_data = $record->form_data ?? '{}';
                $form_data = json_decode($record->form_data);

                if ($form_data && isset($form_data->email) && !empty($form_data->email)) {
                    $user = new \stdClass();
                    $user->email = $form_data->email;
                    $user->first_name = $form_data->first_name ?? $form_data->email;
                    $user->last_name = $form_data->last_name ?? '';
                    $user->phone = $form_data->phone ?? '';

                    $users[] = $user; // 💡 Burası eksikti
                }
            });
        if(empty($users)) {
            $this->resetStoredOffset('newsletters');
            return Response::json([
                'status' => '0',
                'message' => 'No users found to export.'
            ]);
        }
        return $this->exportToCrm($users, 'newsletter');
    }
    private function postUsers($offset = null, $where = null)
    {
      $this->_echo(" Starting process");
        $query = DB::table('users')
          ->select('email', 'first_name', 'last_name', 'phone', DB::raw("'subscribed' as crm_status"))

          ->union(
            DB::table('swordbros_booking_requests')
              ->select('email', 'first_name', 'last_name', 'phone', DB::raw("'subscribed' as crm_status"))
          )

          ->union(
            DB::table('blakejones_magicforms_records')
              ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(form_data, '$.email')) as email")
              ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(form_data, '$.first_name')) as first_name")
              ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(form_data, '$.last_name')) as last_name")
              ->selectRaw("JSON_UNQUOTE(JSON_EXTRACT(form_data, '$.phone')) as phone")
              ->selectRaw("'subscribed' as crm_status"),
          )
          ->orderBy('email', 'asc')
          ->offset($offset)
          ->limit($this->listLimit);

        if($where){
            $query->where($where);
        }

       $users = $query->get();
        if($users->isEmpty()) {
            $this->resetStoredOffset('users');
            return Response::json([
                'status' => '0',
                'message' => 'No users found to export.'
            ]);
        }
      $this->_echo(" Get email list from db..");
        return $this->exportToCrm($users, "");

    }
    private function exportToCrm($users, $contact_type )
    {
        $FluentCrm  = new FluentCrm();
        $messages = [];
        $this->_echo(" Starting export of ".count($users)." users");
        $lists = $FluentCrm->getLists();
        $this->checkLists($lists);
        $this->_echo("Get Api lists..");
        $tags = $FluentCrm->getTags();
        $this->checkTags($tags);
        $this->_echo("Get Api tags..");
        foreach ($users as $user) {
          $this->_echo("Starting a user..");

            $userListsAndTags = $this->getUserListsAndTags($user, $lists, $tags);
          $this->_echo(" Fetched user lists and tags..");
            $user->lists  = $userListsAndTags['lists'];
            $user->tags  = $userListsAndTags['tags'];
            $user->custom_values  = ['contact_type'=>$contact_type];
            $crmUserResult = $FluentCrm->getUser($user->email);
            if($crmUserResult['status'] == '1') {
                //$user->crm_status  = 'pending';
                $result = $FluentCrm->updateUser($user, $crmUserResult['data']['id']);
              $this->_echo("Updated Api user..");
            } else {
                $user->crm_status = 'subscribed';
                $result = $FluentCrm->exportUser($user);
              $this->_echo("Export Api user..");
            }
            if(request()->get('debug')!==null) $messages[] = $user->email.' - '.$result['message'];
        }
      $this->_echo("Finished export of ".count($users)." users");
        return $messages;
    }
    private function getStoredOffset($file = 'offset' )
    {
        $file_path = 'storage/offset-'.$file.'.txt';
        if(is_file($file_path)) {
            $offset = file_get_contents($file_path);
            file_put_contents($file_path, $offset+$this->listLimit);
            return (int)$offset;
        }
        file_put_contents($file_path, 0);
        return 0;
    }
    private function resetStoredOffset($file)
    {
        $file_path = 'storage/offset-'.$file.'.txt';
        file_put_contents($file_path, 0);
    }
    public function testAccount()
    {
        $FluentCrm  = new FluentCrm();
        $result = $FluentCrm->testAccount();
        return Response::json(
            $result
        );
    }

    private function getUserListsAndTags($user, $lists, $tags)
    {
        $listsAndTags = ['lists' => [], 'tags' => []];
        $bookingRequests = BookingRequestModel::select('event_id')->where('email', $user->email)->get();
        if(!$bookingRequests->isEmpty()){
            foreach ($bookingRequests as $bookingRequest) {
                $list = '';
                $tag = '';
                $event = EventModel::find($bookingRequest->event_id);
              if($event && $event->event_category){
                $list = $event->event_category->code;
                if($list){
                  $listsAndTags['lists'][$list] = isset($lists[$list]) ? $lists[$list]['id'] : '';
                }
              }
              if($event && $event->event_type){
                $tag = $event->event_type->code;
                if($tag){
                  $listsAndTags['tags'][$tag] = isset($tags[$tag]) ? $tags[$tag]['id'] : '';
                }
              }
            }
        }
        return $listsAndTags;
    }

    private function checkLists(&$lists)
    {
        EventCategoryModel::all()->each(function($row) use($lists) {
            if(!isset($lists[$row->code])){

                $FluentCrm  = new FluentCrm();
                $result = $FluentCrm->createList($row);

                if($result){
                    $lists[$result['slug']] = $result;
                }
            }
        });
    }
    private function checkTags(&$tags)
    {
        EventTypeModel::all()->each(function($row) use($tags) {
            if(!isset($tags[$row->code])){
                $FluentCrm  = new FluentCrm();
                $result = $FluentCrm->createTag($row);
                if($result){
                    $tags[$result['slug']] = $result;
                }
            }
        });
    }

    function _echo(...$args) {
      if(request()->get('debug') === null) {
        return;
      }
      foreach ($args as $arg) {
        $sure = 0;
        if(!empty($this->timestamp)) $sure = time()- $this->timestamp;
        echo $sure.' sn. '.$arg."\n";
      }
      $this->timestamp = time();
    }
}
