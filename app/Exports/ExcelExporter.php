<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExcelExporter implements FromCollection, WithHeadings
{
    use Exportable;
    protected array $headers;
    protected Collection $data;
    public function __construct(Collection $data, array $headers = [])
    {
        $this->data = $data;
        $this->headers = $headers;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return $this->headers;
    }
}
