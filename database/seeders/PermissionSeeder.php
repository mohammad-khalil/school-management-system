<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();


        $attendance = Permission::create(['name' => 'attendance']);
        $subjects = Permission::create(['name' => 'subjects']);
        $quize = Permission::create(['name' => 'quize']);
        $library = Permission::create(['name' => 'library']);
        $all = Permission::create(['name' => 'all']);
        $reports = Permission::create(['name' => 'reports']);

        $teacher = Role::create(['name' => 'teacher']);
        $teacher->givePermissionTo($attendance);
        $teacher->givePermissionTo($subjects);
        $teacher->givePermissionTo($quize);
        $teacher->givePermissionTo($library);

        $student = Role::create(['name' => 'student']);
        $student->givePermissionTo($quize);
        $student->givePermissionTo($library);

        $parent = Role::create(['name' => 'parent']);
   /*      $parent->givePermissionTo('publish articles');
        $parent->givePermissionTo('unpublish articles'); */

        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo($all);
        $admin->givePermissionTo($reports);



        $user = \App\Models\User::where('id',1)->get();$user->assignRole($admin);
        $teacher1 = \App\Models\Teacher::where('id',1)->get();$teacher1->assignRole($teacher);
        $student1 = \App\Models\Student::where('id',1)->get();$student1->assignRole($student);
        $parent1 = \App\Models\Myparent::where('id',1)->get();$parent1->assignRole($parent);

        

    }
}
