<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/ApiException.php';
class ArticuloModel
{
    public function getArtInfo(string $codArt)
    {
        $conn = Database::connection();

        $sql = "SELECT a.cod_art,a.desc_art as descripcion,a.peso_und FROM articulo a WHERE trim(a.cod_art) = :cod_art";

        $stmt = Database::prepare($conn, $sql);

        Database::bind($stmt, ':cod_art', $codArt);

        Database::execute($stmt);

        $data = oci_fetch_assoc($stmt);
        oci_free_statement($stmt);

        if (empty($data)) {
            throw new ApiException('articulos_not_found', 'Articulos no encontrados', 404);
        }

        $data = array_map('trim', $data);
        $data['PESO_UND'] = isset($data['PESO_UND']) && is_numeric($data['PESO_UND']) ? intval($data['PESO_UND']) : 1;

        return $data;
    }
}
