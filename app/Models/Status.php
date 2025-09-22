<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'creado_en', 'actualizado',  'nombre', 'descripcion', 'grupo'];
    
 
     // LISTAS BLANCAS PARA API
     protected $allowIncluded = ['Plan', 'Role', 'Category', 'Appointment', 'Users', 'Service', 'Business' ];
     protected $allowFilter = ['id', 'creado_en', 'actualizado',  'nombre', 'descripcion', 'grupo' ];
 
   





    //relacion con plans
    public function plans () 
    {
        return $this->hasmany(Plan::class);
    } 


     //relacion con roles
     public function role () 
     {
         return $this->hasmany(Role::class);
     }


      //relacion con category
      public function category () 
      {
          return $this->hasmany(Category::class);
      }


      //relacion con Appointment
      public function Appointment () 
      {
          return $this->hasmany(Appointment::class);
      }


       //relacion con users
       public function users () 
       {
           return $this->hasmany(Users::class);
       }


        //relacion con services
        public function service () 
        {
            return $this->hasmany(Service::class);
        }


        //relacion con business
        public function business () 
        {
            return $this->hasmany(Business::class);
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
