<?php
declare(strict_types=1);
final class Tienda
{
    private PDO $db;
    private string $id_tienda = '';
    private string $nombre_tienda = '';
    private string $direcc_tienda = '';
    private string $ciudad = '';
    private string $estado = '';
    private string $pais = '';
    private string $cod_postal = '';
    private string $terminos = '';
    public function __construct(PDO $db) { $this->db = $db; }
    public function getAll(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas ORDER BY nombre_tienda');
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda=:id');
        $stmt->execute(['id'=>$id]);
        return $stmt->fetch() ?: null;
    }
    private function hydrate(array $data, ?string $id = null): array
    {
        $this->id_tienda = Validation::code(['id_tienda'=>$id ?? ($data['id_tienda']??'')], 'id_tienda', 4, 'Código de tienda');
        $this->nombre_tienda = Validation::text($data,'nombre_tienda',40,'Nombre de la tienda',true);
        $this->direcc_tienda = Validation::text($data,'direcc_tienda',40,'Dirección');
        $this->ciudad = Validation::text($data,'ciudad',15,'Ciudad');
        $this->estado = Validation::text($data,'estado',2,'Estado');
        $this->pais = Validation::text($data,'pais',3,'País');
        $this->cod_postal = Validation::text($data,'cod_postal',5,'Código postal');
        $this->terminos = Validation::text($data,'terminos',6,'Términos');
        return ['id'=>$this->id_tienda,'nombre'=>$this->nombre_tienda,'direccion'=>$this->direcc_tienda,'ciudad'=>$this->ciudad,'estado'=>$this->estado,'pais'=>$this->pais,'postal'=>$this->cod_postal,'terminos'=>$this->terminos];
    }
    public function create(array $data): string
    {
        $params = $this->hydrate($data);
        $stmt = $this->db->prepare('INSERT INTO tiendas (id_tienda,nombre_tienda,direcc_tienda,ciudad,estado,pais,cod_postal,terminos) VALUES (:id,:nombre,:direccion,:ciudad,:estado,:pais,:postal,:terminos)');
        $stmt->execute($params);
        return $this->id_tienda;
    }
    public function update(string $id, array $data): bool
    {
        $params = $this->hydrate($data,$id);
        $stmt = $this->db->prepare('UPDATE tiendas SET nombre_tienda=:nombre,direcc_tienda=:direccion,ciudad=:ciudad,estado=:estado,pais=:pais,cod_postal=:postal,terminos=:terminos WHERE id_tienda=:id');
        return $stmt->execute($params);
    }
    public function delete(string $id): bool
    {
        // El dump original usa MyISAM y no declara claves foráneas.
        foreach (['SELECT 1 FROM ventas WHERE id_tienda=:id LIMIT 1',
                  'SELECT 1 FROM detalle_venta WHERE id_tienda=:id LIMIT 1',
                  'SELECT 1 FROM descuento WHERE id_tienda=:id LIMIT 1'] as $sql) {
            $stmt=$this->db->prepare($sql);$stmt->execute(['id'=>$id]);
            if ($stmt->fetchColumn()) { throw new DomainException('Esta tienda tiene ventas o descuentos vinculados y no se puede eliminar.'); }
        }
        $stmt=$this->db->prepare('DELETE FROM tiendas WHERE id_tienda=:id');
        return $stmt->execute(['id'=>$id]);
    }
}
