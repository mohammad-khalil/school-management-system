<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Fee;
use App\Models\Gender;
use App\Models\Myparent;
use App\Models\QuestionTypes;
use App\Models\Quizze;
use App\Models\Stage;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class initSeerder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('stages')->delete();

        $stages = [
            
            ['en'=> 'Primary Stage', 'ar'=> 'المرحلة الابتدائية'],
            ['en'=> 'Preparing Stage', 'ar'=> 'المرحلة الاعدادية'],
            ['en'=> 'Secondary Stage', 'ar'=> 'المرحلة الثانوية'],
        ];
        foreach ($stages as $ge) {
            Stage::create(['stage_name' => $ge,'stage_note' => 'created by admin']);
        }

        DB::table('classrooms')->delete();

        $classrooms = [
            ['en'=> 'First Class', 'ar'=> 'الصف الأول'],
            ['en'=> 'Second Class', 'ar'=> 'الصف الثاني'],
            ['en'=> 'Third Class', 'ar'=> 'الصف الثالث'],
            ['en'=> 'Forth Class', 'ar'=> 'الصف الرابع'],
            ['en'=> 'Fifth Class', 'ar'=> 'الصف الخامس'],
            ['en'=> 'Sixth Class', 'ar'=> 'الصف السادس'],

        ];
        foreach ($classrooms as $ge) {
            Classroom::create(['classroom_name' => $ge,'stage_id' => '1']);
        }

       

        DB::table('my_parents')->delete();

        $my_parents = [
            'father_name'=>  ['en' => 'ahmad ali' , 'ar' => 'احمد علي'],
            'father_job'=>  ['en' => 'doctor' , 'ar' => 'طبيب'],
            'mother_name'=> ['en' => 'fatema ali' , 'ar' => 'فاطمة علي'],
            'mother_job'=>  ['en' => 'nurse' , 'ar' => 'ممرضة'],

            'email' =>'ahmadali@gmail.com',
            'password'=>'123456789',
            'father_national_id'=>'0000000000',
            'father_passport_id'=>'0000000000',
            'father_phone'=>'0000000000',
            'father_nationality_id'=>'15',
            'father_bloodtype_id'=>'1',
            'father_address'=>'australia',
            'mother_national_id'=>'0000000000',
            'mother_passport_id'=>'0000000000',
            'mother_phone'=>'0000000000',
            'mother_nationality_id'=>'15',
            'mother_bloodtype_id'=>'1',
            'mother_address'=>'australia',
        ];
        Myparent::create($my_parents);

        DB::table('students')->delete();

        $students = [
            'name'=>  ['en' => 'ahmad ali' , 'ar' => 'احمد علي'],

            'email' =>'mohammadali@gmail.com',
            'password'=>Hash::make('123456789'),
            'academic_year'=>'2024',
            'birth_date'=>'1995-01-29',
            'gender_id'=>'1',
            'nationality_id'=>'15',
            'blood_id'=>'1',
            'stage_id'=>'1',
            'classroom_id'=>'1',
            'parent_id'=>'1',
        ];
        Student::create($students);


        DB::table('teachers')->delete();

        $teachers = [
            ['name'=>  ['en' => 'ghassan yousef' , 'ar' => 'غسان يوسف'],

            'email' =>'ghassan yousef@gmail.com',
            'password'=>Hash::make('123456789'),
            'specialization_id'=>'9',  
            'gender_id'=>'1',
            'joining_date'=>'2012-09-12',
            'address'=>'Syria',],

            ['name'=>  ['en' => 'hashem azziz' , 'ar' => 'هاشم عزيز'],

            'email' =>'hashemazziz@gmail.com',
            'password'=>Hash::make('123456789'),
            'specialization_id'=>'10',  
            'gender_id'=>'1',
            'joining_date'=>'2022-09-12',
            'address'=>'Syria',],
        ];

        foreach ($teachers as $t) {
            Teacher::create($t); 
        }
        



        
        DB::table('question_types')->delete();

        $question_types = [
           [ 'name'=>  ['en' => 'written' , 'ar' => 'تحريري'],
            'type'=> 1], 
           [ 'name'=>  ['en' => 'multi choice' , 'ar' => 'مؤتمت'],
            'type'=> 2],
           [ 'name'=>  ['en' => 'matching' , 'ar' => 'توصيل'],
           'type'=> 3],
        ];
        foreach ($question_types as $qt) {
            QuestionTypes::create($qt); 
        }

        DB::table('subjects')->delete();

        $subjects = [
           [ 'name'=>  ['en' => 'computer' , 'ar' => 'حاسوب'],
            'stage_id'=> '1',
            'classroom_id'=>'1',
            'teacher_id'=>'1',
        ], 
        [ 'name'=>  ['en' => 'math' , 'ar' => 'رياضيات'],
        'stage_id'=> '1',
        'classroom_id'=>'1',
        'teacher_id'=>'2',
       ], 
       
        ];
        foreach ($subjects as $s) {
            Subject::create($s); 
        }
        

        
        DB::table('quizzes')->delete();

        $quizzes = [
           [ 'name'=>  ['en' => 'computer test primary first' , 'ar' => 'اختبار حاسوب للصف الأول الابتدائي'],
            'subject_id'=> '1',
            'teacher_id'=>'1',
            'academic_year'=>'2024',
        ], 
      
       
        ];
        foreach ($quizzes as $q) {
            Quizze::create($q); 
        }


        
    }
}
