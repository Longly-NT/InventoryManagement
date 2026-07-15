<?php
return [
 'defaults'=>['guard'=>env('AUTH_GUARD','web'),'passwords'=>env('AUTH_PASSWORD_BROKER','admins')],
 'guards'=>['web'=>['driver'=>'session','provider'=>'admins']],
 'providers'=>['admins'=>['driver'=>'eloquent','model'=>App\Models\Admin::class]],
 'passwords'=>['admins'=>['provider'=>'admins','table'=>'password_reset_tokens','expire'=>60,'throttle'=>60]],
 'password_timeout'=>10800,
];
