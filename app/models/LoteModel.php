<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/ApiException.php';

class LoteModel
{

public function getFactor(string $tipo_mov)
        {
             $conn= Database::connection();

            if($tipo_mov==='')
            {
                return '1';
            }

            $consulta="SELECT 
            NVL(factor_sldo_total,0)  as COD_FACTOR    
            from articulo_mov_tipo 
            where tipo_mov = :tipo_mov
                and flag_estado = '1' ";

        
            $stmt=Database::prepare($conn,$consulta);
            Database::bind($stmt, ':tipo_mov', $tipo_mov);
            Database::execute($stmt);
            oci_fetch($stmt);
            $fac=OCI_Result($stmt,'COD_FACTOR');


            return $fac;
        }
   

    public function getLotes(string $lote)
    {
       $conn= Database::connection();
        $data = [];

        $sql = "SELECT TEMPLAS.COD_TEMPLA,SUM(TEMPLA_SALDO.SALDO) as saldo FROM TEMPLAS,   
                        TEMPLA_SALDO  
                WHERE ( templas.cod_templa = templa_saldo.cod_templa (+)) and  
                        ( ( TEMPLAS.FLAG_ESTADO = '1' ) and TEMPLAS.cod_templa like :lote ) and TEMPLAS.FEC_PRODUCCION is not null   
                GROUP BY TEMPLAS.COD_TEMPLA ,   
                        TEMPLAS.FEC_PRODUCCION 
                        
                order by TEMPLAS.FEC_PRODUCCION desc";

        $stmt = Database::prepare($conn, $sql);
        $lote="%".$lote."%";
        Database::bind($stmt, ':lote', $lote);
        Database::execute($stmt);

        while ($row = oci_fetch_assoc($stmt)) {
            $data[] = array_map('trim', $row);
        }

        oci_free_statement($stmt);

        if (empty($data)) {
            throw new ApiException('lotes_not_found', 'Lotes no encontrados para el pallet especificado', 404);
        }

        return $data;
    }

    public function getLotexArt(string $articulo, string $almacen, string $lote)
        {
            $conn= Database::connection();
            
    

            $sql="SELECT TEMPLA_SALDO.COD_TEMPLA,
               
                TEMPLA_SALDO.SALDO   
               
                FROM TEMPLA_SALDO  
                WHERE ( TEMPLA_SALDO.COD_ART = :articulo ) AND  
                        ( TEMPLA_SALDO.ALMACEN = :almacen ) AND  
                        (  TEMPLAS.cod_templa like :lote ) AND
                        (TEMPLA_SALDO.SALDO > 0 OR  
                        TEMPLA_SALDO.SALDO_UND2 > 0)";

            $data=[];
            $stmt=Database::prepare($conn,$sql);
            $lote="%".$lote."%";

            Database::bind($stmt,':articulo',$articulo);
            Database::bind($stmt,':almacen',$almacen);
            Database::bind($stmt,':lote',$lote);

            Database::execute($stmt);
            if(empty($stmt))
                throw new ApiException('lotes_not_found', 'Lotes no encontrados para el articulo especificado', 404);
           
                 while ($row = oci_fetch_assoc($stmt)) {
                    $data[] = array_map('trim', $row);
                }

        

            oci_free_statement($stmt);
        
            return $data;

        }


}