<?php

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/ApiException.php';


class ReferencesModel
{
    public function getReferences(string $codArt, string $movAlm, string $nroDoc)
    {
        $conn = Database::connection();
        $sql = "";

        $tipo_mov = substr($movAlm, 0, 1);

        $nroDoc = $tipo_mov === 'I' ? $nroDoc : '';

        $sql = "begin :cursor := USF_INFO_VALES_OT_OV_APP(:articulo,:mov,:doc); end;";
        $stmt = oci_parse($conn, $sql);

        $cursor = oci_new_cursor($conn);

        oci_bind_by_name($stmt, ':cursor', $cursor, -1, OCI_B_CURSOR);
        oci_bind_by_name($stmt, ':articulo', $codArt);
        oci_bind_by_name($stmt, ':mov', $movAlm);
        oci_bind_by_name($stmt, ':doc', $nroDoc);

        $data = [];
        Database::execute($stmt);
        oci_execute($cursor);

        if (!empty($cursor)) {
            while ($row = oci_fetch_assoc($cursor)) {

                $data[] = $row;
            }
        }

        if (empty($data)) {
            throw new ApiException('references_not_found', 'No se encontraron referencias para el artículo y movimiento proporcionados', 404);
        }



        oci_free_statement($stmt);
        oci_free_cursor($cursor);

        return $data;
    }


    public function getReferencesProy(string $articulo, string $oc)
    {
        $conn = Database::connection();

        $result = "";

        $sql = "begin :cursor := usf_get_proy_oc(:oc,:art); end;";

        $stmt = OCI_Parse($conn, $sql);

        $cursor = oci_new_cursor($conn);

        Database::bind($stmt, ':cursor', $cursor, -1, OCI_B_CURSOR);
        Database::bind($stmt, ':art', $articulo);
        Database::bind($stmt, ':oc', $oc);



        Database::execute($stmt);
        oci_execute($cursor);

        if (!empty($cursor)) {
            while ($row = oci_fetch_assoc($cursor)) {

                $data[] = $row;
            }
        }

        if (empty($data)) {
            throw new ApiException('oc_info_error', 'No existen ordenes de compra', 404);
        }

        oci_free_statement($stmt);
        oci_free_cursor($cursor);

        return $data;
    }
}
