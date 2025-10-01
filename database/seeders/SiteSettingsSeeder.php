<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Settings\SiteSetting;

class SiteSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		$settings = SiteSetting::first() ?? new SiteSetting();
		$settings->site_name = 'CheckersGlobal';
		$settings->logo_path = 'images/checkers-logo.webp';
		$settings->favicon_path = 'images/favicon.ico';
		$settings->primary_email = 'info@checkersglobal.com';
		$settings->support_email = 'support@checkersglobal.com';
		$settings->primary_phone = '+905376751453';
		$settings->secondary_phone = '+902122223344';
		$settings->whatsapp = '+905376751453';
		$settings->facebook_url = 'https://facebook.com/checkers';
		$settings->instagram_url = 'https://instagram.com/checkers.taxi';
		$settings->twitter_url = 'https://x.com/checkers';
		$settings->linkedin_url = 'https://linkedin.com/company/checkers';
		$settings->youtube_url = 'https://youtube.com/@checkers_taxi';
		$settings->setTranslations('slogan', [
			'tr' => 'Konfor, hız ve güven.',
			'en' => 'Comfort, speed, and safety.',
			'ru' => 'Комфорт, скорость и безопасность.',
		]);
		$settings->setTranslations('footer_text', [
			'tr' => 'Tüm hakları saklıdır.',
			'en' => 'All rights reserved.',
			'ru' => 'Все права защищены.',
		]);
		$settings->setTranslations('address', [
			'tr' => '63/1 Frunze Cad., Novosibirsk, Rusya, 630112',
			'en' => '63/1 Frunze St., Novosibirsk, Russia, 630112',
			'ru' => 'ул. Фрунзе, 63/1, Новосибирск, Россия, 630112',
		]);
		$settings->map_embed_url = 'https://maps.google.com?q=Novosibirsk';
		$settings->setTranslations('default_meta_title', [
			'tr' => 'Checkers Global - VIP Transfer',
			'en' => 'Checkers Global - VIP Transfer',
			'ru' => 'Checkers Global - VIP Трансфер',
		]);
		$settings->setTranslations('default_meta_description', [
			'tr' => 'Dünya çapında güvenilir VIP transfer hizmetleri.',
			'en' => 'Reliable VIP transfer services worldwide.',
			'ru' => 'Надёжные VIP-трансферы по всему миру.',
		]);
		$settings->setTranslations('default_meta_keywords', [
			'tr' => 'vip transfer, havaalanı transferi, taksi',
			'en' => 'vip transfer, airport transfer, taxi',
			'ru' => 'VIP трансфер, трансфер из аэропорта, такси',
		]);
		$settings->default_meta_image = 'images/checkers-global-vip-taxi-2.webp';
		$settings->save();
    }
}
