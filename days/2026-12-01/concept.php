// File: app/Http/Livewire/FaultInjection.php

namespace App\Http\Livewire;

use Illuminate\Foundation LivewireComponent;
use Illuminate\Support\Facades\Validator;

class FaultInjection extends LivewireComponent
{
    public $name;
    public $email;

    protected $rules = [
        'name' => 'required',
        'email' => 'required|email',
    ];

    public function validate()
    {
        return Validator::make($this->all(), $this->rules)->validate();
    }

    public function render()
    {
        return view('livewire.fault-injection');
    }
}