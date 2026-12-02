<?php


require_once __DIR__ . '/../models/LoteModel.php';
require_once __DIR__ . '/../core/JwtService.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/ApiException.php';

class LoteController
{
    private LoteModel $loteModel;

    public function __construct()
    {
        $this->loteModel = new LoteModel();
    }

    public function ObtenerLotes(Request $request)
    {
        $data = $request->getParams();

        $factor = $this->loteModel->getFactor($data['tMov'] ?? '');

      if($factor==='1')
        {
 $result = $this->loteModel->getLotes(trim($data['lote']??''));

        }
        else
            {
               $result = $this->loteModel->getLotexArt(trim($data['articulo']??''), trim($data['almacen']??''), trim($data['lote']??'')); 
            }
    
       
        header('Cache-Control: no-store');
        return ['success' => true, 'data' => $result];
    }

}
?>