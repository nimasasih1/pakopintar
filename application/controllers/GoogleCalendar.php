<?php
defined('BASEPATH') or exit('No direct script access allowed');

class GoogleCalendar extends CI_Controller
{
     public function __construct()
     {
          parent::__construct();
          $this->load->helper('url');
          $this->load->model('admin_model');
          $this->load->model('app_model');
          $this->load->library('upload');
          $this->load->library('email');
          $this->load->library('excel');

          $this->wa           = $this->load->database('portal', TRUE);

          // if (empty($this->session->userdata('sess_userdata_pakopintar'))) {
          // 	redirect(base_url('auth/login'));
          // }
     }
     public function index()
     {
          $this->load->view('google_calendar');
     }

     public function authenticate()
     {
          $client = new Google_Client();
          $client->setAuthConfig(APPPATH . 'config/credentials.json');
          $client->setRedirectUri(base_url('googlecalendar/callback'));
          $client->addScope(Google_Service_Calendar::CALENDAR);

          if (!isset($_GET['code'])) {
               $auth_url = $client->createAuthUrl();
               redirect($auth_url);
          } else {
               $client->authenticate($_GET['code']);
               $this->session->set_userdata('access_token', $client->getAccessToken());
               redirect(base_url('googlecalendar'));
          }

          echo "<hr><br><pre>";
          print_r($client->getAccessToken());
          echo "</pre><br><hr>";
          return false;
     }

     public function callback()
     {
          $client = new Google_Client();
          $client->setAuthConfig(APPPATH . 'config/credentials.json');
          $client->setRedirectUri(base_url('googlecalendar/callback'));

          if (!isset($_GET['code'])) {
               $auth_url = $client->createAuthUrl();
               redirect($auth_url);
          } else {
               $client->authenticate($_GET['code']);
               $this->session->set_userdata('access_token', $client->getAccessToken());
               redirect(base_url('googlecalendar'));
          }
     }

     public function add_event()
     {
          $client = new Google_Client();
          $client->setAuthConfig(APPPATH . 'config/credentials.json');
          $client->setAccessToken($this->session->userdata('access_token'));

          if ($client->isAccessTokenExpired()) {
               redirect(base_url('googlecalendar/authenticate'));
          }

          $service = new Google_Service_Calendar($client);

          $event = new Google_Service_Calendar_Event(array(
               'summary' => 'Google I/O 2024',
               'location' => '800 Howard St., San Francisco, CA 94103',
               'description' => 'A chance to hear more about Google\'s developer products.',
               'start' => array(
                    'dateTime' => '2024-06-28T09:00:00-07:00',
                    'timeZone' => 'America/Los_Angeles',
               ),
               'end' => array(
                    'dateTime' => '2024-06-28T17:00:00-07:00',
                    'timeZone' => 'America/Los_Angeles',
               ),
               'recurrence' => array(
                    'RRULE:FREQ=DAILY;COUNT=2'
               ),
               'attendees' => array(
                    array('email' => 'lpage@example.com'),
                    array('email' => 'sbrin@example.com'),
               ),
               'reminders' => array(
                    'useDefault' => FALSE,
                    'overrides' => array(
                         array('method' => 'email', 'minutes' => 24 * 60),
                         array('method' => 'popup', 'minutes' => 10),
                    ),
               ),
          ));

          $calendarId = 'primary';
          $event = $service->events->insert($calendarId, $event);
          echo 'Event created: ' . $event->htmlLink;
     }
}
