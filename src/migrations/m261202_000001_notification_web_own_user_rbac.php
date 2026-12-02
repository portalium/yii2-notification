<?php

use yii\db\Migration;

class m261202_000001_notification_web_own_user_rbac extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;
        $role = Yii::$app->setting->getValue('site::user_role');
        $user = (isset($role) && $role != '') ? $auth->getRole($role) : $auth->getRole('user');
        if ($user === null) {
            return true;
        }
        $permissionsName = [
            'notificationWebDefaultIndexOwn',
            'notificationWebDefaultViewOwn',
        ];
        foreach ($permissionsName as $permissionName) {
            $permission = $auth->getPermission($permissionName);
            if ($permission === null || $auth->hasChild($user, $permission)) {
                continue;
            }
            if ($permission->ruleName === null && $auth->getChildren($permissionName) !== []) {
                continue;
            }
            $auth->addChild($user, $permission);
        }
        return true;
    }

    public function safeDown()
    {
        return true;
    }
}
