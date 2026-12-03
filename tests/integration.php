<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../config/database.php';
require __DIR__.'/../models/Tienda.php';
require __DIR__.'/../models/Titulo.php';
require __DIR__.'/../includes/Validation.php';
require __DIR__.'/../includes/Web.php';
$db=(new Database())->getConnection();
$tiendas=new Tienda($db);$titulos=new Titulo($db);$checks=0;
function check(bool $condition,string $label): void {
    global $checks;
    if(!$condition){throw new RuntimeException('FALLO: '.$label);}
    $checks++;echo "OK: $label\n";
}
function rejects(callable $action,string $label,string $type=InvalidArgumentException::class): void {
    try{$action();}catch(Throwable $e){if($e instanceof $type){check(true,$label);return;}throw $e;}
    throw new RuntimeException('FALLO: no rechazó '.$label);
}
$storeId='Z'.strtoupper(bin2hex(random_bytes(2)));
$storeId=substr($storeId,0,4);
$titleId='Z'.substr(strtoupper(bin2hex(random_bytes(3))),0,5);
if($tiendas->getById($storeId)||$titulos->getById($titleId)){throw new RuntimeException('Colisión de código de prueba, vuelve a ejecutar.');}
$before=[count($tiendas->getAll()),count($titulos->getAll())];
$store=['id_tienda'=>$storeId,'nombre_tienda'=>"Librería O'Neil <script>",'direcc_tienda'=>'Calle 1','ciudad'=>'Santo Domingo','estado'=>'SD','pais'=>'DOM','cod_postal'=>'01101','terminos'=>'Net 30'];
$title=['id_titulo'=>$titleId,'titulo'=>"Manual ' OR 1=1 --",'tipo'=>'programacion','id_pub'=>'0736','precio'=>'0.00','avance'=>'','total_ventas'=>'0','notas'=>'Prueba de integración','fecha_pub'=>'2026-12-03T12:30:00','contrato'=>'1'];
try{
    check(count($titulos->getPublicadores())===3,'Lee editoriales del SQL original');
    check($titulos->getPublicadores()[2]['id_pub']==='0736','Conserva ceros iniciales de la editorial');
    check($tiendas->create($store)===$storeId,'Crea tienda con código de texto');
    check($tiendas->getById($storeId)['nombre_tienda']===$store['nombre_tienda'],'Conserva apóstrofos y caracteres especiales');
    rejects(fn()=>$tiendas->create($store),'Rechaza código duplicado',PDOException::class);
    rejects(fn()=>$tiendas->create(array_replace($store,['nombre_tienda'=>'  '])),'Valida nombre obligatorio');
    rejects(fn()=>$tiendas->update($storeId,array_replace($store,['ciudad'=>str_repeat('a',16)])),'Valida longitud del esquema');
    $store['nombre_tienda']='Tienda modificada';$tiendas->update($storeId,$store);
    check($tiendas->getById($storeId)['nombre_tienda']==='Tienda modificada','Actualiza tienda');
    check($titulos->create($title)===$titleId,'Crea título y relaciona editorial');
    check($titulos->getById($titleId)['id_pub']==='0736','Guarda editorial sin perder ceros');
    check($titulos->getById($titleId)['avance']===null,'Mantiene valores opcionales como NULL');
    check($titulos->getById($titleId)['titulo']===$title['titulo'],'SQL malicioso se guarda como texto');
    rejects(fn()=>$titulos->update($titleId,array_replace($title,['precio'=>'-1'])),'Rechaza precio negativo');
    rejects(fn()=>$titulos->update($titleId,array_replace($title,['id_pub'=>'9999'])),'Rechaza editorial inexistente');
    rejects(fn()=>$titulos->update($titleId,array_replace($title,['fecha_pub'=>'2026-02-30T00:00:00'])),'Rechaza fecha imposible');
    rejects(fn()=>$titulos->update($titleId,array_replace($title,['total_ventas'=>'2.5'])),'Rechaza ventas no enteras');
    rejects(fn()=>$titulos->update($titleId,array_replace($title,['contrato'=>'9'])),'Rechaza contrato inválido');
    rejects(fn()=>$titulos->update($titleId,array_replace($title,['precio'=>['1']])),'Rechaza campos no escalares');
    $title['titulo']='Título actualizado';$title['precio']='125.50';$titulos->update($titleId,$title);
    check($titulos->getById($titleId)['titulo']==='Título actualizado','Actualiza título');
    check((float)$titulos->getById($titleId)['precio']===125.5,'Actualiza precio');
    rejects(fn()=>$tiendas->delete('7066'),'Protege tienda con ventas',DomainException::class);
    rejects(fn()=>$titulos->delete('BU1032'),'Protege título con relaciones',DomainException::class);
    check(Web::escape('<script>')==='&lt;script&gt;','Escapa HTML contra XSS');
    $titulos->delete($titleId);$tiendas->delete($storeId);
    check($titulos->getById($titleId)===null,'Elimina título nuevo');
    check($tiendas->getById($storeId)===null,'Elimina tienda nueva');
    check([count($tiendas->getAll()),count($titulos->getAll())]===$before,'Conserva todos los registros originales');
    echo "\n$checks comprobaciones correctas.\n";
}finally{
    if($titulos->getById($titleId)){$titulos->delete($titleId);}
    if($tiendas->getById($storeId)){$tiendas->delete($storeId);}
}
