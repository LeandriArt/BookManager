<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';
$active='titulos';
$model=new Titulo($db);
$pageTitle='Crear título';
$error='';
$editing=false;
$data=['contrato'=>'0','fecha_pub'=>date('Y-m-d').'T00:00'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 Web::verifyCsrf();
 $data=array_map(static fn($v)=>is_string($v)?$v:'',$_POST);
 
 try{$model->create($_POST);Web::redirect('Registro creado correctamente.');}
 catch(InvalidArgumentException $e){$error=$e->getMessage();}
 catch(PDOException $e){$error=Web::databaseError($e);}
}
$publicadores=$model->getPublicadores();
require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../../includes/footer.php';
