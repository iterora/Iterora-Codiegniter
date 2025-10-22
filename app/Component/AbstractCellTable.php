<?php

namespace App\Component;

abstract class AbstractCellTable implements CustomCellTable
{
    protected string $fieldName;

    public function getFieldName(): string
    {
        return $this->fieldName;
    }
}