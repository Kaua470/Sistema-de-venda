<?php

use api\core\Controller;

class Client extends Controller {

    public function index() {

        $Client = $this->model('Client');

        $data = $Client::findAll();

        $this->view(
            'client/index',
            ['clients' => $data]
        );
    }

    public function edit($id = null) {

        if (is_numeric($id)) {

            $Client = $this->model('Client');

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $Client::updateById($id, $_POST);

                header('Location: ' . BASE_URL . '/client');
                exit;
            }

            $data = $Client::findById($id);

            $this->view(
                'client/edit',
                ['client' => $data]
            );

        } else {

            $this->pageNotFound();

        }
    }

    public function delete($id = null) {

        if (is_numeric($id)) {

            $Client = $this->model('Client');

            $Client::deleteById($id);

            header('Location: ' . BASE_URL . '/client');

        } else {

            $this->pageNotFound();

        }
    }
}