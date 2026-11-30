<?php

require_once __DIR__ . '/../models/ArticuloModel.php';

class ArticuloController
{
    private $articuloModel;

    public function __construct()
    {
        $this->articuloModel = new ArticuloModel();
    }

    public function getArtInfo(Request $request)
    {
        $data = $request->getParams();

        $result = $this->articuloModel->getArtInfo($data['codArt']);
        header('Cache-Control: no-store');
        return ['success' => true, 'data' => $result];
    }
}
