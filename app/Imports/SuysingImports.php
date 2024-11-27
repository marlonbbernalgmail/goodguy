<?php

namespace App\Imports;


use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Concerns\OnEachRow;

class SuysingImports implements OnEachRow
{
    public function onRow(Row $row)
    {
        $rowData = $row->toArray();

        pre($rowData);

    }
}