<?php

namespace App\Controllers;

use App\Interfaces\RouteInterface;
use App\Services\DilovodService;
use App\Services\SalesDriveService;

class CrmController extends AbstractController implements RouteInterface {
    private $salesDrivesService;
    private $dilovodService;


    public function __construct() {
        parent::__construct();
        $this->salesDrivesService = new SalesDriveService();
        $this->dilovodService = new DilovodService();
    }

    public function index()
    {
        $this->checkRoute();

        $json_data = [
            "error" => false,
            "message" => "",
            "data" => []
        ];

        $order = [];
        $json_status = 200;

        $form_data = isset($this->post['data']) ? $this->post['data'] : [];

        if(
            (isset($form_data['fio'])) && !empty($form_data['fio']) &&
            (isset($form_data['phone'])) && !empty($form_data['phone'])
        ) {
            $fio_arr = explode(" ", $form_data['fio']);
            $data_sales_drive = [
                "fName" => isset($fio_arr[0]) ? $fio_arr[0] : '',
                "lName" => isset($fio_arr[1]) ? $fio_arr[1] : '',
                "mName" => isset($fio_arr[2]) ? $fio_arr[2] : '',
                "phone" => $form_data['phone']
            ];
            $order_sales_drive = $this->salesDrivesService->createOrder($data_sales_drive);

            if(
                (isset($order_sales_drive['status']) && $order_sales_drive['status'] == 200) &&
                (isset($order_sales_drive['response']) && !empty($order_sales_drive['response'])) &&
                (isset($order_sales_drive['response']['success']) && $order_sales_drive['response']['success']) &&
                (isset($order_sales_drive['response']['data']) && $order_sales_drive['response']['data']) &&
                (isset($order_sales_drive['response']['data']['orderId']) && $order_sales_drive['response']['data']['orderId'])
            ) {
                $order_comment = "Створено заявку в Sales Drive". " №".$order_sales_drive['response']['data']['orderId'];

                $order['order_sales_drives'] = $order_sales_drive['response']['data']['orderId'];

                $data_order = [
                    "client_name" => $form_data['fio'],
                    "client_phone" => $form_data['phone'],
                    "order_comment" => $order_comment
                ];

                $order_dilovod = $this->dilovodService->createOrder($data_order);

                $order['order_dilovod'] = $order_dilovod;

                $json_data['data'] = $order;
            } else {
                if(
                    (isset($order_sales_drive['status']) && $order_sales_drive['status']) &&
                    (isset($order_sales_drive['message']) && $order_sales_drive['message'])
                ) {
                    $json_data['error'] = true;
                    $json_data['message'] = $order_sales_drive['message'];
                } else {
                    $json_data['error'] = true;
                    $json_data['message'] = "Sales Drive return error";
                }
            }

        } else {
            $json_data['error'] = true;
            $json_data['message'] = "Error form validate";
            $json_status = 422;
        }

        $json_data['csrf_token'] = $this->generateCSRFToken();

        $this->json($json_data, $json_status);
    }
}