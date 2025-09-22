<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;



    protected $fillable = [
        'creado_en', 'actualizado', 'abreviation', 'nombre', 'descripcion', 'tiempo_esti', 'precio', 'orden_visualizacion', 'recomendaciones', 'requiere_cita'];
    
 
     // LISTAS BLANCAS PARA API
     protected $allowIncluded = ['Status', 'Category', 'User', 'Appointment'];
     protected $allowFilter = ['id', 'creado_en', 'actualizado', 'abreviation', 'nombre', 'descripcion', 'tiempo_esti', 'precio', 'orden_visualizacion', 'recomendaciones', 'requiere_cita'];
 





     //relacion con status
     public function status () 
     {
         return $this->belongsTo(Status::class);
     }


     //relacion con categorys
    public function categories () 
    {
        return $this->belongsTo(Category::class);
    }


     //relacion con users
     public function users () 
     {
         return $this->belongsTo(User::class);
     }


     //relacion con appointment
     public function appointment() 
     {
         return $this->hasmany(Appointment::class);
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
