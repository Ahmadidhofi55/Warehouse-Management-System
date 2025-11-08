<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = ['setting_key', 'setting_value', 'description', 'setting_group'];

    protected $table = 'system_settings';

    public function getValueAttribute()
    {
        $type = static::determineTypeByKey($this->setting_key);

        switch ($type) {
            case 'boolean':
                return (bool) $this->attributes['setting_value'];
            case 'number':
                return (int) $this->attributes['setting_value'];
            default:
                return $this->attributes['setting_value'];
        }
    }

    public function setValueAttribute($value)
    {
        $type = static::determineTypeByKey($this->setting_key);

        switch ($type) {
            case 'boolean':
                $this->attributes['setting_value'] = $value ? '1' : '0';
                break;
            case 'number':
                $this->attributes['setting_value'] = (string) $value;
                break;
            default:
                $this->attributes['setting_value'] = $value;
                break;
        }
    }

    public static function determineTypeByKey($key)
    {
        $types = [
            'logo_url' => 'url',
            'contact_email' => 'email',
            'company_address' => 'textarea',
            'default_order_quantity' => 'number',
            'inventory_refresh_interval_minutes' => 'number',
            'feature_dark_mode' => 'boolean',
            'feature_email_notifications' => 'boolean',
            'feature_advanced_reporting' => 'boolean',
        ];

        return $types[$key] ?? 'text';
    }

    public function getKeyAttribute()
    {
        return $this->setting_key;
    }

    public function getGroupAttribute()
    {
        return $this->setting_group;
    }
}
