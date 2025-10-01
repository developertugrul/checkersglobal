<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CMS\Page;
use App\Models\CMS\PageDetail;

class CmsPagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
		$pages = [
			[
				'slug' => 'privacy-policy',
				'title' => ['tr'=>'Gizlilik Politikası','en'=>'Privacy Policy','ru'=>'Политика конфиденциальности'],
				'content' => ['tr'=>'Gizlilik metni...','en'=>'Privacy content...','ru'=>'Текст политики...'],
				'meta' => ['tr'=>'Gizlilik','en'=>'Privacy','ru'=>'Конфиденциальность']
			],
			[
				'slug' => 'terms-and-conditions',
				'title' => ['tr'=>'Kullanım Şartları','en'=>'Terms and Conditions','ru'=>'Правила и условия'],
				'content' => ['tr'=>'Şartlar metni...','en'=>'Terms content...','ru'=>'Текст условий...'],
				'meta' => ['tr'=>'Şartlar','en'=>'Terms','ru'=>'Условия']
			],
			[
				'slug' => 'cookie-policy',
				'title' => ['tr'=>'Çerez Politikası','en'=>'Cookie Policy','ru'=>'Политика файлов cookie'],
				'content' => ['tr'=>'Çerez metni...','en'=>'Cookie content...','ru'=>'Текст о cookie...'],
				'meta' => ['tr'=>'Çerez','en'=>'Cookie','ru'=>'Cookie']
			],
			[
				'slug' => 'refund-policy',
				'title' => ['tr'=>'İade Politikası','en'=>'Refund Policy','ru'=>'Политика возвратов'],
				'content' => ['tr'=>'İade metni...','en'=>'Refund content...','ru'=>'Текст возвратов...'],
				'meta' => ['tr'=>'İade','en'=>'Refund','ru'=>'Возврат']
			],
			[
				'slug' => 'about-us',
				'title' => ['tr'=>'Hakkımızda','en'=>'About Us','ru'=>'О нас'],
				'content' => ['tr'=>'Hakkımızda metni...','en'=>'About content...','ru'=>'Текст о нас...'],
				'meta' => ['tr'=>'Hakkımızda','en'=>'About','ru'=>'О нас']
			],
			[
				'slug' => 'contact',
				'title' => ['tr'=>'İletişim','en'=>'Contact','ru'=>'Контакты'],
				'content' => ['tr'=>'İletişim metni...','en'=>'Contact content...','ru'=>'Контактный текст...'],
				'meta' => ['tr'=>'İletişim','en'=>'Contact','ru'=>'Контакты']
			],
            [
                'slug' => 'for-agencies-and-businesses',
                'title' => ['tr'=>'Acenteler ve İşletmeler için','en'=>'For Agencies and Businesses','ru'=>'Для агентств и компаний'],
                'excerpt' => ['tr'=>'Şeffaf komisyon, hızlı ödeme, kurumsal dashboard.','en'=>'Transparent commission, fast payouts, corporate dashboard.','ru'=>'Прозрачная комиссия, быстрые выплаты, корпоративная панель.'],
                'content' => [
                    'tr'=>"• Komisyon: %10'dan başlayan oranlar\n• Aylık raporlama ve fatura\n• Özel API entegrasyonu\n• Öncelikli destek",
                    'en'=>"• Commission: from 10%\n• Monthly reports and invoicing\n• Private API integration\n• Priority support",
                    'ru'=>"• Комиссия: от 10%\n• Ежемесячные отчёты и счета\n• Интеграция по приватному API\n• Приоритетная поддержка",
                ],
                'meta' => ['tr'=>'Partnerlik','en'=>'Partnership','ru'=>'Партнёрство']
            ],
            [
                'slug' => 'for-drivers',
                'title' => ['tr'=>'Sürücüler için','en'=>'For Drivers','ru'=>'Для водителей'],
                'excerpt' => ['tr'=>'Boş km yok, anında görev, haftalık ödeme.','en'=>'No dead miles, instant jobs, weekly payouts.','ru'=>'Без пустых километров, мгновенные заказы, еженедельные выплаты.'],
                'content' => [
                    'tr'=>"• Komisyon: %15'e kadar\n• Uygulama içi rota ve mesajlaşma\n• İptal güvencesi\n• 7/24 destek",
                    'en'=>"• Commission: up to 15%\n• In-app routing & messaging\n• Cancellation protection\n• 24/7 support",
                    'ru'=>"• Комиссия: до 15%\n• Маршрутизация и чат в приложении\n• Защита от отмен\n• Поддержка 24/7",
                ],
                'meta' => ['tr'=>'Sürücü kaydı','en'=>'Driver signup','ru'=>'Регистрация водителей']
            ],
		];

		foreach ($pages as $p) {
			$page = Page::where('slug', $p['slug'])->first() ?? new Page();
			$page->slug = $p['slug'];
			$page->is_published = true;
            // default meta image for partner pages
            if (in_array($p['slug'], ['for-agencies-and-businesses','for-drivers'], true)) {
                $page->meta_image = $p['slug'] === 'for-agencies-and-businesses'
                    ? 'images/agency-partner.jpg'
                    : 'images/taxi-partner.jpg';
            }
			$page->setTranslations('title', $p['title']);
            if (!empty($p['excerpt'])) {
                $page->setTranslations('excerpt', $p['excerpt']);
            }
            $page->setTranslations('content', $p['content']);
			$page->setTranslations('meta_title', [
				'tr' => $p['meta']['tr'] . ' - Checkers',
				'en' => $p['meta']['en'] . ' - Checkers',
				'ru' => $p['meta']['ru'] . ' - Checkers',
			]);
			$page->setTranslations('meta_description', [
				'tr' => $p['title']['tr'] . ' sayfası',
				'en' => $p['title']['en'] . ' page',
				'ru' => 'Страница: ' . $p['title']['ru'],
			]);
			$page->save();

            // Additional structured details for partner pages
            if ($p['slug'] === 'for-agencies-and-businesses') {
                // Features grid
                $features = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'features']);
                $features->position = 10;
                $features->is_active = true;
                $features->setTranslations('title', [
                    'tr' => 'Neden Checkers ile çalışmalısınız?',
                    'en' => 'Why partner with Checkers?',
                    'ru' => 'Почему сотрудничать с Checkers?',
                ]);
                $features->setTranslations('media', [
                    'tr' => [
                        ['icon' => 'icons/handshake.svg', 'title' => 'Şeffaf Komisyon', 'desc' => "%10'dan başlayan net komisyon yapısı"],
                        ['icon' => 'icons/wallet.svg', 'title' => 'Hızlı Ödeme', 'desc' => 'Haftalık otomatik ödemeler'],
                        ['icon' => 'icons/dashboard.svg', 'title' => 'Dashboard', 'desc' => 'Gerçek zamanlı sipariş ve raporlama'],
                    ],
                    'en' => [
                        ['icon' => 'icons/handshake.svg', 'title' => 'Transparent commission', 'desc' => 'Clear rates from 10%'],
                        ['icon' => 'icons/wallet.svg', 'title' => 'Fast payouts', 'desc' => 'Weekly automatic payouts'],
                        ['icon' => 'icons/dashboard.svg', 'title' => 'Dashboard', 'desc' => 'Real-time orders and reporting'],
                    ],
                    'ru' => [
                        ['icon' => 'icons/handshake.svg', 'title' => 'Прозрачная комиссия', 'desc' => 'Понятные ставки от 10%'],
                        ['icon' => 'icons/wallet.svg', 'title' => 'Быстрые выплаты', 'desc' => 'Еженедельные автоматические выплаты'],
                        ['icon' => 'icons/dashboard.svg', 'title' => 'Панель', 'desc' => 'Заказы и отчёты в реальном времени'],
                    ],
                ]);
                $features->save();

                // Commission block
                $commission = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'commission']);
                $commission->position = 11;
                $commission->is_active = true;
                $commission->setTranslations('title', [
                    'tr' => 'Komisyon ve Ödeme Modeli',
                    'en' => 'Commission and Payout Model',
                    'ru' => 'Комиссии и выплаты',
                ]);
                $commission->setTranslations('content', [
                    'tr' => "%10-15 arası komisyon\nHaftalık ödeme\nİptal güvence politikası",
                    'en' => "10-15% commission\nWeekly payout\nCancellation protection",
                    'ru' => "Комиссия 10-15%\nЕженедельные выплаты\nЗащита от отмен",
                ]);
                $commission->save();

                // FAQs
                $faqs = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'faqs']);
                $faqs->position = 12;
                $faqs->is_active = true;
                $faqs->setTranslations('title', [
                    'tr' => 'Sık Sorulan Sorular',
                    'en' => 'Frequently Asked Questions',
                    'ru' => 'Часто задаваемые вопросы',
                ]);
                $faqs->setTranslations('media', [
                    'tr' => [
                        ['q' => 'Ödemeler nasıl yapılır?', 'a' => 'Her hafta otomatik olarak banka hesabınıza.'],
                        ['q' => 'Sözleşme gerekli mi?', 'a' => 'Evet, dijital sözleşme ile.'],
                    ],
                    'en' => [
                        ['q' => 'How are payouts handled?', 'a' => 'Automatically every week to your bank.'],
                        ['q' => 'Is a contract required?', 'a' => 'Yes, via digital agreement.'],
                    ],
                    'ru' => [
                        ['q' => 'Как выплачиваются средства?', 'a' => 'Автоматически каждую неделю на ваш счёт.'],
                        ['q' => 'Нужен ли договор?', 'a' => 'Да, цифровой договор.'],
                    ],
                ]);
                $faqs->save();
            }

            if ($p['slug'] === 'for-drivers') {
                // Features grid
                $features = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'features']);
                $features->position = 10;
                $features->is_active = true;
                $features->setTranslations('title', [
                    'tr' => 'Sürücüler için avantajlar',
                    'en' => 'Benefits for drivers',
                    'ru' => 'Преимущества для водителей',
                ]);
                $features->setTranslations('media', [
                    'tr' => [
                        ['icon' => 'icons/bolt.svg', 'title' => 'Anında Görev', 'desc' => 'Boş km yok'],
                        ['icon' => 'icons/map.svg', 'title' => 'Akıllı Rota', 'desc' => 'Uygulama içi navigasyon'],
                        ['icon' => 'icons/shield.svg', 'title' => 'Güvence', 'desc' => 'İptal koruması'],
                    ],
                    'en' => [
                        ['icon' => 'icons/bolt.svg', 'title' => 'Instant jobs', 'desc' => 'No dead miles'],
                        ['icon' => 'icons/map.svg', 'title' => 'Smart routing', 'desc' => 'In-app navigation'],
                        ['icon' => 'icons/shield.svg', 'title' => 'Protection', 'desc' => 'Cancellation cover'],
                    ],
                    'ru' => [
                        ['icon' => 'icons/bolt.svg', 'title' => 'Мгновенные заказы', 'desc' => 'Без пустых километров'],
                        ['icon' => 'icons/map.svg', 'title' => 'Умный маршрут', 'desc' => 'Навигация в приложении'],
                        ['icon' => 'icons/shield.svg', 'title' => 'Защита', 'desc' => 'Покрытие отмен'],
                    ],
                ]);
                $features->save();

                // Commission block
                $commission = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'commission']);
                $commission->position = 11;
                $commission->is_active = true;
                $commission->setTranslations('title', [
                    'tr' => 'Komisyon ve Ödeme',
                    'en' => 'Commission & Payouts',
                    'ru' => 'Комиссии и выплаты',
                ]);
                $commission->setTranslations('content', [
                    'tr' => "%12-15 arası komisyon\nHaftalık ödeme\nBonuslar",
                    'en' => "12-15% commission\nWeekly payout\nBonuses",
                    'ru' => "Комиссия 12-15%\nЕженедельные выплаты\nБонусы",
                ]);
                $commission->save();

                // FAQs
                $faqs = PageDetail::firstOrNew(['page_id' => $page->id, 'section_key' => 'faqs']);
                $faqs->position = 12;
                $faqs->is_active = true;
                $faqs->setTranslations('title', [
                    'tr' => 'Sık Sorulanlar',
                    'en' => 'FAQs',
                    'ru' => 'FAQ',
                ]);
                $faqs->setTranslations('media', [
                    'tr' => [
                        ['q' => 'Ödemeler ne zaman?', 'a' => 'Her hafta hesaplara aktarılır.'],
                        ['q' => 'Komisyon nasıl?', 'a' => '%12-%15 aralığında.'],
                    ],
                    'en' => [
                        ['q' => 'When are payouts?', 'a' => 'Every week to your bank.'],
                        ['q' => 'What is the commission?', 'a' => 'Between 12-15%.'],
                    ],
                    'ru' => [
                        ['q' => 'Когда выплаты?', 'a' => 'Каждую неделю на счёт.'],
                        ['q' => 'Какая комиссия?', 'a' => 'От 12 до 15%.'],
                    ],
                ]);
                $faqs->save();
            }
		}
    }
}
