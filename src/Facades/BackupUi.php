<?php

namespace Salaroca\BackupUi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Salaroca\BackupUi\BackupUi
 */
class BackupUi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Salaroca\BackupUi\BackupUi::class;
    }
}
