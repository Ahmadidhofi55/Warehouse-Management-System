<?php

namespace Database\Seeders;

use App\Models\systemsetting;
use App\Models\system_setting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       systemsetting::factory()->appName('WMS Pro Laravel')->create();
        systemsetting::factory()->logoUrl('/img/logo-wms-pro.png')->create();
        systemsetting::factory()->contactEmail('support@wms-pro.com')->create();
        systemsetting::factory()->companyAddress('Jalan Logistik No. 42, Kota Industri')->create();

        systemsetting::factory()->defaultOrderQuantity(10)->create();
        systemsetting::factory()->featureToggle('Dark Mode', true, 'Enable dark mode for users.')->create();
        systemsetting::factory()->featureToggle('Email Notifications', true, 'Send email notifications for important events.')->create();
        systemsetting::factory()->featureToggle('Advanced Reporting', false, 'Enable the advanced reporting feature.')->create();
        systemsetting::factory()->numeric('inventory_refresh_interval_minutes', 30, 'Inventory data refresh interval on the dashboard (minutes).', 'data')->create();
    }
}
