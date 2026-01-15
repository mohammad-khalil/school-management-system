<?php

namespace App\Http\Livewire;

use App\Models\Bloodtype;
use App\Models\Myparent;
use App\Models\Nationality;
use App\Models\ParentAttachment;
use Flasher\Toastr\Laravel\Facade\Toastr as FacadeToastr;
use GrahamCampbell\ResultType\Success;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Psy\Readline\Hoa\Console;
use Usernotnull\Toast\Toast;
use Yoeunes\Toastr\Toastr;
use Livewire\WithFileUploads;

class AddParent extends Component
{

    use WithFileUploads;
    public $successMessage = '';

    public $catchError,$updateMode = false,$photos,$show_table = true,$Parent_id;
    public $currentStep = 1,

    // Father_INPUTS
    $email, $password,
    $father_name_ar, $father_name_en,
    $father_national_id, $father_passport_id,
    $father_phone, $father_job_ar, $father_job_en,
    $father_nationality_id, $father_bloodtype_id,
    $father_address,

    // Mother_INPUTS
    $mother_name_ar, $mother_name_en,
    $mother_national_id, $mother_passport_id,
    $mother_phone, $mother_job_ar, $mother_job_en,
    $mother_nationality_id, $mother_bloodtype_id,
    $mother_address;

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, [
            'email' => 'required|email',
            'father_national_id' => 'required|string|min:10|max:10|regex:/[0-9]{9}/',
            'father_passport_id' => 'min:10|max:10',
            'father_phone' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'mother_national_id' => 'required|string|min:10|max:10|regex:/[0-9]{9}/',
            'mother_passport_id' => 'min:10|max:10',
            'mother_phone' => 'regex:/^([0-9\s\-\+\(\)]*)$/|min:10'
        ]);
    }
 



public function render()
{
    return view('livewire.add-parent', [
        'Nationalities' => Nationality::all(),
        'Type_Bloods' => Bloodtype::all(),
        'my_parents' => Myparent::all(),

    ]);

}

public function showformadd(){
    $this->show_table = false;
}

public function edit($id)
{
    $this->show_table = false;
    $this->updateMode = true;
    $My_Parent = MyParent::where('id',$id)->first();
    $this->Parent_id = $id;
    $this->email = $My_Parent->email;
    $this->password = $My_Parent->password;
    $this->father_name_ar = $My_Parent->getTranslation('father_name', 'ar');
    $this->father_name_en = $My_Parent->getTranslation('father_name', 'en');
    $this->father_job_ar = $My_Parent->getTranslation('father_job', 'ar');;
    $this->father_job_en = $My_Parent->getTranslation('father_job', 'en');
    $this->father_national_id =$My_Parent->father_national_id;
    $this->father_passport_id = $My_Parent->father_passport_id;
    $this->father_phone = $My_Parent->father_phone;
    $this->father_nationality_id = $My_Parent->father_nationality_id;
    $this->father_bloodtype_id = $My_Parent->father_bloodtype_id;
    $this->father_address =$My_Parent->father_address;

    $this->mother_name_ar = $My_Parent->getTranslation('mother_name', 'ar');
    $this->mother_name_en = $My_Parent->getTranslation('mother_name', 'en');
    $this->mother_job_ar = $My_Parent->getTranslation('mother_job', 'ar');;
    $this->mother_job_en = $My_Parent->getTranslation('mother_job', 'en');
    $this->mother_national_id =$My_Parent->mother_national_id;
    $this->mother_passport_id = $My_Parent->mother_passport_id;
    $this->mother_phone = $My_Parent->mother_phone;
    $this->mother_nationality_id = $My_Parent->mother_nationality_id;
    $this->mother_bloodtype_id = $My_Parent->mother_bloodtype_id;
    $this->mother_address =$My_Parent->mother_address;
}

public function firstStepSubmit_edit()
{
    $this->updateMode = true;
    $this->currentStep = 2;

}

//secondStepSubmit_edit
public function secondStepSubmit_edit()
{
    $this->updateMode = true;
    $this->currentStep = 3;

}

public function delete($id){
    Myparent::findOrFail($id)->delete();
    return redirect()->to('/add_parent');
}

//firstStepSubmit
public function firstStepSubmit()
{
    $this->validate([
        'email' => 'required|unique:my_parents,Email,'.$this->id,
        'password' => 'required',
        'father_name_ar' => 'required',
        'father_name_en' => 'required',
        'father_job_ar' => 'required',
        'father_job_en' => 'required',
        'father_national_id' => 'required|unique:my_parents,father_national_id,' . $this->id,
        'father_passport_id' => 'required|unique:my_parents,father_passport_id,' . $this->id,
        'father_phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
        'father_nationality_id' => 'required',
        'father_bloodtype_id' => 'required',
        'father_address' => 'required'
    ]);

    $this->currentStep = 2;
}

