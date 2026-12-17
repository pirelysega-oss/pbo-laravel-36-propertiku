<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Inquiry extends Model {
    protected $fillable = ['user_id','property_id','visit_date','message','status'];
    protected $casts = ['visit_date'=>'date'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function property(): BelongsTo { return $this->belongsTo(Property::class); }
}
