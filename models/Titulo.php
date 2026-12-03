<?php
declare(strict_types=1);
final class Titulo
{
    private PDO $db;
    private string $id_titulo = '';
    private string $titulo = '';
    private string $tipo = '';
    private string $id_pub = '';
    private ?string $precio = null;
    private ?string $avance = null;
    private ?int $total_ventas = null;
    private string $notas = '';
    private string $fecha_pub = '';
    private string $contrato = '0';
    public function __construct(PDO $db) { $this->db=$db; }
    public function getAll(): array
    {
        $stmt=$this->db->prepare('SELECT t.*, p.nombre_pub FROM titulos t LEFT JOIN publicadores p ON p.id_pub=t.id_pub ORDER BY t.id_titulo DESC');
        $stmt->execute();return $stmt->fetchAll();
    }
    public function getById(string $id): ?array
    {
        $stmt=$this->db->prepare('SELECT * FROM titulos WHERE id_titulo=:id');
        $stmt->execute(['id'=>$id]);return $stmt->fetch() ?: null;
    }
    public function getPublicadores(): array
    {
        $stmt=$this->db->prepare('SELECT id_pub,nombre_pub FROM publicadores ORDER BY nombre_pub');
        $stmt->execute();return $stmt->fetchAll();
    }
    private function hydrate(array $data, ?string $id=null): array
    {
        $this->id_titulo=Validation::code(['id_titulo'=>$id ?? ($data['id_titulo']??'')],'id_titulo',6,'Código del título');
        $this->titulo=Validation::text($data,'titulo',60,'Título',true);
        $this->tipo=Validation::text($data,'tipo',15,'Tipo');
        $this->id_pub=Validation::code($data,'id_pub',4,'Editorial');
        $this->precio=Validation::decimal($data,'precio','Precio');
        $this->avance=Validation::decimal($data,'avance','Avance');
        $this->total_ventas=Validation::integer($data,'total_ventas');
        $this->notas=Validation::text($data,'notas',255,'Notas');
        $this->fecha_pub=Validation::date($data);
        $this->contrato=Validation::text($data,'contrato',1,'Contrato',true);
        if (!in_array($this->contrato,['0','1'],true)) { throw new InvalidArgumentException('Selecciona un contrato válido.'); }
        $stmt=$this->db->prepare('SELECT id_pub FROM publicadores WHERE id_pub=:id');
        $stmt->execute(['id'=>$this->id_pub]);
        if (!$stmt->fetch()) { throw new InvalidArgumentException('Selecciona una editorial existente.'); }
        return ['id'=>$this->id_titulo,'titulo'=>$this->titulo,'tipo'=>$this->tipo,'pub'=>$this->id_pub,'precio'=>$this->precio,'avance'=>$this->avance,'ventas'=>$this->total_ventas,'notas'=>$this->notas,'fecha'=>$this->fecha_pub,'contrato'=>$this->contrato];
    }
    public function create(array $data): string
    {
        $params=$this->hydrate($data);
        $stmt=$this->db->prepare('INSERT INTO titulos (id_titulo,titulo,tipo,id_pub,precio,avance,total_ventas,notas,fecha_pub,contrato) VALUES (:id,:titulo,:tipo,:pub,:precio,:avance,:ventas,:notas,:fecha,:contrato)');
        $stmt->execute($params);return $this->id_titulo;
    }
    public function update(string $id,array $data): bool
    {
        $params=$this->hydrate($data,$id);
        $stmt=$this->db->prepare('UPDATE titulos SET titulo=:titulo,tipo=:tipo,id_pub=:pub,precio=:precio,avance=:avance,total_ventas=:ventas,notas=:notas,fecha_pub=:fecha,contrato=:contrato WHERE id_titulo=:id');
        return $stmt->execute($params);
    }
    public function delete(string $id): bool
    {
        foreach (['SELECT 1 FROM detalle_venta WHERE id_titulo=:id LIMIT 1',
                  'SELECT 1 FROM titulo_autor WHERE id_titulo=:id LIMIT 1',
                  'SELECT 1 FROM derechos WHERE id_titulo=:id LIMIT 1'] as $sql) {
            $stmt=$this->db->prepare($sql);$stmt->execute(['id'=>$id]);
            if ($stmt->fetchColumn()) { throw new DomainException('Este título tiene autores, derechos o ventas vinculados y no se puede eliminar.'); }
        }
        $stmt=$this->db->prepare('DELETE FROM titulos WHERE id_titulo=:id');
        return $stmt->execute(['id'=>$id]);
    }
}
