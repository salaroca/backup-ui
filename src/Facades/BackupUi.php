<?php

namespace Sergi Sala\BackupUi\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Sergi Sala\BackupUi\BackupUi
 */
class BackupUi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Sergi Sala\BackupUi\BackupUi::class;
    }
}
