<?php

namespace App\Services;

class DilovodService {
    private $curl;

    public function __construct() {
        $this->curl = new CurlRequestService();
        $this->curl->setHeaders([
            'Content-Type: application/json'
        ]);
    }

    public function createOrder($form_data) {
        $client_id = null;

        $client_phone = isset($form_data['client_phone']) ? $form_data['client_phone'] : '';
        $client_phone = str_replace('-', '', $client_phone);
        $client_id = $this->getClientIdByPhone($client_phone);

        if(!$client_id) {
            $client_id = $this->createClient($form_data);
        }

        if($client_id) {
            $order_dilovod = $this->curl->post(API_DILOVOD_URL,
                [
                    "version" => "0.25",
                    "key" => API_DILOVOD_TOKEN,
                    "action" => "saveObject",
                    "params" => [
                        "header" => [
                            "id" => "documents.saleOrder",
                            "person" => $client_id,
                            "firm" => "1100400000001001",
                            "currency" => "1101200000001001",
                            "date" => date('Y-m-d H:i:s'),
                            "state" => "1111500000000005",
                            "taxAccount" => 1,
                            "remark" => isset($form_data['order_comment']) ? $form_data['order_comment'] : ''
                        ]
                    ]
                ]
            );

            if(isset($order_dilovod['error']) && !empty($order_dilovod['error'])) return false;

            if(
                (isset($order_dilovod['response']) && !empty($order_dilovod['response'])) &&
                (isset($order_dilovod['response']['id']) && !empty($order_dilovod['response']['id'])) &&
                (isset($order_dilovod['response']['result']) && $order_dilovod['response']['result'] === 'ok' )
            ) {
                return $order_dilovod['response']['id'];
            }

            return $order_dilovod;
        }

        return false;
    }

    public function createClient($form_data) {
        if(
            isset($form_data['client_phone']) && !empty($form_data['client_phone']) &&
            isset($form_data['client_name']) && !empty($form_data['client_name'])
        ) {
            $details = [
               "phones" => [
                  [
                     "pr" => str_replace('-', '', $form_data['client_phone']),
                     "kind" => "phone"
                  ]
               ],
               "emails" => [
                  [
                     "pr" => "",
                     "kind" => "email"
                  ]
               ],
               "messengers" => [],
               "urls" => [],
               "attributes" => [],
               "notes" => []
            ];

            $data_request = [
                "version" => "0.25",
                "key" => API_DILOVOD_TOKEN,
                "action" => "saveObject",
                "params" => [
                    "header" => [
                        "id" => "catalogs.persons",
                        "state" => "1111500000000005",
                        "name" => [
                            "uk" => $form_data['client_name']
                        ],
                        "parent" => "1100100000001004",
                        "details" => json_encode($details)
                    ]
                ]
            ];

            $client_dilovod = $this->curl->post(API_DILOVOD_URL, $data_request);

            if(isset($client_dilovod['error']) && !empty($client_dilovod['error'])) return false;

            if(
                (isset($client_dilovod['response']) && !empty($client_dilovod['response'])) &&
                (isset($client_dilovod['response']['id']) && !empty($client_dilovod['response']['id'])) &&
                (isset($client_dilovod['response']['result']) && $client_dilovod['response']['result'] === 'ok' )
            ) {
                return $client_dilovod['response']['id'];
            }
        }
        return false;

        /*
         *
         * if(
                (isset($client_dilovod['result']) && $client_dilovod['result'] === 'ok') &&
                (isset($client_dilovod['id']) && !empty($client_dilovod['id']))
            ) {

            }*/
    }

    public function getClientIdByPhone($client_phone) {
        if(!empty($client_phone)) {
            $data_request = [
                "version" => "0.25",
                "key" => API_DILOVOD_TOKEN,
                "action" => "request",
                "params" => [
                    "from" => "catalogs.persons",
                    "fields" => [
                        "id" => "person_id",
                        "phone" => "person_phone"
                    ],
                    "filters" => [
                        [
                            "alias" => "person_phone",
                            "operator" => "=",
                            "value" => $client_phone
                        ]
                    ]
               ]
            ];

            $client_dilovod = $this->curl->post(API_DILOVOD_URL, $data_request);

            if(isset($client_dilovod['error']) && !empty($client_dilovod['error'])) return false;

            if(
                (isset($client_dilovod['response']) && !empty($client_dilovod['response'])) &&
                (isset($client_dilovod['response'][0]) && !empty($client_dilovod['response'][0])) &&
                (isset($client_dilovod['response'][0]['person_id']) && !empty($client_dilovod['response'][0]['person_id']))
            ) {
                return $client_dilovod['response'][0]['person_id'];
            }
        }
        return false;
    }
}