//secondStepSubmit
public function secondStepSubmit()
{
    $this->validate([
        'mother_name_ar' => 'required',
        'mother_name_en' => 'required',
        'mother_national_id' => 'required|unique:my_parents,mother_national_id,' . $this->id,
        'mother_passport_id' => 'required|unique:my_parents,mother_passport_id,' . $this->id,
        'mother_phone' => 'required',
        'mother_job_ar' => 'required',
        'mother_job_en' => 'required',
        'mother_nationality_id' => 'required',
        'mother_bloodtype_id' => 'required',
        'mother_address' => 'required',
    ]);

    $this->currentStep = 3;
}


public function submitForm(){
     
      
        Myparent::create([
        // Father_INPUTS
        'email' => $this->email,
        'password' => $this->password,
        'father_name' => ['en' => $this->father_name_en, 'ar' => $this->father_name_ar],
        'father_national_id' => $this->father_national_id,
        'father_passport_id' => $this->father_passport_id,
        'father_phone' => $this->father_phone,
        'father_job' => ['en' => $this->father_job_en, 'ar' => $this->father_job_ar],
        'father_nationality_id' => $this->father_nationality_id,
        'father_bloodtype_id' =>  $this->father_bloodtype_id,
        'father_address' => $this->father_address,

        // Mother_INPUTS
        'mother_name' => ['en' => $this->mother_name_en, 'ar' => $this->mother_name_ar],
        'mother_national_id' => $this->mother_national_id,
        'mother_passport_id' => $this->mother_passport_id,
        'mother_phone' => $this->mother_phone,
        'mother_job' => ['en' => $this->mother_job_en, 'ar' => $this->mother_job_ar],
        'mother_nationality_id' => $this->mother_nationality_id,
        'mother_bloodtype_id' => $this->mother_bloodtype_id,
        'mother_address' => $this->mother_address
        ]);

        if (!empty($this->photos)){
            foreach ($this->photos as $photo) {
                $photo->storeAs($this->father_national_id, $photo->getClientOriginalName(), $disk = 'parent_attachments');
                ParentAttachment::create([
                    'file_name' => $photo->getClientOriginalName(),
                    'parent_id' => Myparent::latest()->first()->id,
                ]);
            }
        }
       
        $this->successMessage = trans('messages.insert');
        
        $this->clearForm();
        $this->currentStep = 1;



}


public function submitForm_edit(){

    if ($this->Parent_id){
        $parent = Myparent::find($this->Parent_id);
        $parent->update([
            'email' => $this->email,
            'password' => $this->password,
            'father_name' => ['en' => $this->father_name_en, 'ar' => $this->father_name_ar],
            'father_national_id' => $this->father_national_id,
            'father_passport_id' => $this->father_passport_id,
            'father_phone' => $this->father_phone,
            'father_job' => ['en' => $this->father_job_en, 'ar' => $this->father_job_ar],
            'father_nationality_id' => $this->father_nationality_id,
            'father_bloodtype_id' =>  $this->father_bloodtype_id,
            'father_address' => $this->father_address,
    
            // Mother_INPUTS
            'mother_name' => ['en' => $this->mother_name_en, 'ar' => $this->mother_name_ar],
            'mother_national_id' => $this->mother_national_id,
            'mother_passport_id' => $this->mother_passport_id,
            'mother_phone' => $this->mother_phone,
            'mother_job' => ['en' => $this->mother_job_en, 'ar' => $this->mother_job_ar],
            'mother_nationality_id' => $this->mother_nationality_id,
            'mother_bloodtype_id' => $this->mother_bloodtype_id,
            'mother_address' => $this->mother_address

        ]);

    }

    return redirect()->to('/add_parent');
}

public function deleteP($id){
    Myparent::findOrFail($id)->delete();
    return redirect()->to('/add_parent');
}
//clearForm
public function clearForm()
{
    $this->email = '';
    $this->password = '';
    $this->father_name_en = '';
    $this->father_name_ar = '';
    $this->father_job_en = '';
    $this->father_job_ar = '';
    $this->father_national_id ='';
    $this->father_passport_id = '';
    $this->father_phone = '';
    $this->father_nationality_id = '';
    $this->father_bloodtype_id = '';
    $this->father_address ='';


    $this->mother_name_ar = '';
    $this->mother_name_en = '';
    $this->mother_job_ar = '';
    $this->mother_job_en = '';
    $this->mother_national_id ='';
    $this->mother_passport_id = '';
    $this->mother_phone = '';
    $this->mother_nationality_id = '';
    $this->mother_bloodtype_id = '';
    $this->mother_address ='';
    

}

//back
public function back($step)
{
    $this->currentStep = $step;
}


}
