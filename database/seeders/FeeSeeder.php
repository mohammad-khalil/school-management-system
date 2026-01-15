<?php

namespace Database\Seeders;

use App\Models\Fee;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\FundAccounts;
use App\Models\StudentAccount;
use App\Models\StudentReceipt;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
  /*       DB::table('fee_types')->delete();
        $fee_types = [
            'type'=>  ['en' => 'tuition fee' , 'ar' => 'رسوم دراسية'],
            'type'=>  ['en' => 'Bud fee' , 'ar' => 'رسوم باص'],
            'type'=>  ['en' => 'Books fee' , 'ar' => 'رسوم كتب'],
        ];
        FeeType::create($fee_types);

 */
        DB::table('fee_types')->delete();

        $fee_types = [
            ['en' => 'tuition fee' , 'ar' => 'رسوم دراسية'],
            ['en' => 'Bud fee' , 'ar' => 'رسوم باص'],
            ['en' => 'Books fee' , 'ar' => 'رسوم كتب'],
        ];
        foreach ($fee_types as $ge) {
            FeeType::create(['type' => $ge]);
        }


        DB::table('fees')->delete();
        $fees = [
            ['name'=>  ['en' => 'Tuition Fee for Primary First' , 'ar' => 'رسوم دراسية اول ابتدائي'],
            'type_id' => 1,
            'amount'=> 10000,
            'stage_id'=>'1',  
            'classroom_id'=>'1',
            'description'=>'رسم دراسي اول ابتدائي',
            'year'=>'2024',
            ],
            ['name'=>  ['en' => 'Bus Fee for Primary First' , 'ar' => 'رسوم باص اول ابتدائي'],
            'type_id' => 2,
            'amount'=> 5000,
            'stage_id'=>'1',  
            'classroom_id'=>'1',
            'description'=>'رسم باص اول ابتدائي',
            'year'=>'2024',
            ],
            ['name'=>  ['en' => 'Books Fee for Primary First' , 'ar' => 'رسوم كتب اول ابتدائ'],
            'type_id' => 3,
            'amount'=> 15000,
            'stage_id'=>'1',  
            'classroom_id'=>'1',
            'description'=>'رسم كتب اول ابتدائي',
            'year'=>'2024',
            ]];

            foreach ($fees as $fee) {
                Fee::create($fee);
            }


            DB::table('fee_invoices')->delete();
            $fee_invoices = [
                ['invoice_date'=> '2024-09-18',
                'student_id' => 1,
                'fee_id'=> 1,
                'invoice_amount'=> 5000,
                'description'=>'رسم دراسي اول ابتدائي',
                ],
                ['invoice_date'=> '2024-09-18',
                'student_id' => 1,
                'fee_id'=> 2,
                'invoice_amount'=> 6000,
                'description'=>'رسم باص اول ابتدائي',
                ],
                ['invoice_date'=> '2024-09-18',
                'student_id' => 1,
                'fee_id'=> 3,
                'invoice_amount'=> 3000,
                'description'=>'رسم كتب اول ابتدائي',
                ],
            ];
    
                foreach ($fee_invoices as $fee) {
                    FeeInvoice::create($fee);
                }


        


               /*  DB::table('student_accounts')->delete();
                $student_accounts = [
                    ['date'=> '2024-09-18',
                    'type' => 'invoice',
                    'fee_invoice_id'=>1,  
                    'receipt_id'=> 1,
                    'student_id '=> 1,
                    'debit'=> 10000,
                    'credit'=> 0,
                    'description'=>'رسم دراسي اول ابتدائي',
                    ],
                    ['date'=> '2024-09-18',
                    'type' => 'invoice',
                    'fee_invoice_id'=>2,  
                    'receipt_id'=> 2,
                    'student_id '=> 1,
                    'debit'=> 5000,
                    'credit'=> 0,
                    'description'=>'رسم باص اول ابتدائي',
                    ],
                    ['date'=> '2024-09-18',
                    'type' => 'invoice',
                    'fee_invoice_id'=>3,  
                    'receipt_id'=> 3,
                    'student_id '=> 1,
                    'debit'=> 15000,
                    'credit'=> 0,
                    'description'=>'رسم كتب اول ابتدائي',
                    ],
                ];
        
                    foreach ($student_accounts as $fee) {
                        StudentAccount::create($fee);
                    } */
    }
}
