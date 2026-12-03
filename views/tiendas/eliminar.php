<?php
declare(strict_types=1);
require __DIR__ . '/../../includes/bootstrap.php';
$active='tiendas';
$model=new Tienda($db);
$pageTitle='Eliminar tienda';
$id=Web::id();$data=$model->getById($id);
if(!$data){http_response_code(404);exit('Registro no encontrado.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 Web::verifyCsrf();
 try{$model->delete($id);Web::redirect('Registro eliminado correctamente.');}
 catch(DomainException $e){$error=$e->getMessage();}
 catch(PDOException $e){$error=Web::databaseError($e);}
}
require __DIR__ . '/../../includes/header.php'; ?>
<section class="card form-card p-4"><h2 class="fs-5">Confirmar eliminación</h2><p class="mt-3">Vas a eliminar <strong><?= Web::escape($data['nombre_tienda']) ?></strong> (<?= Web::escape($id) ?>). Esta acción no se puede deshacer.</p><?php if($error): ?><div class="alert alert-danger" role="alert"><?= Web::escape($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= Web::token() ?>"><div class="form-actions"><button type="submit" class="btn btn-danger">Sí, eliminar</button><a class="btn btn-outline-secondary" href="index.php">Cancelar</a></div></form></section><?php require __DIR__ . '/../../includes/footer.php'; ?>