<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;


    protected $fillable = [
        'creado_en', 'actualizado', 'nota', 'fecha', 'fecha_fin', 'tiempo_estimado', 'descripcion_cancel'];
    
 
     // LISTAS BLANCAS PARA API
     protected $allowIncluded = ['Status', 'User', 'Business', 'Service'];
     protected $allowFilter = ['id', 'creado_en', 'actualizado', 'nota', 'fecha', 'fecha_fin', 'tiempo_estimado', 'descripcion_cancel' ];
 



      //relacion con status
      public function status () 
      {
          return $this->belongsTo(Status::class);
      }


       //relacion con users
       public function users () 
       {
           return $this->belongsTo(User::class);
       }


       //relacion con Bussiness
       public function business() 
       {
           return $this->belongsTo(Business::class);
       }


       //relacion con service
     public function service () 
     {
         return $this->belongsTo(Service::class);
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
