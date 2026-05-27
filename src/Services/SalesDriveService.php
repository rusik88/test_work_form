<?php
namespace App\Services;

class SalesDriveService {
    private $curl;

    public function __construct() {
        $this->curl = new CurlRequestService();
        $this->curl->setHeaders([
            'X-Api-Key: '.API_SALES_DRIVE_TOKEN,
            'Content-Type: application/json',
            'accept: application/json'
        ]);
    }

    public function createOrder($data) {
        $order_sd_response = [];

        $order_sd_response = $this->curl->post(API_SALES_DRIVE_URL .'handler/', [
            "getResultData" => 1,
            "lName" => isset($data['lName']) ? $data['lName'] : '',
            "fName" => isset($data['fName']) ? $data['fName'] : '',
            "mName" => isset($data['mName']) ? $data['mName'] : '',
            "phone" => isset($data['phone']) ? $data['phone'] : '',
            "products" => [],
            "comment"  => "Заявка створена з форми"
        ]);

        return $order_sd_response;

    }
}