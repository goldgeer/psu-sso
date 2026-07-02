<?php

namespace App\Core\v5\Lib\Database;

use Illuminate\Database\SqlServerConnection;

class SqlServerConnectionPolyfill extends SqlServerConnection
{
    protected function getDefaultQueryGrammar()
    {
        return $this->withTablePrefix(new SqlServerGrammarPolyfill);
    }
}