<?php

namespace App\Core\v5\Lib\Database;

use Illuminate\Database\Query\Grammars\SqlServerGrammar;

use Illuminate\Database\Query\Builder;

class SqlServerGrammarPolyfill extends SqlServerGrammar
{
    /**
     * Compile a select query into SQL.
     *
     * @param \Illuminate\Database\Query\Builder $query
     *
     * @return string
     */
    public function compileSelect(Builder $query)
    {
        if (!$query->offset) {
            return parent::compileSelect($query);
        }

        // If an offset is present on the query, we will need to wrap the query in
        // a big "ANSI" offset syntax block. This is very nasty compared to the
        // other database systems but is necessary for implementing features.
        if (is_null($query->columns)) {
            $query->columns = ['*'];
        }

        return $this->compileAnsiOffset(
            $query,
            $this->compileComponents($query)
        );
    }
}