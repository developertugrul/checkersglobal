<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CMS\Page;
use App\Models\CMS\PageDetail;
use Illuminate\Support\Facades\Lang;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		$locales = ['tr','en','ru'];

        $page = Page::where('slug', 'home')->first();
        if (!$page) {
            $page = new Page();
            $page->slug = 'home';
            $page->is_published = true;
        }

        $page->setTranslations('title', [
            'tr' => Lang::get('frontend.unmatched_travel_experience', [], 'tr'),
            'en' => Lang::get('frontend.unmatched_travel_experience', [], 'en'),
            'ru' => Lang::get('frontend.unmatched_travel_experience', [], 'ru'),
        ]);
        $page->setTranslations('excerpt', [
            'tr' => Lang::get('frontend.intro_section_description', [], 'tr'),
            'en' => Lang::get('frontend.intro_section_description', [], 'en'),
            'ru' => Lang::get('frontend.intro_section_description', [], 'ru'),
        ]);
		$page->save();

		// Hero background image as media on a hero block
		$hero = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'hero']);
		$hero->position = 0;
		$hero->is_active = true;
		$hero->setTranslations('title', [
			'tr' => 'Eşsiz Seyahat Deneyimi',
			'en' => 'Unmatched Travel Experience',
			'ru' => 'Непревзойдённый опыт путешествий',
		]);
		$hero->setTranslations('content', [
			'tr' => 'Havaalanı transferi, şehirler arası yolculuk, grup seyahati',
			'en' => 'Airport transfer, city-to-city rides, group travel',
			'ru' => 'Трансфер из аэропорта, поездки между городами, групповые поездки',
		]);
        $hero->setTranslations('media', [
            'tr' => 'images/checkers-global-vip-taxi-2.webp',
            'en' => 'images/checkers-global-vip-taxi-2.webp',
            'ru' => 'images/checkers-global-vip-taxi-2.webp',
        ]);
		$hero->save();

        // Hero badges
        $badges = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'hero_badges']);
        $badges->position = 1;
        $badges->is_active = true;
        $badges->setTranslations('content', [
            'tr' => ['Havalimanı transferi','Şehirler arası sürüşler','Grup seyahati'],
            'en' => ['Airport transfer','City-to-city rides','Group travel'],
            'ru' => ['Трансфер из аэропорта','Поездки между городами','Групповые поездки'],
        ]);
        $badges->save();

		// What makes us cards
		$cards = [
			['key' => 'card_private', 'title' => ['tr'=>'Sadece Özel Sürüşler','en'=>'Private rides only','ru'=>'Только частные поездки'], 'desc' => ['tr'=>'Paylaşımlı servis yok','en'=>'No shared shuttles','ru'=>'Без совмещённых шаттлов'], 'img' => 'images/taxi.svg', 'pos' => 1],
			['key' => 'card_meet', 'title' => ['tr'=>'Karşılama Dahil','en'=>'Meet & greet included','ru'=>'Встреча включена'], 'desc' => ['tr'=>'Varışta isim tabelası ile bekler','en'=>'Driver waits with name sign','ru'=>'Водитель ждёт с табличкой'], 'img' => 'images/taxi-meeting.jpg', 'pos' => 2],
			['key' => 'card_fixed', 'title' => ['tr'=>'Sabit Fiyatlar','en'=>'Fixed upfront prices','ru'=>'Фиксированные цены'], 'desc' => ['tr'=>'Gizli ücret yok','en'=>'No hidden fees','ru'=>'Без скрытых платежей'], 'img' => 'images/lock.svg', 'pos' => 3],
			['key' => 'card_invoice', 'title' => ['tr'=>'Her Yolculukta Fatura','en'=>'Invoices for every trip','ru'=>'Счета за каждую поездку'], 'desc' => ['tr'=>'İş seyahatleri için ideal','en'=>'Perfect for business travel','ru'=>'Идеально для бизнеса'], 'img' => 'images/invoice.jpg', 'pos' => 4],
			['key' => 'card_world', 'title' => ['tr'=>'100+ Ülkede Hizmet','en'=>'Service in 100+ countries','ru'=>'Сервис в 100+ странах'], 'desc' => ['tr'=>'Dünya çapında aynı standart','en'=>'Same standard worldwide','ru'=>'Единые стандарты'], 'img' => 'images/earth.svg', 'pos' => 5],
			['key' => 'card_delay', 'title' => ['tr'=>'Uçuş Gecikme Esnekliği','en'=>'Flight delay buffer','ru'=>'Буфер задержки рейса'], 'desc' => ['tr'=>'Ekstra ücret yok','en'=>'No extra cost','ru'=>'Без доплат'], 'img' => 'images/clock.jpg', 'pos' => 6],
		];
		foreach ($cards as $c) {
			$detail = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => $c['key']]);
			$detail->position = $c['pos'];
			$detail->is_active = true;
			$detail->setTranslations('title', $c['title']);
			$detail->setTranslations('content', $c['desc']);
            $detail->setTranslations('media', [
                'tr' => $c['img'],
                'en' => $c['img'],
                'ru' => $c['img'],
            ]);
			$detail->save();
		}

		// Partnership banners
		$partnerAgency = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'partner_agency']);
		$partnerAgency->position = 20;
		$partnerAgency->is_active = true;
		$partnerAgency->setTranslations('title', ['tr'=>'Ajanslar için','en'=>'For agencies','ru'=>'Для агентств']);
		$partnerAgency->setTranslations('content', ['tr'=>'Müşterilerinizi kapıda kaybetmeyin','en'=>'Stop losing clients at the curb','ru'=>'Больше не теряйте клиентов у выхода']);
        $partnerAgency->setTranslations('media', ['tr'=>'images/agency-partner.jpg','en'=>'images/agency-partner.jpg','ru'=>'images/agency-partner.jpg']);
		$partnerAgency->save();

		$partnerDriver = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'partner_driver']);
		$partnerDriver->position = 21;
		$partnerDriver->is_active = true;
		$partnerDriver->setTranslations('title', ['tr'=>'Sürücüler için','en'=>'For drivers','ru'=>'Для водителей']);
		$partnerDriver->setTranslations('content', ['tr'=>'Boş kilometre ve tahsilat derdi yok','en'=>'No more empty miles or chasing payments','ru'=>'Больше никаких пустых пробегов и погонь за оплатой']);
        $partnerDriver->setTranslations('media', ['tr'=>'images/taxi-partner.jpg','en'=>'images/taxi-partner.jpg','ru'=>'images/taxi-partner.jpg']);
		$partnerDriver->save();

		// Contact blocks
		$contact1 = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'contact_support']);
		$contact1->position = 30;
		$contact1->is_active = true;
		$contact1->setTranslations('title', ['tr'=>'Müşteri Destek','en'=>'Customer Support','ru'=>'Поддержка клиентов']);
		$contact1->setTranslations('content', ['tr'=>'info@checkersglobal.com|+905376751453','en'=>'info@checkersglobal.com|+905376751453','ru'=>'info@checkersglobal.com|+905376751453']);
		$contact1->save();

		$contact2 = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'contact_corporate']);
		$contact2->position = 31;
		$contact2->is_active = true;
		$contact2->setTranslations('title', ['tr'=>'Kurumsal ve İş Ortakları','en'=>'Corporate Clients & Partners','ru'=>'Корпоративные клиенты и партнёры']);
		$contact2->setTranslations('content', ['tr'=>'info@checkersglobal.com|+905376751453','en'=>'info@checkersglobal.com|+905376751453','ru'=>'info@checkersglobal.com|+905376751453']);
		$contact2->save();
    }
}
