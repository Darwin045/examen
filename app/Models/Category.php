<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;


    protected $fillable = [
        'creado_en', 'actualizado', 'nombre', 'abreviation', 'descripcion', 'grupo'];
    
 
     // LISTAS BLANCAS PARA API
     protected $allowIncluded = ['Status', 'Service'];
     protected $allowFilter = ['id',  'creado_en', 'actualizado', 'nombre', 'abreviation', 'descripcion', 'grupo'];
 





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
