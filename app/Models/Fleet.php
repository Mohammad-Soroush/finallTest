namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Fleet extends Model
{
use HasFactory, SoftDeletes;

protected $fillable = ['name', 'manufacture_year', 'image_path'];

// متد جادویی بوت برای مدیریت حذف تصویر هنگام Soft Delete
protected static function booted()
{
static::deleted(function ($fleet) {
if ($fleet->image_path) {
Storage::disk('public')->delete($fleet->image_path);
}
});
}

// متد کمکی برای محاسبه سن ناوگان
public function getAgeAttribute()
{
return date('Y') - $this->manufacture_year;
}

public function routes()
{
return $this->hasMany(Route::class);
}
}
