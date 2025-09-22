<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;


    protected $fillable = [
        'creado_en', 'actualizado', 'nombre', 'direccion', 'telefono', 'grupo'];
    
 
     // LISTAS BLANCAS PARA API
     protected $allowIncluded = ['Appointment', 'Custmization', 'User'];
     protected $allowFilter = ['id',  'creado_en', 'actualizado', 'nombre', 'direccion', 'telefono', 'grupo'];
 


    
      //relacion con appointment
      public function appointment() 
      {
          return $this->hasMany(Appointment::class);
      }



         //relacion con customizations
         public function custmization() 
         {
             return $this->hasMany(Custmization::class);
         }


          //relacion con users
     public function users () 
     {
         return $this->hasMany(User::class);
     }


       //relacion con status
    public function status () 
    {
        return $this->belongsTo(Status::class);
    }

    //relacion con agenda
    public function user () 
    {
        return $this->HasMany(Agenda::class);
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
