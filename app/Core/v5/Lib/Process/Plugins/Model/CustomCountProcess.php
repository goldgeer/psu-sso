<?php

namespace App\Core\v5\Lib\Process\Plugins\Model;

class CustomCountProcess
{
    protected array $relation;
    public function __construct(?array $relation, array $customs = [])
    {
        $this->relation = $relation ? $this->buildRelation(array_intersect_key($customs, array_flip($relation))) : [];
    }

    protected function buildRelation(array $relations): array
    {
        return array_reduce(array_keys($relations), function ($carry, $key) use ($relations) {
            $value = $relations[$key];
            if (is_string($value)) {
                $carry[] = $value;
            } else {
                if (is_array($value) && isset($value['relation']) && isset($value['function'])) {
                    $carry[$value['relation']] = $value['function'];
                }else{
                    $carry[$key] = $value;
                }
                
            }
            return $carry;
        }, []);
    }
    public function process($data)
    {
        return $data->loadCount($this->relation);
    }
}
