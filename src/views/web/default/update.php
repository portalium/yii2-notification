<?php

use yii\helpers\Html;
use portalium\notification\Module;

/** @var yii\web\View $this */
/** @var portalium\notification\models\Notification $model */
/** @var bool $canChangeReceiver */

$this->title = Module::t('Update Notification: {name}', ['name' => $model->title,]);
$this->params['breadcrumbs'][] = ['label' => Module::t('Notifications'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id_notification]];
$this->params['breadcrumbs'][] = Module::t('Update');
?>

<?= $this->render('_form', [
    'model' => $model,
    'canChangeReceiver' => $canChangeReceiver,
]) ?>
