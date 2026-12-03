<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';
$active='tiendas';
$model=new Tienda($db);
$pageTitle='Editar tienda';
$error='';
$editing=true;
$id=Web::id();
$data=$model->getById($id);
if(!$data){http_response_code(404);exit('Registro no encontrado.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 Web::verifyCsrf();
 $data=array_map(static fn($v)=>is_string($v)?$v:'',$_POST);
 $data['id_tienda']=$id;
 try{$model->update($id,$_POST);Web::redirect('Cambios guardados correctamente.');}
 catch(InvalidArgumentException $e){$error=$e->getMessage();}
 catch(PDOException $e){$error=Web::databaseError($e);}
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
