<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
       'creado_en', 'actualizado', 'nombres', 'apellidos', 'email', 'fecha_nacimiento', 'genero','password', 'tipo_idetinficacion', 'identificacion', 'celular', 'direccion', 'terminos_co'];
   

    // LISTAS BLANCAS PARA API
    protected $allowIncluded = ['Status', 'Service', 'Appointment', 'Business', 'Business'. 'Role'];
    protected $allowFilter = ['id',  'creado_en', 'actualizado', 'nombres', 'apellidos', 'email', 'fecha_nacimiento', 'genero','password', 'tipo_idetinficacion', 'identificacion', 'celular', 'direccion', 'terminos_co',];



      //relacion con status
      public function status () 
      {
          return $this->belongsTo(Status::class);
      }


      //relacion con services
      public function service () 
      {
          return $this->hasmany(Service::class);
      }


       //relacion con appointments
       public function appointments () 
       {
           return $this->hasmany(Appointment::class);
       }


        //relacion con bussiness
        public function bussiness () 
        {
            return $this->belongsTo(Business::class);
        }


        //relacion con role
     public function role () 
     {
         return $this->belongsTo(Role::class);
     }


     
        //relacion con angendas
        public function agenda () 
        {
            return $this->hasMany(Agenda::class);
        }
   




     // SCOPES PARA API
    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) {
            return;
        }
        
        $relations = explode(',', request('included'));
        $allowIncluded = collect($this->allowIncluded);
        
        foreach ($relations as $key => $relationship) {
            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }
        
        $query->with($relations);
    }
    
    public function scopeFilter(Builder $query)
    {
        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }
        
        $filters = request('filter');
        $allowFilter = collect($this->allowFilter);
        
        foreach ($filters as $filter => $value) {
            if ($allowFilter->contains($filter)) {
                $query->where($filter, 'LIKE', '%' . $value . '%');
            }
        }
    }
    
    
}









