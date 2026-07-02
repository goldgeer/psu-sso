<?php

namespace App\Console\Commands;

use App\Domains\Management\Models\Staff;
use App\Imports\ExcelImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportStaffFromExcelCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'staff:import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $imm = (new ExcelImporter)->toArray(storage_path("app/storage/staff.csv"));

        foreach ($imm[0] as $staff) {

            Staff::query()->updateOrCreate(
                [
                    "id" => $staff['staffid'],
                ],
                [
                    'title' => $staff['titlenamethai'],
                    'first_name' => $staff['staffnamethai'],
                    'last_name' => $staff['staffsnamethai'],
                    'graduate_name_thai' => $staff['gradnamethai'],
                    'username' => $staff['username'],
                    'position' => $staff['posnamethai'],
                    'department' => $staff['deptnamethai'],
                    'unit' => $staff['unitnamethai'],
                    'academic_thai' => $staff['posshortthai'],
                    'academic_eng' => $staff['posshorteng'],
                    'unit_id' => $staff['unitid'],
                    'sect_id' => $staff['sectid'],
                    'dept_id' => $staff['deptid'],
                    'fac_id' => $staff['facid'],
                ]
            );
        }
        //dd($imm[0][0]);
        return 0;
    }
}
